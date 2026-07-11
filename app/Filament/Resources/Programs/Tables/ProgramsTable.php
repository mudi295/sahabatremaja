<?php

namespace App\Filament\Resources\Programs\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\Action;
use App\Models\Program;

class ProgramsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail')
                    ->label(''),

                TextColumn::make('title')
                    ->label('Program')
                    ->searchable()
                    ->weight('medium')
                    ->description(fn (Program $r) => $r->location),

                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (Program $r) => $r->statusLabel())
                    ->color(fn (string $state) => match ($state) {
                        'draft' => 'gray',
                        'coming_soon' => 'warning',
                        'recruiting' => 'info',
                        'running' => 'success',
                        'completed' => 'gray',
                        default => 'gray',
                    }),

                TextColumn::make('recruitment')
                    ->label('Rekrutmen')
                    ->badge()
                    ->state(fn (Program $r) => $r->isRecruiting() ? 'Terbuka' : 'Tertutup')
                    ->color(fn (Program $r) => $r->isRecruiting() ? 'success' : 'gray'),

                TextColumn::make('quota_progress')
                    ->label('Kuota')
                    ->state(fn (Program $r) => $r->quota > 0
                        ? "{$r->acceptedCount()}/{$r->quota} ({$r->quotaProgress()}%)"
                        : '—'),

                TextColumn::make('applications_count')
                    ->label('Pelamar')
                    ->counts('applications')
                    ->badge(),

                TextColumn::make('recruit_closes_at')
                    ->label('Tutup')
                    ->date('d M Y')
                    ->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'coming_soon' => 'Coming Soon',
                        'recruiting' => 'Rekrutmen Dibuka',
                        'running' => 'Sedang Berjalan',
                        'completed' => 'Selesai',
                    ]),
            ])
            ->recordActions([
                Action::make('toggleRecruitment')
                    ->label(fn (Program $r) => $r->isRecruiting() ? 'Tutup Rekrutmen' : 'Buka Rekrutmen')
                    ->icon('heroicon-o-power')
                    ->color(fn (Program $r) => $r->isRecruiting() ? 'danger' : 'success')
                    ->requiresConfirmation()
                    ->action(function (Program $r) {
                        $r->update([
                            'recruitment_manual_open' => ! $r->isRecruiting(),
                            'status' => $r->isRecruiting() ? $r->status : 'recruiting',
                        ]);
                    }),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
