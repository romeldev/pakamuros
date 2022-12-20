<?php

namespace App\Services;

use PHPJasper\PHPJasper;

class Jasper
{
    protected PHPJasper $phpJasper;

    public function __construct()
    {
        $this->phpJasper = new PHPJasper();
    }

    public function output() : string
    {
        return $this->phpJasper->output();
    }

    public static function generate($input, $options)
    {
        $instance = new Jasper();
        try {
            $uniqueName = uniqid('jasper_');
            $output = base_path("vendor/geekcom/phpjasper/examples/$uniqueName");
            
            $instance->phpJasper->process(
                $input,
                $output,
                $options
            )
            ->execute();
            return $output.'.pdf';
        } catch (\Exception $e) {
            // dd($instance->output());
            throw $e;
        }
        
        // ->output();
    }

    public static function conn($conn): array
    {
        $data = config('database.connections')[$conn];

        $jdbcUrl = "jdbc:sqlserver://{$data["host"]}:{$data["port"]};databaseName={$data["database"]}";

        return [
            'driver' => "generic",
            'username' => $data["username"],
            'password' => $data["password"],
            'host' => $data["host"],
            'database' => $data["database"],
            'port' => $data["port"],
            'jdbc_driver' => 'com.microsoft.sqlserver.jdbc.SQLServerDriver',
            'jdbc_url' => $jdbcUrl,
            // 'jdbc_dir' => "C:/laragon/www/sgh/resources/jasper/jdbc",
        ];
    }

}