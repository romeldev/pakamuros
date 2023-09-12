<?php

namespace App\Services;

use Modules\ArchivoClinico\Models\FTPReader;

// use FTP\Connection;

class FTPSrv
{

    protected $conn;
    protected string $usr;
    protected string $pwd;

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
        $fileList = collect($fileList)->map(function ($file) use ($directory) {
            return new FTPReader($file, $directory);
        });
        //short by name
        $fileList = $fileList->sortBy('name')->values();

        return $fileList;
    }


}
