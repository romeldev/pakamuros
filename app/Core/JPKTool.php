<?php

namespace App\Core;

class JPKTool
{
    public static function bin()
    {
        return "C:\\Users\\romel\\Desktop\\java\pktool\\target\\pktool-1.0-SNAPSHOT-jar-with-dependencies.jar";
    }

    public static function exec($action, $args)
    {
        $bin = self::bin();
        $argsTxt = null;
        //verificar si es array
        if(is_array($args)) {
            foreach ($args as $key => $value) {
                $argsTxt .= "--{$key}=\"{$value}\" ";
            }
        }else {
            $argsTxt = $args;
        }

        $cmd = "java -jar \"{$bin}\" {$action} {$argsTxt}";

        exec($cmd, $output, $return);

        if($return !== 0) {
            return [
                'success' => false,
                'message' => 'Error al ejecutar el comando',
            ];
        }else {

            return [
                'success' => true,
                'message' => 'Comando ejecutado con exito',
            ];

            // $res = json_decode($output[0], true);


            // if($res['success'] === false) {
            //     return [
            //         'success' => false,
            //         'message' => $res['error'],
            //     ];
            // }else {
            //     // eliminar clave success
            //     unset($res['success']);
            //     return [
            //         'success' => true,
            //         'message' => 'Operacion existosa',
            //         'data' => $res,
            //     ];
            // }
        }
    }
    public static function writeLines($input, $lines, $x=10, $y=10)
    {
        $output = storage_path('app\\firma\\tmp\writeLines_'.uniqid().'.pdf');

        foreach($lines as $key => $line) {
            $y = (count($lines) - $key) * 10;

            self::writeText($input, $output, $line, $x, $y);

            $input = $output;
        }
        
        $contents = file_get_contents($output);
        if(file_exists($output)) unlink($output); // eliminar archivo output
        return base64_encode($contents);
    }

    public static function writeText($input, $output, $text, $x=10, $y=10)
    {
        $res = self::exec([
            'action' => 'inserttext',
            'input' => $input,
            'output' => $output,
            'text' => $text,
            'text-size' => 10,
            'x' => $x,
            'y' => $y,
        ]);

        if($res['success']==false) {
            throw new \Exception($res['message']);
        }
        return $res;
    }
}
