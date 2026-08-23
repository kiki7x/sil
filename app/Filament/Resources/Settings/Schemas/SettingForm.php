<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Konfigurasi Pengaturan')
                    ->schema([
                        Grid::make(3)->schema([
                            Select::make('group')
                                ->label('Grup Pengaturan')
                                ->options([
                                    'fonnte' => 'WhatsApp Fonnte',
                                    'smtp' => 'Email SMTP',
                                    'general' => 'Umum / Profil Instansi',
                                ])
                                ->required(),
                            TextInput::make('key')
                                ->label('Kata Kunci (Key)')
                                ->required()
                                ->maxLength(100),
                            Select::make('type')
                                ->label('Tipe Data')
                                ->options([
                                    'text' => 'Teks Biasa',
                                    'number' => 'Angka',
                                    'boolean' => 'Boolean (0/1)',
                                    'json' => 'JSON',
                                ])
                                ->default('text')
                                ->required(),
                        ]),
                        Textarea::make('value')
                            ->label('Nilai Pengaturan (Value)')
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('description')
                            ->label('Keterangan / Deskripsi')
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
