<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Enfermeria\Models\BalanceHidricoParametro;

class CreateBhParametros extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('BhParametros', function (Blueprint $table) {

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
            ['Nombre' => 'DIETA',           'Codigo'=> 'Dieta',         'Tipo'=> 'I', 'G1'=>'VOE', 'G2'=>null, 'Editable'=> false, 'Orden'=>1],
            ['Nombre' => 'HIDRATACION',     'Codigo'=> 'Hidratacion',   'Tipo'=> 'I', 'G1'=>'VOE', 'G2'=>null,  'Editable'=> false, 'Orden'=>2],
            ['Nombre' => 'TRATAMIENTO',     'Codigo'=> 'TratamientoVOE',   'Tipo'=> 'I', 'G1'=>'VOE', 'G2'=>null,  'Editable'=> false, 'Orden'=>3],

            ['Nombre' => 'Cloruro de sodio al 0.9%',    'Codigo'=> 'NaCl', 'Tipo'=> 'I', 'G2'=>'SOL', 'G1'=>'VPA', 'Editable'=> false, 'Orden'=>4],
            ['Nombre' => 'Dextrosa',                    'Codigo'=> 'Dextrosa', 'Tipo'=> 'I', 'G2'=>'SOL', 'G1'=>'VPA', 'Editable'=> false, 'Orden'=>5],
            ['Nombre' => 'SOL01',                       'Codigo'=> 'SOL01', 'Tipo'=> 'I', 'G2'=>'SOL', 'G1'=>'VPA', 'Editable'=> true, 'Orden'=>6],
            ['Nombre' => 'SOL02',                       'Codigo'=> 'SOL02', 'Tipo'=> 'I', 'G2'=>'SOL', 'G1'=>'VPA', 'Editable'=> true, 'Orden'=>7],

            ['Nombre' => 'Paquete Globular',            'Codigo'=> 'Pg', 'Tipo'=> 'I', 'G2'=>'HEM', 'G1'=>'VPA', 'Editable'=> false, 'Orden'=>8],
            ['Nombre' => 'Plasma Fresco Congelado',     'Codigo'=> 'PfC', 'Tipo'=> 'I', 'G2'=>'HEM', 'G1'=>'VPA', 'Editable'=> false, 'Orden'=>9],
            ['Nombre' => 'HEM01',                       'Codigo'=> 'HEM01', 'Tipo'=> 'I', 'G2'=>'HEM', 'G1'=>'VPA', 'Editable'=> true, 'Orden'=>10],
            ['Nombre' => 'HEM02',                       'Codigo'=> 'HEM02', 'Tipo'=> 'I', 'G2'=>'HEM', 'G1'=>'VPA', 'Editable'=> true, 'Orden'=>11],

            ['Nombre' => 'TRATAMIENTO',                 'Codigo'=> 'TratamientoVPA', 'Tipo'=> 'I', 'G1'=>'VPA', 'G2'=>null, 'Editable'=> false, 'Orden'=>12],
            ['Nombre' => 'NUTRICION',                   'Codigo'=> 'Nutricion', 'Tipo'=> 'I', 'G1'=>'VPA', 'G2'=>null, 'Editable'=> false, 'Orden'=>13],
            ['Nombre' => 'AGUA DE OXIDACION',           'Codigo'=> 'AguaOx', 'Tipo'=> 'I', 'G1'=>null, 'G2'=>null, 'Editable'=> false, 'Orden'=>14],

            // EGRESOS

            ['Nombre' => 'DIUREIS',                     'Codigo'=> 'Diuresis', 'Tipo'=> 'E', 'G1'=>null, 'G2'=>null, 'Editable'=> false,'Orden'=>1],
            ['Nombre' => 'DEPOSICIÓN',                  'Codigo'=> 'Deposicion', 'Tipo'=> 'E', 'G1'=>null, 'G2'=>null, 'Editable'=> false, 'Orden'=>2],
            ['Nombre' => 'VÓMITO',                      'Codigo'=> 'Vomito', 'Tipo'=> 'E', 'G1'=>null, 'G2'=>null, 'Editable'=> false, 'Orden'=>3],
            ['Nombre' => 'ASPIRACIÓN',                  'Codigo'=> 'Aspiracion', 'Tipo'=> 'E', 'G1'=>null, 'G2'=>null, 'Editable'=> false, 'Orden'=>4],

            ['Nombre' => 'DRE01',                       'Codigo'=> 'DRE01', 'Tipo'=> 'E', 'G1'=>'DRE', 'G2'=>null, 'Editable'=> true, 'Orden'=>5],
            ['Nombre' => 'DRE02',                       'Codigo'=> 'DRE02', 'Tipo'=> 'E', 'G1'=>'DRE', 'G2'=>null, 'Editable'=> true, 'Orden'=>6],
            ['Nombre' => 'DRE03',                       'Codigo'=> 'DRE03', 'Tipo'=> 'E', 'G1'=>'DRE', 'G2'=>null, 'Editable'=> true, 'Orden'=>7],

            ['Nombre' => 'OE01',                       'Codigo'=> 'OE01', 'Tipo'=> 'E', 'G1'=>'OE', 'G2'=>null, 'Editable'=> true, 'Orden'=>8],
            ['Nombre' => 'OE02',                       'Codigo'=> 'OE02', 'Tipo'=> 'E', 'G1'=>'OE', 'G2'=>null, 'Editable'=> true, 'Orden'=>9],

            ['Nombre' => 'Basales',                     'Codigo'=> 'Basales', 'Tipo'=> 'E', 'G1'=>'PEIN', 'G2'=>null, 'Editable'=> false, 'Orden'=>10],
            ['Nombre' => 'Fiebre/Febrícula',            'Codigo'=> 'FiFe', 'Tipo'=> 'E', 'G1'=>'PEIN', 'G2'=>null, 'Editable'=> false, 'Orden'=>11],
            ['Nombre' => 'Taquipnea',                   'Codigo'=> 'Taquipnea', 'Tipo'=> 'E', 'G1'=>'PEIN', 'G2'=>null, 'Editable'=> false, 'Orden'=>12],
            ['Nombre' => 'VM/Traqueotomía',             'Codigo'=> 'VmTraq', 'Tipo'=> 'E', 'G1'=>'PEIN', 'G2'=>null, 'Editable'=> false, 'Orden'=>13],
            ['Nombre' => 'Sudoración/Diaforesis',       'Codigo'=> 'SuDia', 'Tipo'=> 'E', 'G1'=>'PEIN', 'G2'=>null, 'Editable'=> false, 'Orden'=>14],

        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('BhParametros');
    }
}
