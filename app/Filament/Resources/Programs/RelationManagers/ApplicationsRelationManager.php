<?php

namespace App\Filament\Resources\Programs\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\BulkAction;
use App\Models\VolunteerApplication;
use Illuminate\Database\Eloquent\Collection;

class ApplicationsRelationManager extends RelationManager
{
    protected static string $relationship = 'applications';

    protected static ?string $title = 'Pelamar Volunteer';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama')->required(),
            TextInput::make('email')->label('Email')->email()->required(),
            TextInput::make('phone')->label('No. HP')->required(),
            TextInput::make('city')->label('Kota'),
            Select::make('program_role_id')
                ->label('Posisi Dilamar')
                ->relationship('role', 'title')
                ->searchable(),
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
            Textarea::make('motivation')->label('Motivasi')->rows(4)->columnSpanFull(),
            Textarea::make('admin_notes')->label('Catatan Admin')->rows(3)->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable()->weight('medium'),
                TextColumn::make('role.title')->label('Posisi')->placeholder('—')->badge(),
                TextColumn::make('phone')->label('Kontak')->copyable(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (VolunteerApplication $r) => $r->statusLabel())
                    ->color(fn (string $state) => match ($state) {
                        'pending' => 'gray',
                        'reviewing' => 'warning',
                        'interview' => 'info',
                        'accepted', 'onboarding' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')->label('Daftar')->date('d M Y'),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'pending' => 'Menunggu',
                    'reviewing' => 'Ditinjau',
                    'interview' => 'Interview',
                    'accepted' => 'Diterima',
                    'onboarding' => 'Onboarding',
                    'rejected' => 'Ditolak',
                ]),
            ])
            ->recordActions([
                Action::make('accept')
                    ->label('Terima')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn (VolunteerApplication $r) => ! in_array($r->status, ['accepted', 'onboarding']))
                    ->action(fn (VolunteerApplication $r) => $r->update(['status' => 'accepted'])),
                Action::make('reject')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (VolunteerApplication $r) => $r->status !== 'rejected')
                    ->action(fn (VolunteerApplication $r) => $r->update(['status' => 'rejected'])),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulkAccept')
                        ->label('Terima Terpilih')
                        ->icon('heroicon-o-check')
                        ->color('success')
                        ->action(fn (Collection $records) => $records->each->update(['status' => 'accepted'])),
                    BulkAction::make('bulkReject')
                        ->label('Tolak Terpilih')
                        ->icon('heroicon-o-x-mark')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(fn (Collection $records) => $records->each->update(['status' => 'rejected'])),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
