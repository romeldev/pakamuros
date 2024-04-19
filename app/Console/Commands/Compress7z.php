<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class Compress7z extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'compress:7z {rutaOrigen} {rutaDestino}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
     * @return int
     */
    public function handle()
    {
        $rutaOrigen = $this->argument('rutaOrigen');
        $rutaDestino = $this->argument('rutaDestino');

        // $cmd = "7z a -t7z -m0=lzma2 -mx=9 -mfb=64 -md=32m -ms=on \"{$rutaDestino}\" \"{$rutaOrigen}\"";

        $bin = base_path('bin\\pktools\\');

        $cmd = "\"{$bin}pktools\" --action=sevenzipped --input=\"{$rutaOrigen}\" --output=\"{$rutaDestino}\"";

        // dd($cmd);

        exec($cmd, $output, $return);

        if($return !== 0) {
            $this->error('Error al comprimir');
            return 1;
        }else {
            $this->info('Compresión exitosa');
            return 0;
        }
    }
}
