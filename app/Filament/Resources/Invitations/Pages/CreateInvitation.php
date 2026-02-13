<?php

namespace App\Filament\Resources\Invitations\Pages;

use App\Filament\Resources\Invitations\InvitationResource;
use App\Mail\InvitationMail;
use App\Models\Invitation;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Mail;

class CreateInvitation extends CreateRecord
{
    protected static string $resource = InvitationResource::class;

    protected function afterCreate(): void
    {
        // Envoyer l'email d'invitation
        $invitation = $this->record;
        Mail::to($invitation->email)->send(new InvitationMail($invitation));
    }
}
