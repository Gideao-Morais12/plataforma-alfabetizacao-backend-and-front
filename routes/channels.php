<?php
// routes/channels.php

use App\Models\Responsavel;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

// 🔥 Canal privado para o responsável - APENAS UMA VEZ!
Broadcast::channel('responsavel.{id}', function ($user, $id) {
    // Log para debug (verifique no storage/logs/laravel.log)
    \Log::info('Auth channel responsavel', [
        'user_id' => $user->id ?? 'null',
        'user_type' => get_class($user),
        'channel_id' => $id,
        'match' => (int) $user->id === (int) $id
    ]);
    
    // Verifica se o usuário autenticado é um responsável e se o ID bate
    return $user instanceof Responsavel && (int) $user->id === (int) $id;
});