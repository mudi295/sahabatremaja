<?php

namespace App\Filament\Resources\Programs\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class RolesRelationManager extends RelationManager
{
    protected static string $relationship = 'roles';

    protected static ?string $title = 'Kebutuhan Volunteer';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Nama Posisi')
                ->required()
                ->columnSpanFull(),

            TextInput::make('quota')
                ->label('Kuota')
                ->numeric()
                ->default(1)
                ->minValue(1),

            Textarea::make('jobdesk')
                ->label('Jobdesk')
                ->rows(4)
                ->columnSpanFull(),

            Textarea::make('requirements')
                ->label('Persyaratan')
                ->rows(4)
                ->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Posisi')->searchable(),
                TextColumn::make('quota')->label('Kuota')->badge(),
                TextColumn::make('applications_count')
                    ->label('Pelamar')
                    ->counts('applications')
                    ->badge(),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
