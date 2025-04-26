<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Log;
use App\Models\User;

Broadcast::channel('chat.{identifier}', function ($user, $identifier) {

    Log::debug("[Channel Auth] Attempting authorization.", [
        'channel' => 'chat.' . $identifier,
        'user_id' => $user?->id,
        'identifier_param' => $identifier,
        'is_guest' => is_null($user)
    ]);

    if (!empty($user->id)) {
        $isAuthorized = (string) $user->getAuthIdentifier() === (string) $identifier;
        Log::debug("[Channel Auth] Authenticated user check.", [
            'user_id' => $user->id,
            'identifier' => $identifier,
            'authorized' => $isAuthorized
        ]);
    }
    else {
        $isAuthorized = !empty($identifier);
        Log::debug("[Channel Auth] Guest user check.", [
            'identifier_is_guest_token' => $identifier,
            'authorized' => $isAuthorized
        ]);

    }

    return $isAuthorized;
});
