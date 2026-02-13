<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric()
                    ->default(fn () => auth()->id())
                    ->disabled()
                    ->dehydrated()
                    ->hidden(),
                TextInput::make('title')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                DateTimePicker::make('date_start')
                    ->required(),
                DateTimePicker::make('date_end')
                    ->required(),
                TextInput::make('location')
                    ->required(),
                FileUpload::make('cover_image')
                    ->image(),
                Toggle::make('is_public')
                    ->required(),
                TextInput::make('max_participants')
                    ->numeric(),
                TextInput::make('max_guests_per_registration')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
