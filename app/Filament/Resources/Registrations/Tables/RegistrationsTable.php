<?php

namespace App\Filament\Resources\Registrations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RegistrationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('event.title')
                    ->searchable(),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('guests_count')
                    ->numeric()
                    ->sortable()
                    ->label('Nombre d\'accompagnants'),
                TextColumn::make('guests_details')
                    ->label('Détails accompagnants')
                    ->formatStateUsing(function ($state) {
                        if (!$state || !is_array($state)) {
                            return 'Aucun accompagnant';
                        }
                        
                        return collect($state)->map(function ($guest) {
                            $name = $guest['name'] ?? 'N/A';
                            $dietary = $guest['dietary_restrictions'] ?? '';
                            
                            if ($dietary) {
                                return "{$name} ({$dietary})";
                            }
                            return $name;
                        })->join(', ');
                    })
                    ->wrap()
                    ->searchable(false)
                    ->toggleable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'confirmed' => 'success',
                        'pending' => 'warning',
                        'cancelled' => 'danger',
                    }),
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
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
