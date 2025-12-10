<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder; // Import wajib
use Illuminate\Support\Facades\Auth;      // Import wajib

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    // --- FUNGSI 1: SCOPE DATA (Filter Siapa Boleh Lihat Apa) ---
    public static function getEloquentQuery(): Builder
    {
        // Pastikan kode ini ADA DI DALAM KURUNG KURAWAL fungsi getEloquentQuery
        $query = parent::getEloquentQuery();
        $user = Auth::user();

        // Admin: Boleh lihat SEMUA untuk monitoring [cite: 36]
        if ($user->role === 'admin') {
            return $query;
        }

        // Kantin: Hanya lihat orderan masuk ke tokonya
        if ($user->role === 'canteen' && $user->canteen) {
            return $query->where('canteen_id', $user->canteen->id);
        }

        // Kurir: Hanya lihat orderan yang DITUGASKAN kepadanya [cite: 34]
        if ($user->role === 'courier') {
            return $query->where('courier_id', $user->id);
        }

        // Fallback: Jika role tidak jelas, jangan tampilkan apa-apa
        return $query->whereRaw('1 = 0');
    }

    // --- FUNGSI 2: FORMULIR INPUT ---
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Info Read-Only
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Select::make('canteen_id')
                            ->relationship('canteen', 'name')
                            ->label('Kantin')
                            ->disabled()
                            ->dehydrated(),
                        
                        Forms\Components\Select::make('user_id')
                            ->relationship('student', 'name')
                            ->label('Pemesan')
                            ->disabled()
                            ->dehydrated(),

                        Forms\Components\TextInput::make('total_amount')
                            ->prefix('Rp')
                            ->disabled()
                            ->dehydrated(),
                        
                        Forms\Components\TextInput::make('delivery_location')
                            ->label('Lokasi Antar')
                            ->disabled()
                            ->dehydrated(),
                    ])->columns(2),

                // Area Kerja (Status & Penugasan)
                Forms\Components\Section::make('Update Status & Kurir')
                    ->schema([
                        // 1. Status Order
                        Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'Menunggu Konfirmasi',
                                'cooking' => 'Sedang Dimasak (Kantin)',
                                'delivery' => 'Sedang Diantar (Kurir)',
                                'completed' => 'Selesai / Diterima',
                            ])
                            ->required()
                            ->disabled(fn () => Auth::user()->role === 'admin'),

                        // 2. Pilih Kurir (Kantin memilih kurir [cite: 32])
                        Forms\Components\Select::make('courier_id')
                            ->label('Tugaskan Kurir')
                            ->relationship('courier', 'name', function ($query) {
                                return $query->where('role', 'courier');
                            })
                            ->searchable()
                            ->preload()
                            ->disabled(fn () => Auth::user()->role !== 'canteen'),
                    ])
                    ->hidden(fn () => Auth::user()->role === 'admin'),
            ]);
    }

    // --- FUNGSI 3: TABEL DATA ---
    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['canteen', 'student', 'courier']))
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->label('Waktu'),
                
                Tables\Columns\TextColumn::make('canteen.name')
                    ->label('Kantin')
                    ->searchable()
                    ->hidden(fn () => Auth::user()->role === 'canteen'), 

                Tables\Columns\TextColumn::make('student.name')->label('Pemesan'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'cooking' => 'warning',
                        'delivery' => 'info',
                        'completed' => 'success',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('courier.name')
                    ->label('Kurir')
                    ->placeholder('Belum ada'),

                Tables\Columns\TextColumn::make('total_amount')->money('IDR'),
            ])
            ->poll('5s')
            ->actions([
                Tables\Actions\EditAction::make()
                    ->hidden(fn () => Auth::user()->role === 'admin'),
                
                Tables\Actions\DeleteAction::make()
                    ->visible(false), 
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(false),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}