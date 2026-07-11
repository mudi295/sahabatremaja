<?php

namespace App\Filament\Resources\Volunteers\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;

class VolunteerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Pelamar')
                ->columns(2)
                ->components([
                    Select::make('program_id')
                        ->label('Program')
                        ->relationship('program', 'title')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->columnSpanFull(),

                    Select::make('program_role_id')
                        ->label('Posisi Dilamar')
                        ->relationship('role', 'title')
                        ->searchable()
                        ->columnSpanFull(),

                    TextInput::make('name')->label('Nama')->required(),
                    TextInput::make('email')->label('Email')->email()->required(),
                    TextInput::make('phone')->label('No. HP')->required(),
                    TextInput::make('city')->label('Kota'),
                    TextInput::make('skills')->label('Keahlian')->columnSpanFull(),
                    Textarea::make('motivation')->label('Motivasi')->rows(4)->columnSpanFull(),
                ]),

            Section::make('Status Seleksi')
                ->columns(2)
                ->components([
                    Select::make('status')
                        ->required()
                        ->options([
                            'pending' => 'Menunggu',
                            'reviewing' => 'Ditinjau',
                            'interview' => 'Interview',
                            'accepted' => 'Diterima',
                            'onboarding' => 'Onboarding',
                            'rejected' => 'Ditolak',
                        ])
                        ->native(false),

                    DateTimePicker::make('interviewed_at')->label('Waktu Interview'),

                    Textarea::make('admin_notes')->label('Catatan Admin')->rows(3)->columnSpanFull(),
                ]),
        ]);
    }
}
