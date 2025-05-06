<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Log\Jobs\DemoJob;

class TestController extends Controller
{
    public function index(Request $request)
    {
        DemoJob::dispatch("Message at: ".now()->format('Y-m-d\TH:i:s.vP'));
        DemoJob::dispatch("Message at: ".now()->format('Y-m-d\TH:i:s.vP'));
        DemoJob::dispatch("Message at: ".now()->format('Y-m-d\TH:i:s.vP'));
        DemoJob::dispatch("Message at: ".now()->format('Y-m-d\TH:i:s.vP'));
        DemoJob::dispatch("Message at: ".now()->format('Y-m-d\TH:i:s.vP'));
        DemoJob::dispatch("Message at: ".now()->format('Y-m-d\TH:i:s.vP'));
        DemoJob::dispatch("Message at: ".now()->format('Y-m-d\TH:i:s.vP'));
        DemoJob::dispatch("Message at: ".now()->format('Y-m-d\TH:i:s.vP'));
        DemoJob::dispatch("Message at: ".now()->format('Y-m-d\TH:i:s.vP'));
        DemoJob::dispatch("Message at: ".now()->format('Y-m-d\TH:i:s.vP'));
        dd('ok!');
    }
}
