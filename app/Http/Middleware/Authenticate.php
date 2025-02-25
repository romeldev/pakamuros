<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {

            // ver si la solicitud viene de rutas tipo /oauth/*
            if (strpos($request->path(), 'oauth') !== false) {
                return route('oauth.login');
            }

            return route('login');
        }
    }
}
