<?php

namespace App\Filament\Resources\WorkUnits\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class WorkUnitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->label('Kode Unit')
                    ->placeholder('Contoh: ADUM, PRODI-SK')
                    ->unique(ignoreRecord: true)
                    ->required()
                    ->maxLength(50),
                TextInput::make('name')
                    ->label('Nama Unit Kerja / Program Studi')
                    ->placeholder('Contoh: Bagian Administrasi Umum')
                    ->required()
                    ->maxLength(255),
                TextInput::make('head_name')
                    ->label('Nama Kepala / Koordinator Unit')
                    ->placeholder('Nama Pejabat / Pimpinan Unit')
                    ->maxLength(255),
                Toggle::make('is_active')
                    ->label('Status Aktif')
                    ->default(true)
                    ->required(),
            ]);
    }
}
