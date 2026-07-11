<?php

namespace App\Filament\Resources\Programs\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Illuminate\Support\Str;

class ProgramForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Program')
                    ->columns(2)
                    ->components([
                        TextInput::make('title')
                            ->label('Judul Program')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, $set) => $set('slug', Str::slug($state)))
                            ->columnSpanFull(),

                        TextInput::make('slug')
                            ->helperText('Otomatis dari judul. Ubah bila perlu.')
                            ->columnSpanFull(),

                        TextInput::make('location')
                            ->label('Lokasi')
                            ->placeholder('Contoh: Bandung'),

                        DatePicker::make('event_date')
                            ->label('Tanggal Kegiatan'),

                        Select::make('status')
                            ->required()
                            ->default('draft')
                            ->options([
                                'draft' => 'Draft',
                                'coming_soon' => 'Coming Soon',
                                'recruiting' => 'Rekrutmen Dibuka',
                                'running' => 'Sedang Berjalan',
                                'completed' => 'Selesai',
                            ])
                            ->native(false),
                    ]),

                Section::make('Media')
                    ->columns(2)
                    ->components([
                        FileUpload::make('thumbnail')
                            ->label('Thumbnail')
                            ->image()
                            ->directory('programs'),

                        FileUpload::make('cover_image')
                            ->label('Cover Banner')
                            ->image()
                            ->directory('programs/covers'),
                    ]),

                Section::make('Deskripsi')
                    ->components([
                        Textarea::make('description')
                            ->label('Deskripsi Singkat')
                            ->required()
                            ->rows(3),

                        Textarea::make('overview')
                            ->label('Overview Lengkap')
                            ->rows(6),
                    ]),

                Section::make('Rekrutmen Volunteer')
                    ->description('Recruitment terbuka otomatis saat status "Rekrutmen Dibuka" dan tanggal hari ini berada di dalam rentang.')
                    ->columns(2)
                    ->components([
                        DatePicker::make('recruit_opens_at')
                            ->label('Buka Rekrutmen'),

                        DatePicker::make('recruit_closes_at')
                            ->label('Tutup Rekrutmen')
                            ->after('recruit_opens_at'),

                        TextInput::make('quota')
                            ->label('Kuota Volunteer')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Toggle::make('recruitment_manual_open')
                            ->label('Override Manual')
                            ->helperText('Kosongkan untuk otomatis. Aktif = paksa buka, nonaktif = paksa tutup.')
                            ->nullable(),
                    ]),

                Section::make('Penanggung Jawab (PIC)')
                    ->columns(2)
                    ->components([
                        TextInput::make('pic_name')
                            ->label('Nama PIC'),

                        TextInput::make('pic_contact')
                            ->label('Kontak PIC')
                            ->placeholder('No. HP / email'),
                    ]),
            ]);
    }
}
