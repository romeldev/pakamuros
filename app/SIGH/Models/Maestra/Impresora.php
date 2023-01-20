<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelBase;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

class Impresora extends ModelBase {

    protected $table = 'Impresoras';

    protected $primaryKey = 'IdImpresora';

    const CONN_TYPE_NETWORK = 1;

    const CONN_TYPE_WINDOWS = 2;

    const CONN_TYPE_FILE = 3;

    protected $fillable = [
        'Nombre',
        'Conexion',
        'TipoConexion',
        'Ancho',
        'Puntos',
    ];

    protected $casts = [
        'Puntos' => 'integer',
    ];

    public static function connector($printName)
    {
        $impresora = Impresora::firstWhere('Nombre', $printName);
        return $impresora->connector;
    }

    public function getConnectorAttribute()
    {
        // $connector = new WindowsPrintConnector("smb://Hgj0363/epsondev");
        // $connector = new WindowsPrintConnector("smb://192.168.81.37/epsondev");
        $connector = null;
        if( $this->TipoConexion == self::CONN_TYPE_NETWORK ){
            $meta = explode(':', $this->Conexion);
            $ip = isset($meta[0])? trim($meta[0]): null;
            $port = isset($meta[1])? trim($meta[1]): null;
            $connector = new NetworkPrintConnector($ip, $port);
        }else if( $this->TipoConexion == self::CONN_TYPE_WINDOWS ){
            $connector = new WindowsPrintConnector($this->Conexion);
        }else if( $this->TipoConexion == self::CONN_TYPE_FILE ){
            $connector = new FilePrintConnector($this->Conexion);
        }
        return $connector;
    }
}
