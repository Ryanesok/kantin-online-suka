<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use App\Models\Canteen;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->label('Nama Lengkap'),

                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('nim')
                    ->label('NIM (Khusus Mahasiswa)')
                    ->numeric()
                    ->maxLength(20),

                // --- PENGATURAN ROLE ---
                Forms\Components\Select::make('role')
                    ->options([
                        // 'admin' => 'Admin', // Opsi Admin disembunyikan demi keamanan
                        'user' => 'Mahasiswa (User)',
                        'canteen' => 'Mitra Kantin',
                        'courier' => 'Kurir',
                    ])
                    ->required()
                    ->default('user')
                    // Logic: Matikan input ini jika sedang dalam mode 'edit'
                    ->disabled(fn (string $operation) => $operation === 'edit'),

                Forms\Components\TextInput::make('password')
                    ->password()
                    ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $context): bool => $context === 'create'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('canteen'))
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Nama User'),
                
                Tables\Columns\TextColumn::make('role')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'admin' => 'danger',
                        'canteen' => 'warning',
                        'courier' => 'info',
                        'user' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),

                // Indikator: Apakah Mitra sudah punya Kantin?
                Tables\Columns\IconColumn::make('has_canteen') 
                    ->label('Toko?')
                    ->boolean()
                    ->state(function (User $record) {
                        if ($record->role === 'canteen') {
                            return $record->canteen !== null;
                        }
                        return null; 
                    })
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->color(fn ($state) => $state ? 'success' : 'danger'),

                Tables\Columns\TextColumn::make('canteen.name')
                    ->label('Nama Kantin')
                    ->placeholder('-')
                    ->limit(20),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->options([
                        'user' => 'Mahasiswa',
                        'canteen' => 'Kantin',
                        'courier' => 'Kurir',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),

                // Tombol Aksi Cepat: Buat Kantin
                Tables\Actions\Action::make('create_canteen')
                    ->label('Buat Toko')
                    ->icon('heroicon-o-building-storefront')
                    ->color('success')
                    ->modalHeading('Setup Kantin Baru')
                    ->modalDescription('Masukkan data kantin untuk mitra ini.')
                    ->modalWidth('md')
                    ->hidden(fn (User $record) => 
                        $record->role !== 'canteen' || $record->canteen !== null
                    )
                    ->form([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Kantin')
                            ->required(),
                        Forms\Components\TextInput::make('location')
                            ->label('Lokasi')
                            ->required(),
                        Forms\Components\Toggle::make('is_open')
                            ->label('Status Buka')
                            ->default(true),
                    ])
                    ->action(function (array $data, User $record): void {
                        Canteen::create([
                            'user_id' => $record->id,
                            'name' => $data['name'],
                            'location' => $data['location'],
                            'is_open' => $data['is_open'],
                        ]);

                        Notification::make()
                            ->title('Kantin Berhasil Dibuat')
                            ->success()
                            ->send();
                    }),
                
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}