<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateRefTiposCondicionAltaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('TiposCondicionAlta', function (Blueprint $table) {
            if( !Schema::connection('sigh')->hasColumn('TiposCondicionAlta', 'CodigoContrareferencia') ){
                $table->string('CodigoContrareferencia', 2)->nullable();      
            }
            if( !Schema::connection('sigh')->hasColumn('TiposCondicionAlta', 'CodigoReferencia') ){
                $table->string('CodigoReferencia', 2)->nullable();      
            }
        });

        $this->seed();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('TiposCondicionAlta', function (Blueprint $table) {
            if( Schema::connection('sigh')->hasColumn('TiposCondicionAlta', 'CodigoContrareferencia') ){
                $table->dropColumn('CodigoContrareferencia');
            }
            if( Schema::connection('sigh')->hasColumn('TiposCondicionAlta', 'CodigoReferencia') ){
                $table->dropColumn('CodigoReferencia');
            }
        });
    }

    public function seed()
    {
        // DB::connection('sigh')->unprepared('SET IDENTITY_INSERT TiposCondicionAlta ON');
        foreach($this->data() as $row)
        {
            $exists = DB::connection('sigh')->table('TiposCondicionAlta')->where('IdCondicionAlta', $row['IdCondicionAlta'])->exists();
            if($exists) {
                DB::connection('sigh')->table('TiposCondicionAlta')->where('IdCondicionAlta', $row['IdCondicionAlta'])->update($row);
            }else {
                DB::connection('sigh')->table('TiposCondicionAlta')->insert($row);
            }

        }
        // DB::connection('sigh')->unprepared('SET IDENTITY_INSERT TiposCondicionAlta OFF');
    }

    public function data()
    {
        return [
            [ 'IdCondicionAlta' => 1,   'Descripcion' => 'Curado',              'CodigoReferencia' => null, 'CodigoContrareferencia' => 'C'  ],   
            [ 'IdCondicionAlta' => 2,   'Descripcion' => 'Mejorado',            'CodigoReferencia' => null, 'CodigoContrareferencia' => 'ME' ],   
            [ 'IdCondicionAlta' => 3,   'Descripcion' => 'Estacionario',        'CodigoReferencia' => null, 'CodigoContrareferencia' => null ],   
            [ 'IdCondicionAlta' => 4,   'Descripcion' => 'Fallecido',           'CodigoReferencia' => null, 'CodigoContrareferencia' => 'F'  ],   
            [ 'IdCondicionAlta' => 5,   'Descripcion' => 'Empeorado',           'CodigoReferencia' => 'G',  'CodigoContrareferencia' => null ],   
            [ 'IdCondicionAlta' => 6,   'Descripcion' => 'Estable',             'CodigoReferencia' => 'E',  'CodigoContrareferencia' => null ],   
            [ 'IdCondicionAlta' => 7,   'Descripcion' => 'Mal estado',          'CodigoReferencia' => 'M',  'CodigoContrareferencia' => null ],   
            [ 'IdCondicionAlta' => 8,   'Descripcion' => 'Deserción',           'CodigoReferencia' => null, 'CodigoContrareferencia' => 'D'  ],   
            [ 'IdCondicionAlta' => 9,   'Descripcion' => 'Apoyo DX',            'CodigoReferencia' => null, 'CodigoContrareferencia' => 'AA' ],   
            [ 'IdCondicionAlta' => 10,  'Descripcion' => 'Retiro voluntario',   'CodigoReferencia' => null, 'CodigoContrareferencia' => 'RV' ],  
        ];
    }
}
