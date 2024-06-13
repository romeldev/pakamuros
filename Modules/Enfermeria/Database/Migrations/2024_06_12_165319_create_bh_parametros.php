<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
            $table->string('Tipo',1);
            $table->boolean('Editable')->default(false);
            $table->string('G1')->nullable();
            $table->string('G2')->nullable();
            $table->integer('Orden');

            DB::table('BhParametros')->insert([
                ['Nombre' => 'DIETA',           'Tipo'=> 'I', 'G1'=>'VOE', 'G2'=>null, 'Editable'=> false, 'Orden'=>1],
                ['Nombre' => 'HIDRATACION',     'Tipo'=> 'I', 'G1'=>'VOE', 'G2'=>null,  'Editable'=> false, 'Orden'=>2],
                ['Nombre' => 'TRATAMIENTO',     'Tipo'=> 'I', 'G1'=>'VOE', 'G2'=>null,  'Editable'=> false, 'Orden'=>3],

                ['Nombre' => 'Cloruro de sodio al 0.9%',    'Tipo'=> 'I', 'G2'=>'SOL', 'G1'=>'VPA', 'Editable'=> false, 'Orden'=>4],
                ['Nombre' => 'Dextrosa',                    'Tipo'=> 'I', 'G2'=>'SOL', 'G1'=>'VPA', 'Editable'=> false, 'Orden'=>5],
                ['Nombre' => 'SOL01',                       'Tipo'=> 'I', 'G2'=>'SOL', 'G1'=>'VPA', 'Editable'=> true, 'Orden'=>6],
                ['Nombre' => 'SOL02',                       'Tipo'=> 'I', 'G2'=>'SOL', 'G1'=>'VPA', 'Editable'=> true, 'Orden'=>7],

                ['Nombre' => 'Paquete Globular',            'Tipo'=> 'I', 'G2'=>'HEM', 'G1'=>'VPA', 'Editable'=> false, 'Orden'=>8],
                ['Nombre' => 'Plasma Fresco Congelado',     'Tipo'=> 'I', 'G2'=>'HEM', 'G1'=>'VPA', 'Editable'=> false, 'Orden'=>9],
                ['Nombre' => 'HEM01',                       'Tipo'=> 'I', 'G2'=>'HEM', 'G1'=>'VPA', 'Editable'=> true, 'Orden'=>10],
                ['Nombre' => 'HEM02',                       'Tipo'=> 'I', 'G2'=>'HEM', 'G1'=>'VPA', 'Editable'=> true, 'Orden'=>11],

                ['Nombre' => 'TRATAMIENTO',                 'Tipo'=> 'I', 'G1'=>'VPA', 'G2'=>null, 'Editable'=> false, 'Orden'=>12],
                ['Nombre' => 'NUTRICION',                   'Tipo'=> 'I', 'G1'=>'VPA', 'G2'=>null, 'Editable'=> false, 'Orden'=>13],

                // EGRESOS

                ['Nombre' => 'DIUREIS',                     'Tipo'=> 'E', 'G1'=>null, 'G2'=>null, 'Editable'=> false,'Orden'=>1],
                ['Nombre' => 'DEPOSICIÓN',                  'Tipo'=> 'E', 'G1'=>null, 'G2'=>null, 'Editable'=> false, 'Orden'=>2],
                ['Nombre' => 'VÓMITO',                      'Tipo'=> 'E', 'G1'=>null, 'G2'=>null, 'Editable'=> false, 'Orden'=>3],
                ['Nombre' => 'ASPIRACIÓN',                  'Tipo'=> 'E', 'G1'=>null, 'G2'=>null, 'Editable'=> false, 'Orden'=>4],

                ['Nombre' => 'DRE01',                       'Tipo'=> 'E', 'G1'=>'DRE', 'G2'=>null, 'Editable'=> true, 'Orden'=>5],
                ['Nombre' => 'DRE02',                       'Tipo'=> 'E', 'G1'=>'DRE', 'G2'=>null, 'Editable'=> true, 'Orden'=>6],
                ['Nombre' => 'DRE03',                       'Tipo'=> 'E', 'G1'=>'DRE', 'G2'=>null, 'Editable'=> true, 'Orden'=>7],

                ['Nombre' => 'OE01',                       'Tipo'=> 'E', 'G1'=>'OE', 'G2'=>null, 'Editable'=> true, 'Orden'=>8],
                ['Nombre' => 'OE02',                       'Tipo'=> 'E', 'G1'=>'OE', 'G2'=>null, 'Editable'=> true, 'Orden'=>9],

                ['Nombre' => 'Basales',                     'Tipo'=> 'E', 'G1'=>'PEIN', 'G2'=>null, 'Editable'=> false, 'Orden'=>10],
                ['Nombre' => 'Fiebre/Febrícula',            'Tipo'=> 'E', 'G1'=>'PEIN', 'G2'=>null, 'Editable'=> false, 'Orden'=>11],
                ['Nombre' => 'Taquipnea',                   'Tipo'=> 'E', 'G1'=>'PEIN', 'G2'=>null, 'Editable'=> false, 'Orden'=>12],
                ['Nombre' => 'VM/Traqueotomía',             'Tipo'=> 'E', 'G1'=>'PEIN', 'G2'=>null, 'Editable'=> false, 'Orden'=>13],
                ['Nombre' => 'Sudoración/Diaforesis',       'Tipo'=> 'E', 'G1'=>'PEIN', 'G2'=>null, 'Editable'=> false, 'Orden'=>14],

            ]);

        });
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
