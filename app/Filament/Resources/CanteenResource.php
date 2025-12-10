<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CanteenResource\Pages;
use App\Models\Canteen;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth; // <--- Import wajib untuk cek role

class CanteenResource extends Resource
{
    protected static ?string $model = Canteen::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // --- KEAMANAN PEMILIK KANTIN ---
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->label('Pemilik (User)')
                    ->required()
                    ->searchable()
                    ->preload()
                    
                    // FIX: Kunci input ini jika yang login BUKAN Admin.
                    // Mitra Kantin bisa melihat siapa pemiliknya (dirinya sendiri), 
                    // tapi tidak bisa menggantinya.
                    ->disabled(fn () => Auth::user()->role !== 'admin'),

                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->label('Nama Kantin'),

                Forms\Components\TextInput::make('location')
                    ->required()
                    ->maxLength(255)
                    ->label('Lokasi / Gedung'),

                Forms\Components\Toggle::make('is_open')
                    ->label('Status Buka')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Nama Kantin'),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Pemilik')
                    ->sortable()
                    ->searchable()
                    // Opsional: Sembunyikan kolom pemilik jika Mitra Kantin login
                    // (karena pasti namanya sendiri), agar tabel lebih bersih.
                    ->hidden(fn () => Auth::user()->role === 'canteen'), 

                Tables\Columns\TextColumn::make('location')
                    ->searchable()
                    ->label('Lokasi'),

                Tables\Columns\IconColumn::make('is_open')
                    ->boolean()
                    ->label('Buka?'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                
                // Tombol Delete disembunyikan untuk User Biasa (sudah kita bahas sebelumnya)
                Tables\Actions\DeleteAction::make()
                    ->visible(fn () => Auth::user()->role === 'admin'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn () => Auth::user()->role === 'admin'),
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
            'index' => Pages\ListCanteens::route('/'),
            'create' => Pages\CreateCanteen::route('/create'),
            'edit' => Pages\EditCanteen::route('/{record}/edit'),
        ];
    }
}