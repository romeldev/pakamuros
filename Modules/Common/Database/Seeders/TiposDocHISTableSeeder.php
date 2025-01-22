<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class TiposDocHISTableSeeder extends Seeder
{

    public function run()
    {
        Model::unguard();

        DB::table('TiposDocHIS')->insert([
            ['IdDocHis' => 0, 'Codigo' => 'SDI', 'Descripcion' => 'Sin Documento', 'fg_estado' => 1, 'longitud' => null, 'TipoCaracter' => null, 'TipoLongitud' => null, 'IdFuncion' => null],
            ['IdDocHis' => 1, 'Codigo' => 'DNI', 'Descripcion' => 'Documento Nacional de Identidad', 'fg_estado' => 1, 'longitud' => 8, 'TipoCaracter' => 5, 'TipoLongitud' => 1, 'IdFuncion' => null],
            ['IdDocHis' => 2, 'Codigo' => 'CE', 'Descripcion' => 'Carnet de Extranjería', 'fg_estado' => 1, 'longitud' => 12, 'TipoCaracter' => 1, 'TipoLongitud' => 0, 'IdFuncion' => null],
            ['IdDocHis' => 3, 'Codigo' => 'PASS', 'Descripcion' => 'Pasaporte', 'fg_estado' => 1, 'longitud' => 12, 'TipoCaracter' => 1, 'TipoLongitud' => 0, 'IdFuncion' => null],
            ['IdDocHis' => 4, 'Codigo' => 'DIE', 'Descripcion' => 'Documento de Identidad Extranjero', 'fg_estado' => 1, 'longitud' => 15, 'TipoCaracter' => 1, 'TipoLongitud' => 0, 'IdFuncion' => null],
            // ['IdDocHis' => 5, 'Codigo' => 'S/ DOCUMENTO', 'Descripcion' => 'Sin Documento', 'fg_estado' => 1, 'longitud' => null, 'TipoCaracter' => null, 'TipoLongitud' => null, 'IdFuncion' => null],
            ['IdDocHis' => 5, 'Codigo' => 'CNV', 'Descripcion' => 'Certificado de Nacido Vivo', 'fg_estado' => 1, 'longitud' => null, 'TipoCaracter' => null, 'TipoLongitud' => null, 'IdFuncion' => null],
        ]);
    }
}
