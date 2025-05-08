<?php
namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Modules\Log\Services\ServiceNotifier;

class TestController extends Controller
{
    public function index(Request $request)
    {
        $notifier = new ServiceNotifier("DEVELOPER");
        $notifier->sendTelegramMessage("Hello world at " . now(), "HTML");
        dd("Notified!");
    }
}
