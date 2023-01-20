<?php

namespace App\Services;

use App\SIGH\Models\Maestra\Impresora;
use Mike42\Escpos\Printer as EscposPrinter;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

class Printer extends EscposPrinter
{
    const CONN_TYPE_NETWORK = 1;

    const CONN_TYPE_WINDOWS = 2;

    const CONN_TYPE_FILE = 3;

    public $impresora;

    protected $fillable = [
        'name',
        'conn',
        'conn_type',
        'width',
    ];

    public static function name($name)
    {
        // $impresora =  Impresora::where('name', $name)->first();
        $impresora = Impresora::firstWhere('Nombre', $name);

        $connector = self::printConnector($impresora->TipoConexion, $impresora->Conexion);

        $instance = new static($connector);

        return $instance;
    }

    public static function printConnector($TipoConexion, $Conexion)
    {
        // $connector = new WindowsPrintConnector("smb://Hgj0363/epsondev");
        // $connector = new WindowsPrintConnector("smb://192.168.81.37/epsondev");
        $connector = null;
        if( $TipoConexion == self::CONN_TYPE_NETWORK ){
            $meta = explode(':', $Conexion);
            $ip = isset($meta[0])? trim($meta[0]): null;
            $port = isset($meta[1])? trim($meta[1]): null;
            $connector = new NetworkPrintConnector($ip, $port);
        }else if( $TipoConexion == self::CONN_TYPE_WINDOWS ){
            $connector = new WindowsPrintConnector($Conexion);
        }else if( $TipoConexion == self::CONN_TYPE_FILE ){
            $connector = new FilePrintConnector($Conexion);
        }
        return $connector;
    }

    public function print()
    {
        // $printer = new Printer($this->connector);
        // $this->text("Hello World!\n");
        // $this->cut();
        // $this->close();
    }


}
