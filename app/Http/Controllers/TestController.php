<?php

namespace App\Http\Controllers;

use App\Mail\TestMail;
use Illuminate\Support\Facades\Mail;

class TestController extends Controller
{
    public function index()
    {
        // Log::info('TestController index method called');
        // Log::channel('dev')->info('Hello world');
        // Log::channel('slack')->debug('Prueba debug slack: '.now());
        // Log::channel('slack')->emergency('Prueba emergency slack: '.now());
        // Log::channel('slack')->error('Prueba error slack: '.now());
        // Log::channel('slack')->warning('Prueba warning slack: '.now());
        // Log::channel('slack')->info('Prueba info slack: '.now());

        // $start = timerStart();
        // sleep(2);
        // $duration = timerEnd($start, 'h');

        // dd("ok", $duration);

        $this->sendEmail();
    }

    private function sendEmail() {
        Mail::to('romeldira95@gmail.com')
        ->send(new TestMail('Envio de correo a travez de zimbra desde laravel'));
        dd('Correo enviado!');
    }

    private function sendEmail2() {
        $contents = file_get_contents("http://pakamuros-dev.test/reporte/formato-ce/1072427");

        $x = Mail::to('romeldira95@gmail.com')
        // Mail::to('osber.ruiz@hospitaljaen.gob.pe')
        ->send(
            (   new TestMail('Envio de correo a travez de zimbra desde laravel'))
            // ->attachData($contents, 'atencion.pdf', [
            //     'mime' => 'application/pdf',
            // ])
        );
        dd('Correo enviado!');
    }
}
