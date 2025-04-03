<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxSetEquipoRopaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_SetEquipoRopa', function (Blueprint $table) {
            $table->id('IdSetEquipoRopa');
          //  $table->string('Codigo')->nullable();
            $table->string('Nombre');
            $table->foreignId('IdProcedencia');
            $table->Integer('Estado')->nullable()->default(1);
            $table->string('Conteniddo')->nullable();
            $table->Integer('TotalPiezas')->nullable();


          //  $table->dateTime('FechaCreacion')->nullable();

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
        Schema::dropIfExists('cqx_SetEquipoRopa');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT cqx_SetEquipoRopa ON');
        DB::table('cqx_SetEquipoRopa')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT cqx_SetEquipoRopa OFF');
    }

    public function data()
    {
        return [
            [ 'IdSetEquipoRopa' => 1,  'Nombre' => 'PAKETE N°1','IdProcedencia' => 1,'TotalPiezas' => 8 ],
            [ 'IdSetEquipoRopa' => 2,  'Nombre' => 'PAKETE N°1','IdProcedencia' => 2,'TotalPiezas' => 8 ],
            [ 'IdSetEquipoRopa' => 3,  'Nombre' => 'PAKETE N°2','IdProcedencia' => 1,'TotalPiezas' => 7 ],
            [ 'IdSetEquipoRopa' => 4,  'Nombre' => 'PAKETE N°2','IdProcedencia' => 2,'TotalPiezas' => 7 ],

            [ 'IdSetEquipoRopa' => 5,  'Nombre' => 'PAKETE N°1','IdProcedencia' => 3,'TotalPiezas' => 14  ],
            [ 'IdSetEquipoRopa' => 6,  'Nombre' => 'PAKETE N°1','IdProcedencia' => 4,'TotalPiezas' => 13  ],
            [ 'IdSetEquipoRopa' => 7,  'Nombre' => 'PAKETE N°2','IdProcedencia' => 3 ,'TotalPiezas' => 8 ],
            [ 'IdSetEquipoRopa' => 8,  'Nombre' => 'PAKETE N°2','IdProcedencia' => 4 ,'TotalPiezas' => 8 ],
            [ 'IdSetEquipoRopa' => 9,  'Nombre' => 'PAKETE N°1','IdProcedencia' => 5,'TotalPiezas' => 10  ],



            
        ];
    }
}
