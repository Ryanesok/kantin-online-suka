<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MenuResource\Pages;
use App\Models\Menu;
use App\Models\Canteen; // Import Model Canteen
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder; // <--- PENTING: Import ini wajib ada
use Illuminate\Support\Facades\Auth; // Import Auth

class MenuResource extends Resource
{
    protected static ?string $model = Menu::class;

    protected static ?string $navigationIcon = 'heroicon-o-cake';

    // --- PERBAIKAN GLOBAL SCOPE (SECURITY LEVEL 1) ---
    // Ini memastikan user tidak bisa akses via URL (misal: /admin/menus/5/edit) punya orang lain
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = Auth::user();

        if ($user->role === 'admin') {
            return $query;
        }

        // Filter Keras: Hanya ambil menu yang canteen_id nya sama dengan kantin user
        if ($user->role === 'canteen' && $user->canteen) {
            return $query->where('canteen_id', $user->canteen->id);
        }

        // Jika Mitra Kantin tapi belum punya Kantin, jangan tampilkan apa-apa
        if ($user->role === 'canteen') {
            return $query->whereRaw('1 = 0');
        }

        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('canteen_id')
                    ->label('Nama Kantin')
                    // Default ke ID kantin sendiri
                    ->default(fn () => Auth::user()->canteen?->id)
                    // Disable jika bukan admin
                    ->disabled(fn () => Auth::user()->role !== 'admin')
                    // Tetap kirim data walau disabled
                    ->dehydrated()
                    ->relationship('canteen', 'name')
                    ->required(),

                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->label('Nama Menu'),

                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(3),

                Forms\Components\TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->label('Harga'),

                Forms\Components\TextInput::make('stock_quantity')
                    ->required()
                    ->numeric()
                    ->default(10)
                    ->label('Stok Harian'),

                Forms\Components\FileUpload::make('image_path')
                    ->directory('menus')
                    ->image()
                    ->label('Foto Makanan'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            // --- PERBAIKAN TAMPILAN TABEL (SECURITY LEVEL 2) ---
            // Kita paksa filter ulang di sini untuk memastikan visual tabel benar
            ->modifyQueryUsing(function (Builder $query) {
                $user = Auth::user();
                // Jika Admin, tampilkan semua (tidak diubah)
                if ($user->role === 'admin') {
                    return $query;
                }
                // Jika Kantin, filter berdasarkan ID kantin miliknya
                if ($user->role === 'canteen' && $user->canteen) {
                    return $query->where('canteen_id', $user->canteen->id);
                }
                return $query;
            })
            ->columns([
                Tables\Columns\ImageColumn::make('image_path')->label('Foto'),
                
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Menu'),
                
                // Kolom Nama Kantin (Hanya berguna buat Admin, Mitra Kantin pasti tau ini punya dia)
                Tables\Columns\TextColumn::make('canteen.name')
                    ->label('Kantin')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color('info')
                    // Sembunyikan kolom ini jika yang login Mitra Kantin (agar tampilan bersih)
                    ->hidden(fn () => Auth::user()->role !== 'admin'),

                Tables\Columns\TextColumn::make('price')
                    ->money('IDR')
                    ->sortable()
                    ->label('Harga'),

                Tables\Columns\TextColumn::make('stock_quantity')
                    ->label('Stok'),
            ])
            ->filters([
                // Filter Kantin (Hanya Admin yang butuh ini)
                Tables\Filters\SelectFilter::make('canteen')
                    ->relationship('canteen', 'name')
                    ->visible(fn () => Auth::user()->role === 'admin'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    // Admin juga sebaiknya tidak mengedit menu (sesuai diskusi sebelumnya)
                    ->hidden(fn () => Auth::user()->role === 'admin'),

                Tables\Actions\DeleteAction::make()
                    // --- PERBAIKAN: HIDE DELETE UNTUK ADMIN ---
                    // Tombol tong sampah hilang jika yang login adalah Admin
                    ->hidden(fn () => Auth::user()->role === 'admin'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        // --- PERBAIKAN: HIDE BULK DELETE UNTUK ADMIN ---
                        ->hidden(fn () => Auth::user()->role === 'admin'),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMenus::route('/'),
            'create' => Pages\CreateMenu::route('/create'),
            'edit' => Pages\EditMenu::route('/{record}/edit'),
        ];
    }
}