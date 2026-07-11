<?php

namespace App\Filament\Resources\Volunteers\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Models\VolunteerApplication;

class VolunteersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable()->weight('medium'),
                TextColumn::make('program.title')->label('Program')->searchable()->badge()->color('info'),
                TextColumn::make('role.title')->label('Posisi')->placeholder('—'),
                TextColumn::make('phone')->label('Kontak')->copyable(),
                TextColumn::make('city')->label('Kota')->placeholder('—'),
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
                TextColumn::make('created_at')->label('Daftar')->date('d M Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('program')
                    ->relationship('program', 'title')
                    ->searchable()
                    ->preload(),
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
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
