<?php

namespace App\Filament\Resources\Programs\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class TimelinesRelationManager extends RelationManager
{
    protected static string $relationship = 'timelines';

    protected static ?string $title = 'Timeline Kegiatan';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('phase')
                ->label('Tahap')
                ->required()
                ->columnSpanFull(),

            DatePicker::make('starts_at')->label('Mulai'),
            DatePicker::make('ends_at')->label('Selesai'),

            TextInput::make('sort_order')
                ->label('Urutan')
                ->numeric()
                ->default(0),

            Textarea::make('description')
                ->label('Deskripsi')
                ->rows(3)
                ->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('phase')->label('Tahap'),
                TextColumn::make('starts_at')->label('Mulai')->date('d M Y')->placeholder('—'),
                TextColumn::make('ends_at')->label('Selesai')->date('d M Y')->placeholder('—'),
            ])
            ->headerActions([CreateAction::make()])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
