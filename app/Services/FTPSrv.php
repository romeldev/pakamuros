<?php

namespace App\Services;

use Modules\ArchivoClinico\Models\FTPReader;
use \Illuminate\Support\Collection;

// use FTP\Connection;

class FTPSrv
{

    protected $conn;
    protected string $usr;
    protected string $pwd;
    private Collection $conditions;

    public function __construct($ftp_server = null, $usr = null, $pwd = null)
    {
        if (!isset($ftp_server)) {
            $ftp_server = env('FTP_SERVER');
        }
        if (!isset($usr)) {
            $this->usr = env('FTP_USER');
        }
        if (!isset($pwd)) {
            $this->pwd = env('FTP_PASSWORD');
        }
        if ($conn = ftp_connect($ftp_server)) {
            $this->conn = $conn;
        } else {
            throw new \Exception("No se pudo conectar al servidor FTP");
        }

        $this->login();
        $this->conditions = collect([]);
    }

    public function __destruct()
    {
        $this->close();
    }

    private function login()
    {
        if (!ftp_login($this->conn, $this->usr, $this->pwd)) {
            throw new \Exception("No se pudo iniciar sesión en el servidor FTP");
        }
    }

    public function close()
    {
        ftp_close($this->conn);
    }

    public function where($key, $operator = null, $value) : FTPSrv
    {
        $this->conditions->push([
            'key' => $key,
            'operator' => $operator,
            'value' => $value,
        ]);
        return $this;
    }

    public function chdir($remote_directory)
    {
        if (!ftp_chdir($this->conn, $remote_directory)) {
            throw new \Exception("No se pudo cambiar al directorio: $remote_directory");
        }
    }

    public function get($remote_file, $local_file)
    {
        if (!ftp_get($this->conn, $local_file, $remote_file, FTP_BINARY)) {
            throw new \Exception("No se pudo descargar el archivo");
        }
    }

    public function list($directory)
    {
        $this->chdir($directory);
        $fileList = ftp_mlsd($this->conn, ".");
        if ($fileList === false) {
            throw new \Exception("No se pudo listar los archivos en el directorio: $directory");
        }
        $readers = collect([]);
        foreach ($fileList as $file) {
            if ($this->check_conditions($file)){
                $readers->push(new FTPReader($file, $directory));
            }
        }
        // $fileList = collect($fileList)->map(function ($file) use ($directory) {
        //     return new FTPReader($file, $directory);
        // });
        //short by name
        $readers = $readers->sortBy('name')->values();

        return $readers;
    }

    private function check_conditions($file){
        $this->conditions->each(function ($condition) use ($file) {
            $key = $condition['key'];
            $operator = $condition['operator'];
            $value = $condition['value'];
            if ($operator == null) {
                if ($file->$key != $value) {
                    return false;
                }
            } else {
                switch ($operator) {
                    case '=':
                        if ($file->$key != $value) {
                            return false;
                        }
                        break;
                    case '!=':
                        if ($file->$key == $value) {
                            return false;
                        }
                        break;
                    case 'like':
                        if (strpos($file->$key, $value) === false) {
                            return false;
                        }
                        break;
                    case 'not like':
                        if (strpos($file->$key, $value) !== false) {
                            return false;
                        }
                        break;
                    default:
                        throw new \Exception("Operador no soportado: $operator");
                }
            }
        });
        return true;
    }
}
