<?php

namespace App\Filament\Resources\Events\Tables;

use App\Models\Event;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('slug')
                    ->searchable(),
                TextColumn::make('date_start')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('date_end')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('location')
                    ->searchable(),
                ImageColumn::make('cover_image'),
                IconColumn::make('is_public')
                    ->boolean(),
                TextColumn::make('max_participants')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('max_guests_per_registration')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('export_guests')
                    ->label('Télécharger la fiche invités')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('gray')
                    ->action(function (Event $record) {
                        $filename = 'invites-' . $record->slug . '-' . now()->format('Ymd-His') . '.csv';

                        return response()->streamDownload(function () use ($record) {
                            $handle = fopen('php://output', 'w');

                            fputcsv($handle, [
                                'Event',
                                'Status',
                                'Nom',
                                'Email',
                                'Contraintes alimentaires',
                                'Nombre accompagnants',
                                'Accompagnants (nom + contraintes)',
                                'Créé le',
                            ]);

                            $record->registrations()
                                ->orderBy('created_at')
                                ->get()
                                ->each(function ($registration) use ($handle, $record) {
                                    $guests = collect($registration->guests_details ?? [])
                                        ->map(function ($guest) {
                                            $name = $guest['name'] ?? 'N/A';
                                            $dietary = $guest['dietary_restrictions'] ?? '';
                                            return $dietary ? $name . ' (' . $dietary . ')' : $name;
                                        })
                                        ->implode(' | ');

                                    fputcsv($handle, [
                                        $record->title,
                                        $registration->status,
                                        $registration->name,
                                        $registration->email,
                                        $registration->dietary_restrictions,
                                        $registration->guests_count,
                                        $guests,
                                        optional($registration->created_at)->format('d/m/Y H:i'),
                                    ]);
                                });

                            fclose($handle);
                        }, $filename, [
                            'Content-Type' => 'text/csv; charset=UTF-8',
                        ]);
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
