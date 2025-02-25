<?php

namespace Modules\OAuth\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Route;

class OAuthController extends Controller
{
    public function test(Request $request)
    {

        $allRoutes = Route::getRoutes();

        foreach($allRoutes as $route) {
            echo $route->uri . '<br>';
        }
    }
}
