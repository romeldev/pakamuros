<?php

namespace App\Services;

use PHPJasper\PHPJasper;

class JReport
{
    protected PHPJasper $jasper;

    protected $input;

    protected $output = false;

    protected $options = [];

    public function __construct()
    {
        $this->jasper = new PHPJasper();
    }

    public function setInput($value)
    {
        $this->input = $value;
    }

    public function setOutput($value)
    {
        $this->output = $value;
    }

    public function setOptions($value=[])
    {
        $this->options = $value;
    }

    public function make()
    {
        $this->output = $this->output? $this->output: base_path('storage\app\jasper\\').uniqid('jasper_');
        try {
            $x = $this->jasper->process(
                $this->input,
                $this->output,
                $this->options
            )
            // ->output();
            ->execute();
            return $this->output;
        } catch (\Exception $e) {
            // dd($instance->output());
            throw $e;
        }
    }

    public function output()
    {
        return $this->jasper->output();
    }

    public static function response($file, $prettyName, $deleteFileAfterSend=true)
    {
        return response()->file($file);
        return response()->file($file, ['Content-Disposition' => 'inline; filename="'.$prettyName.'"'])->deleteFileAfterSend($deleteFileAfterSend);
    }

    public function generate($input, $output, $options)
    {
        try {
            $uniqueName = uniqid('jasper_');
            $output = base_path("vendor/geekcom/phpjasper/examples/$uniqueName");

            $this->jasper->process(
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
    }

    public static function generateFile($input, $options)
    {
        $instance = new Jasper();
        try {
            $uniqueName = uniqid('jasper_');
            $output = base_path("vendor/geekcom/phpjasper/examples/$uniqueName");

            $instance->jasper->process(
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
