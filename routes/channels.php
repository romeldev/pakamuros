<?php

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

Broadcast::channel('App.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('laboratorio', function ($user) {
    if (auth()->check()) {
        return $user->datos();
    }
});

Broadcast::channel('archivoclinico', function ($user) {
    if (auth()->check()) {
        return $user->datos();
    }
});

Broadcast::channel('bs', function ($user) {
    if (auth()->check()) {
        return $user->datos();
    }
});

Broadcast::channel('emergencia', function ($user) {
    if (auth()->check()) {
        return $user->datos();
    }
});

Broadcast::channel('cita', function ($user) {
    if (auth()->check()) {
        return $user->datos();
    }
});

Broadcast::channel('cupo', function ($user) {
    if (auth()->check()) {
        return $user->datos();
    }
});

Broadcast::channel('auth', function ($user) {
    return auth()->check();
});


Broadcast::channel('private-channel.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('farmacia', function ($user) {
    if (auth()->check()) {
        return $user->datos();
    }
});

Broadcast::channel('common', function ($user) {
    if (auth()->check()) {
        return $user->datos();
    }
});

Broadcast::channel('epidemio', function ($user) {
    if (auth()->check()) {
        return $user->datos();
    }
});

Broadcast::channel('signature.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('log', function ($user) {
    return auth()->check();
});
Broadcast::channel('derivacion', function ($user) {
    if (auth()->check()) {
        return $user->datos(); // Asegúrate de que este método exista en el modelo User
    }
});