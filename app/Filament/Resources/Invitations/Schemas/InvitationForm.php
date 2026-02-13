<?php

namespace App\Filament\Resources\Invitations\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class InvitationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('event_id')
                    ->label('Événement')
                    ->relationship('event', 'title')
                    ->required(),
                TextInput::make('email')
                    ->label('Email de l\'invité')
                    ->email()
                    ->required(),
                Hidden::make('token')
                    ->default(fn() => Str::random(32)),
                Select::make('status')
                    ->label('Statut')
                    ->options(['pending' => 'En attente', 'accepted' => 'Acceptée', 'refused' => 'Refusée'])
                    ->default('pending')
                    ->required(),
            ]);
    }
}
