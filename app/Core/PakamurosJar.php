<?php

namespace App\Core;

use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;

class PakamurosJar
{
    public static function bin()
    {
        return realpath(base_path('bin/pk/pakamuros.jar'));
    }

    public static function exec(...$args)
    {
        if(count($args) === 1) $args = $args[0];
        $args = implode(' ', $args);

        $cmd = [
            'java', 
            '-jar', 
            self::bin(), 
        ];

        $fullCmd = array_merge($cmd, explode(' ', $args));
        $cmdText = implode(' ', $fullCmd);


        $output = [];
        $returnCode = null;
        exec($cmdText, $output, $returnCode);

        // Imprimir el resultado
        if ($returnCode === 0) {
            $data = json_decode($output[0], true);
            return $data;
        } else {
            \Log::error("Error al ejecutar el comando $cmdText. Código de retorno: $returnCode");
            return null;
        }
    } 

    public static function exec2($args)
    {
        $command = [
            'java', 
            '-jar', 
            self::bin(), 
        ];

        $fullCommand = array_merge($command, $args);

        $process = new Process($fullCommand);
        
        try {
            die($process->getCommandLine());
            $process->mustRun();
            dd($process->getOutput());
        } catch (ProcessFailedException $exception) {
            dd($exception->getMessage());
        }
    }
}