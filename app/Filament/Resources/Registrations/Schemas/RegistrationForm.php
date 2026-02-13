<?php

namespace App\Filament\Resources\Registrations\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Schema;

class RegistrationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('event_id')
                    ->relationship('event', 'title')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                Textarea::make('dietary_restrictions')
                    ->columnSpanFull(),
                TextInput::make('guests_count')
                    ->required()
                    ->numeric()
                    ->default(0),
                Repeater::make('guests_details')
                    ->label('Détails des accompagnants')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nom')
                            ->required(),
                        TextInput::make('dietary_restrictions')
                            ->label('Contraintes alimentaires'),
                    ])
                    ->columnSpanFull()
                    ->collapsible()
                    ->itemLabel(fn (array $state): ?string => $state['name'] ?? null),
                Select::make('status')
                    ->options(['confirmed' => 'Confirmed', 'pending' => 'Pending', 'cancelled' => 'Cancelled'])
                    ->default('confirmed')
                    ->required(),
            ]);
    }
}
