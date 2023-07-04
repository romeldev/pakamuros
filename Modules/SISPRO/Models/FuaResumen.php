<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Illuminate\Support\Facades\Storage;
use Modules\SISPRO\Models\Maestra\TipoDocumento;

class FuaResumen extends ModelSISPRO {

    protected $table = 'fua_resumenes';

    protected $primaryKey =  'IdResumen';

    protected $fillable = [
        'Anio',
        'Mes',
        'NroEnvio',
        'NombrePaquete',
        'VersionTrama',
        'CantATE',
        'CantSMI',
        'CantDIA',
        'CantMED',
        'CantINS',
        'CantPRO',
        'CantSER',
        'CantNRN',
        'NombreApp',
        'VersionApp',
        'VersionEnvio',
        'IdTipoDocEmisor',
        'NroDocEmisor',
    ];

    protected $casts = [
        'CantATE' => 'integer',
        'CantSMI' => 'integer',
        'CantDIA' => 'integer',
        'CantMED' => 'integer',
        'CantINS' => 'integer',
        'CantPRO' => 'integer',
        'CantSER' => 'integer',
        'CantNRN' => 'integer',
        'IdTipoDocEmisor' => 'integer',
    ];

    public function calCodigoRenaes()
    {
        $codigo = parametro(280); //'COD RENAES'
        $codigo = str_pad($codigo, 8, '0', STR_PAD_LEFT);
        return $codigo;
    }

    public function generate($anio, $mes, $nroEnvio)
    {
        $nombrePaquete = implode('', [$this->calCodigoRenaes(), $anio, $mes, $nroEnvio]);

        $this->Anio = $anio;
        $this->Mes = $mes;
        $this->NroEnvio = $nroEnvio;
        $this->NombrePaquete = $nombrePaquete.'.zip';
        $this->VersionTrama = '0230'; // Version 2.3
        $this->CantATE = 0;
        $this->CantSMI = 0;
        $this->CantDIA = 0;
        $this->CantMED = 0;
        $this->CantINS = 0;
        $this->CantPRO = 0;
        $this->CantSER = 0;
        $this->CantNRN = 0;
        $this->NombreApp = env('APP_NAME', 'SISPRO');
        $this->VersionApp = env('APP_VERSION', '1.0.1');
        $this->VersionEnvio = '1';
        $this->IdTipoDocEmisor = TipoDocumento::DNI;
        $this->NroDocEmisor = '72918104';
        $this->save();
        // dd('trama', $this->toArray());

        $this->generaZip();
        return $this;




        // $this->Anio => 2021;
        // $this->Mes => 10;
        // $this->NroEnvio => 00076;
        // $this->NombrePaquete => 0000421020211000076;.zip
        // $this->VersionTrama => 0220;
        // $this->CantATE => 8;
        // $this->CantSMI => 0;
        // $this->CantDIA => 15;
        // $this->CantMED => 0;
        // $this->CantINS => 0;
        // $this->CantPRO => 17;
        // $this->CantSER => 0;
        // $this->CantNRN => 0;
        // $this->NombreApp => OPENCLINIC;
        // $this->VersionApp => 5176009;
        // $this->VersionEnvio => 1;
        // $this->IdTipoDocEmisor => 1;
        // $this->NroDocEmisor => 12345678;
    }

    public function generaZip()
    {
        // Storage::disk('fua')->put('demo/ATENCION.TXT', 'contenido...');
        // Storage::disk('fua')->put('demo/ATENCIONDIA.TXT', 'contenido...');
        // Storage::disk('fua')->put('demo/ATENCIONINS.TXT', 'contenido...');
        // Storage::disk('fua')->put('demo/ATENCIONMED.TXT', 'contenido...');
        // Storage::disk('fua')->put('demo/ATENCIONPRO.TXT', 'contenido...');
        // Storage::disk('fua')->put('demo/ATENCIONRN.TXT', 'contenido...');
        // Storage::disk('fua')->put('demo/ATENCIONSER.TXT', 'contenido...');
        // Storage::disk('fua')->put('demo/ATENCIONSMI.TXT', 'contenido...');
        // Storage::disk('fua')->put('demo/RESUMEN.TXT', 'contenido...');




    }
}
