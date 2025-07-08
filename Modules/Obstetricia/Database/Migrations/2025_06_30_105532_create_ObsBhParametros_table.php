<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Obstetricia\Models\BalanceHidricoParametro;

class CreateObsBhParametrosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsBhParametros', function (Blueprint $table) {
            $table->increments('IdParametro');
            $table->string('Nombre');
            $table->string('Codigo',20)->unique();
            $table->string('Tipo',1);
            $table->boolean('Editable')->default(false);
            $table->string('G1',10)->nullable();
            $table->string('G2',10)->nullable();
            $table->integer('Orden');
        });

        BalanceHidricoParametro::insert([
            ['Nombre' => 'DIETA',           'Codigo'=> 'DIET',         'Tipo'=> 'I', 'G1'=>'VOE', 'G2'=>null, 'Editable'=> false, 'Orden'=>1],
            ['Nombre' => 'HIDRATACION',     'Codigo'=> 'HIDR',   'Tipo'=> 'I', 'G1'=>'VOE', 'G2'=>null,  'Editable'=> false, 'Orden'=>2],
            ['Nombre' => 'TRATAMIENTO',     'Codigo'=> 'TRATVOE',   'Tipo'=> 'I', 'G1'=>'VOE', 'G2'=>null,  'Editable'=> false, 'Orden'=>3],

            ['Nombre' => 'Cloruro de sodio al 0.9%',    'Codigo'=> 'NACL', 'Tipo'=> 'I', 'G2'=>'SOL', 'G1'=>'VPA', 'Editable'=> false, 'Orden'=>4],
            ['Nombre' => 'Dextrosa',                    'Codigo'=> 'DEXT', 'Tipo'=> 'I', 'G2'=>'SOL', 'G1'=>'VPA', 'Editable'=> false, 'Orden'=>5],
            ['Nombre' => 'SOL01',                       'Codigo'=> 'SOL01', 'Tipo'=> 'I', 'G2'=>'SOL', 'G1'=>'VPA', 'Editable'=> true, 'Orden'=>6],
            ['Nombre' => 'SOL02',                       'Codigo'=> 'SOL02', 'Tipo'=> 'I', 'G2'=>'SOL', 'G1'=>'VPA', 'Editable'=> true, 'Orden'=>7],
            ['Nombre' => 'SOL03',                       'Codigo'=> 'SOL03', 'Tipo'=> 'I', 'G2'=>'SOL', 'G1'=>'VPA', 'Editable'=> true, 'Orden'=>8],

            ['Nombre' => 'Paquete Globular',            'Codigo'=> 'PG', 'Tipo'=> 'I', 'G2'=>'HEM', 'G1'=>'VPA', 'Editable'=> false, 'Orden'=>9],
            ['Nombre' => 'Plasma Fresco Congelado',     'Codigo'=> 'PFC', 'Tipo'=> 'I', 'G2'=>'HEM', 'G1'=>'VPA', 'Editable'=> false, 'Orden'=>10],
            ['Nombre' => 'HEM01',                       'Codigo'=> 'HEM01', 'Tipo'=> 'I', 'G2'=>'HEM', 'G1'=>'VPA', 'Editable'=> true, 'Orden'=>11],
            ['Nombre' => 'HEM02',                       'Codigo'=> 'HEM02', 'Tipo'=> 'I', 'G2'=>'HEM', 'G1'=>'VPA', 'Editable'=> true, 'Orden'=>12],
            ['Nombre' => 'HEM03',                       'Codigo'=> 'HEM03', 'Tipo'=> 'I', 'G2'=>'HEM', 'G1'=>'VPA', 'Editable'=> true, 'Orden'=>13],

            ['Nombre' => 'TRATAMIENTO',                 'Codigo'=> 'TRATVPA', 'Tipo'=> 'I', 'G1'=>'VPA', 'G2'=>null, 'Editable'=> false, 'Orden'=>14],
            ['Nombre' => 'NUTRICION',                   'Codigo'=> 'NUTR', 'Tipo'=> 'I', 'G1'=>'VPA', 'G2'=>null, 'Editable'=> false, 'Orden'=>15],
            ['Nombre' => 'AGUA DE OXIDACION',           'Codigo'=> 'H2OX', 'Tipo'=> 'I', 'G1'=>null, 'G2'=>null, 'Editable'=> false, 'Orden'=>16],

            // EGRESOS

            ['Nombre' => 'DIUREIS',                     'Codigo'=> 'DIUR', 'Tipo'=> 'E', 'G1'=>null, 'G2'=>null, 'Editable'=> false,'Orden'=>1],
            ['Nombre' => 'DEPOSICIÓN',                  'Codigo'=> 'DEP', 'Tipo'=> 'E', 'G1'=>null, 'G2'=>null, 'Editable'=> false, 'Orden'=>2],
            ['Nombre' => 'VÓMITO',                      'Codigo'=> 'VOM', 'Tipo'=> 'E', 'G1'=>null, 'G2'=>null, 'Editable'=> false, 'Orden'=>3],
            ['Nombre' => 'ASPIRACIÓN',                  'Codigo'=> 'ASP', 'Tipo'=> 'E', 'G1'=>null, 'G2'=>null, 'Editable'=> false, 'Orden'=>4],

            ['Nombre' => 'DRENAJE',                     'Codigo'=> 'DRE01', 'Tipo'=> 'E', 'G1'=>'DRE', 'G2'=>null, 'Editable'=> true, 'Orden'=>5],
            ['Nombre' => 'DRE02',                       'Codigo'=> 'DRE02', 'Tipo'=> 'E', 'G1'=>'DRE', 'G2'=>null, 'Editable'=> true, 'Orden'=>6],
            ['Nombre' => 'DRE03',                       'Codigo'=> 'DRE03', 'Tipo'=> 'E', 'G1'=>'DRE', 'G2'=>null, 'Editable'=> true, 'Orden'=>7],
            ['Nombre' => 'DRE04',                       'Codigo'=> 'DRE04', 'Tipo'=> 'E', 'G1'=>'DRE', 'G2'=>null, 'Editable'=> true, 'Orden'=>8],

            ['Nombre' => 'OE01',                       'Codigo'=> 'OE01', 'Tipo'=> 'E', 'G1'=>'OE', 'G2'=>null, 'Editable'=> true, 'Orden'=>9],
            ['Nombre' => 'OE02',                       'Codigo'=> 'OE02', 'Tipo'=> 'E', 'G1'=>'OE', 'G2'=>null, 'Editable'=> true, 'Orden'=>10],
            ['Nombre' => 'OE03',                       'Codigo'=> 'OE03', 'Tipo'=> 'E', 'G1'=>'OE', 'G2'=>null, 'Editable'=> true, 'Orden'=>11],

            ['Nombre' => 'Basales',                     'Codigo'=> 'BAS', 'Tipo'=> 'E', 'G1'=>'PEIN', 'G2'=>null, 'Editable'=> false, 'Orden'=>12],
            ['Nombre' => 'Fiebre/Febrícula',            'Codigo'=> 'FIFE', 'Tipo'=> 'E', 'G1'=>'PEIN', 'G2'=>null, 'Editable'=> false, 'Orden'=>13],
            ['Nombre' => 'Taquipnea',                   'Codigo'=> 'TAQP', 'Tipo'=> 'E', 'G1'=>'PEIN', 'G2'=>null, 'Editable'=> false, 'Orden'=>14],
            ['Nombre' => 'VM/Traqueotomía',             'Codigo'=> 'VMTRAQ', 'Tipo'=> 'E', 'G1'=>'PEIN', 'G2'=>null, 'Editable'=> false, 'Orden'=>15],
            ['Nombre' => 'Sudoración/Diaforesis',       'Codigo'=> 'DIAF', 'Tipo'=> 'E', 'G1'=>'PEIN', 'G2'=>null, 'Editable'=> false, 'Orden'=>16],

        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ObsBhParametros');
    }
}
