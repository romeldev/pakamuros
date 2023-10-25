<?php

namespace Modules\SISPRO\Console;

use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;


use Aranyasen\HL7\Message; // If Message is used
use Aranyasen\HL7\Messages\ACK; // If ACK is used

class TCPServerOld extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tcp:server';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Starts the TCP server';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        // $address = '127.0.0.1';

        $address = '192.168.81.249';

        $port = 21110;

        $server = stream_socket_server("tcp://$address:$port", $errno, $errstr);

        if (!$server) {
            $this->error("Error starting TCP server: $errstr ($errno)");
            return;
        }

        $this->info("TCP server started on $address:$port");

        while (true) {

            $client = stream_socket_accept($server, -1);

            if($client){

                $this->info("New client connected!");


                // Aquí puedes manejar la lógica para procesar las solicitudes y respuestas del cliente
                $message = fread($client, 4096);
                $this->info($message);
                $message = $this->readMessage($message);

                $ackResponse = $this->buildACKMessage($message);
                $this->warn($ackResponse);

                fwrite($client, $ackResponse);

                // fclose($client);
            }
        }

        fclose($server);
    }


    private function readMessage($message)
    {
        // Reemplazar Framing Header (\x0B) por ""
        $message = str_replace("\x0B", "", $message);
        // Reemplazar Footer (\x1C\x0D) por ""
        $message = str_replace("\x1C\x0D", "", $message);
        // Decodificar el mensaje utilizando la codificación "windows-1252"
        $message = mb_convert_encoding($message, "UTF-8", "windows-1252");

        return $message;
    }

    private function buildACKMessage($message)
    {
        $message = new Message($message); // Either \n or \r can be used as segment endings

        $ackResponse = new ACK($message);

        return "\x0B".$ackResponse->toString()."\x1C\x0D";
    }

    /**
     * Get the console command arguments.
     *
     * @return array
     */
    protected function getArguments()
    {
        return [
            ['example', InputArgument::REQUIRED, 'An example argument.'],
        ];
    }

    /**
     * Get the console command options.
     *
     * @return array
     */
    protected function getOptions()
    {
        return [
            ['example', null, InputOption::VALUE_OPTIONAL, 'An example option.', null],
        ];
    }
}
