<?php

namespace App\Filament\Resources\Events\RelationManagers;

use App\Models\Invitation;
use App\Mail\InvitationMail;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Mail;

class InvitationsRelationManager extends RelationManager
{
    protected static string $relationship = 'invitations';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'accepted' => 'success',
                        'refused' => 'danger',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'En attente',
                        'accepted' => 'Acceptée',
                        'refused' => 'Refusée',
                    }),
                TextColumn::make('responded_at')
                    ->label('Répondu le')
                    ->dateTime('d/m/Y à H:i')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Envoyée le')
                    ->dateTime('d/m/Y à H:i')
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Envoyer une invitation')
                    ->form([
                        TextInput::make('email')
                            ->label('Email de l\'invité')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->placeholder('invite@example.com'),
                    ])
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['token'] = Invitation::generateToken();
                        $data['status'] = 'pending';
                        return $data;
                    })
                    ->after(function (Invitation $invitation) {
                        // Envoyer l'email d'invitation
                        try {
                            Mail::to($invitation->email)->send(new InvitationMail($invitation));
                            
                            Notification::make()
                                ->title('Invitation envoyée')
                                ->success()
                                ->body("L'invitation a été envoyée par email à {$invitation->email}")
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('Erreur d\'envoi')
                                ->warning()
                                ->body("L'invitation a été créée mais l'email n'a pas pu être envoyé. Vous pouvez copier le lien manuellement.")
                                ->send();
                        }
                    }),
            ])
            ->actions([
                Action::make('copy_link')
                    ->label('Copier le lien')
                    ->icon('heroicon-o-link')
                    ->color('gray')
                    ->action(function (Invitation $record) {
                        $url = route('invitations.show', $record->token);
                        Notification::make()
                            ->title('Lien copié')
                            ->body($url)
                            ->success()
                            ->send();
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
