<?php

namespace Modules\SISPRO\Models;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ReadImport;

class CatalogoManual  {

    public $medicamentos = [];

    public $insumos = [];

    public $procedimientos = [];

    public function __construct()
    {
        $path = base_path('Modules/SISPRO/Database/Seeders/data/SisFua2Anex1 DB.xls');
        // $path = 'C:\Users\romel\OneDrive\Documentos\SisFua2Anex1 DB.xls';
        $hojas = Excel::toCollection(new ReadImport(), $path);
        $this->medicamentos = $hojas[2];
        $this->insumos = $hojas[3];
        $this->procedimientos = $hojas[4];
    }
}
