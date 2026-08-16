<?php

namespace App\Filament\Resources\Servers\Pages;

use App\Filament\Resources\Servers\ServerResource;
use App\Services\AgentTokenService;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateServer extends CreateRecord
{
    protected static string $resource = ServerResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $token = app(AgentTokenService::class)->generate();

        $data['user_id'] = auth()->id();
        $data['agent_token_hash'] = $token['hash'];

        session()->flash('agent_token', $token['plain']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $token = session()->pull('agent_token');

        if (!$token) {
            return;
        }

        Notification::make()
            ->title('Server created')
            ->body("Agent token: {$token}")
            ->warning()
            ->persistent()
            ->send();
    }
}
