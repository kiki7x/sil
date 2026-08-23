<?php

namespace App\Filament\Resources\DocumentTemplates\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DocumentTemplateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Unggah Template Dokumen')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Nama Template Dokumen')
                                ->placeholder('Contoh: Format Nota Dinas Usulan Kebutuhan BMN')
                                ->required()
                                ->maxLength(255),
                            Select::make('category')
                                ->label('Kategori Dokumen')
                                ->options([
                                    'Usulan & Perencanaan' => 'Usulan & Perencanaan',
                                    'Pemilihan Penyedia' => 'Pemilihan Penyedia',
                                    'Kontrak & SPK' => 'Kontrak & SPK',
                                    'Klaim & Pencairan' => 'Klaim & Pencairan',
                                    'Serah Terima & BMN' => 'Serah Terima & BMN',
                                ])
                                ->required(),
                        ]),
                        Textarea::make('description')
                            ->label('Deskripsi / Petunjuk Penggunaan')
                            ->placeholder('Panduan pengisian template bagi pengusul / vendor...')
                            ->rows(2)
                            ->columnSpanFull(),
                        FileUpload::make('file_path')
                            ->label('File Master Template (Word .docx / Excel .xlsx / PDF)')
                            ->disk('public')
                            ->directory('document-templates')
                            ->acceptedFileTypes([
                                'application/pdf',
                                'application/msword',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'application/vnd.ms-excel',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            ])
                            ->openable()
                            ->downloadable()
                            ->maxSize(20480)
                            ->required()
                            ->columnSpanFull(),
                        Toggle::make('is_active')
                            ->label('Aktifkan Template untuk Unduhan Pengguna')
                            ->default(true),
                    ]),
            ]);
    }
}
