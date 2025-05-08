<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertCqxSetDetalleEquipoRopaVFromExcel extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_SetDetalleEquipoRopa', function (Blueprint $table) {
            $table->id('IdSetDetalleEquipoRopa');
            $table->foreignId('IdSetEquipoRopa');
            $table->foreignId('IdProcedencia');
            $table->foreignId('IdInstrumento');
            $table->Integer('Cantidad')->nullable();
            $table->Integer('Enviado')->nullable()->default(1);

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
        Schema::dropIfExists('cqx_SetDetalleEquipoRopa');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT cqx_SetDetalleEquipoRopa ON');
        DB::table('cqx_SetDetalleEquipoRopa')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT cqx_SetDetalleEquipoRopa OFF');
    }

    public function data()
    {
        return [
            [  'IdSetDetalleEquipoRopa' => 1, 'IdSetEquipoRopa' => 1, 'IdProcedencia' => 1, 'IdInstrumento' => 80,'Cantidad' => 3 ],
            [  'IdSetDetalleEquipoRopa' => 2,'IdSetEquipoRopa' => 1, 'IdProcedencia' => 1, 'IdInstrumento' => 81,'Cantidad' => 3 ],
            [  'IdSetDetalleEquipoRopa' => 3,'IdSetEquipoRopa' => 1, 'IdProcedencia' => 1, 'IdInstrumento' => 7,'Cantidad' => 1 ],
            [  'IdSetDetalleEquipoRopa' => 4,'IdSetEquipoRopa' => 1, 'IdProcedencia' => 1, 'IdInstrumento' => 8,'Cantidad' => 1 ],
            [  'IdSetDetalleEquipoRopa' => 5,'IdSetEquipoRopa' => 1, 'IdProcedencia' => 1, 'IdInstrumento' => 10,'Cantidad' => 1 ], 

            [  'IdSetDetalleEquipoRopa' => 6,'IdSetEquipoRopa' => 2, 'IdProcedencia' => 2, 'IdInstrumento' => 80,'Cantidad' => 3 ], 
            [  'IdSetDetalleEquipoRopa' => 7,'IdSetEquipoRopa' => 2, 'IdProcedencia' => 2, 'IdInstrumento' => 81,'Cantidad' => 3 ], 
            [  'IdSetDetalleEquipoRopa' => 8,'IdSetEquipoRopa' => 2, 'IdProcedencia' => 2, 'IdInstrumento' => 7,'Cantidad' => 1 ], 
            [  'IdSetDetalleEquipoRopa' => 9,'IdSetEquipoRopa' => 2, 'IdProcedencia' => 2, 'IdInstrumento' => 8,'Cantidad' => 1 ], 

            [  'IdSetDetalleEquipoRopa' => 10,'IdSetEquipoRopa' => 3, 'IdProcedencia' => 1, 'IdInstrumento' => 11,'Cantidad' => 4 ], 
            [  'IdSetDetalleEquipoRopa' => 11,'IdSetEquipoRopa' => 3, 'IdProcedencia' => 1, 'IdInstrumento' => 82,'Cantidad' => 2 ], 
            [  'IdSetDetalleEquipoRopa' => 12,'IdSetEquipoRopa' => 3, 'IdProcedencia' => 1, 'IdInstrumento' => 13,'Cantidad' => 1 ], 

            [  'IdSetDetalleEquipoRopa' => 13,'IdSetEquipoRopa' => 4, 'IdProcedencia' => 2, 'IdInstrumento' => 11,'Cantidad' => 4 ], 
            [  'IdSetDetalleEquipoRopa' => 14,'IdSetEquipoRopa' => 4, 'IdProcedencia' => 2, 'IdInstrumento' => 82,'Cantidad' => 2 ], 
            [  'IdSetDetalleEquipoRopa' => 15,'IdSetEquipoRopa' => 4, 'IdProcedencia' => 2, 'IdInstrumento' => 13,'Cantidad' => 1 ],
            
            [  'IdSetDetalleEquipoRopa' => 16,'IdSetEquipoRopa' => 5, 'IdProcedencia' => 3, 'IdInstrumento' => 80,'Cantidad' => 5 ], 
            [  'IdSetDetalleEquipoRopa' => 17,'IdSetEquipoRopa' => 5, 'IdProcedencia' => 3, 'IdInstrumento' => 81,'Cantidad' => 5 ], 
            [  'IdSetDetalleEquipoRopa' => 18,'IdSetEquipoRopa' => 5, 'IdProcedencia' => 3, 'IdInstrumento' => 7,'Cantidad' => 1 ], 
            [  'IdSetDetalleEquipoRopa' => 19,'IdSetEquipoRopa' => 5, 'IdProcedencia' => 3, 'IdInstrumento' => 8,'Cantidad' => 1 ], 
            [  'IdSetDetalleEquipoRopa' => 20,'IdSetEquipoRopa' => 5, 'IdProcedencia' => 3, 'IdInstrumento' => 10,'Cantidad' => 2 ], 

            [  'IdSetDetalleEquipoRopa' => 21,'IdSetEquipoRopa' => 6, 'IdProcedencia' => 4, 'IdInstrumento' => 80,'Cantidad' => 4 ], 
            [  'IdSetDetalleEquipoRopa' => 22,'IdSetEquipoRopa' => 6, 'IdProcedencia' => 4, 'IdInstrumento' => 81,'Cantidad' => 4 ], 
            [  'IdSetDetalleEquipoRopa' => 23,'IdSetEquipoRopa' => 6, 'IdProcedencia' => 4, 'IdInstrumento' => 7,'Cantidad' => 2 ], 
            [  'IdSetDetalleEquipoRopa' => 24,'IdSetEquipoRopa' => 6, 'IdProcedencia' => 4, 'IdInstrumento' => 8,'Cantidad' => 2 ], 
            [  'IdSetDetalleEquipoRopa' => 25,'IdSetEquipoRopa' => 6, 'IdProcedencia' => 4, 'IdInstrumento' => 10,'Cantidad' => 1 ], 

            
            [  'IdSetDetalleEquipoRopa' => 26,'IdSetEquipoRopa' => 7, 'IdProcedencia' => 3, 'IdInstrumento' => 11,'Cantidad' => 4 ], 
            [  'IdSetDetalleEquipoRopa' => 27,'IdSetEquipoRopa' => 7, 'IdProcedencia' => 3, 'IdInstrumento' => 82,'Cantidad' => 3 ], 
            [  'IdSetDetalleEquipoRopa' => 28,'IdSetEquipoRopa' => 7, 'IdProcedencia' => 3, 'IdInstrumento' => 13,'Cantidad' => 1 ], 

            [  'IdSetDetalleEquipoRopa' => 29,'IdSetEquipoRopa' => 8, 'IdProcedencia' => 4, 'IdInstrumento' => 11,'Cantidad' => 4 ], 
            [  'IdSetDetalleEquipoRopa' => 30,'IdSetEquipoRopa' => 8, 'IdProcedencia' => 4, 'IdInstrumento' => 82,'Cantidad' => 3 ], 
            [  'IdSetDetalleEquipoRopa' => 31,'IdSetEquipoRopa' => 8, 'IdProcedencia' => 4, 'IdInstrumento' => 13,'Cantidad' => 1 ], 

            [  'IdSetDetalleEquipoRopa' => 32,'IdSetEquipoRopa' => 9, 'IdProcedencia' => 5, 'IdInstrumento' => 80,'Cantidad' => 2 ], 
            [  'IdSetDetalleEquipoRopa' => 33,'IdSetEquipoRopa' => 9, 'IdProcedencia' => 5, 'IdInstrumento' => 81,'Cantidad' => 2 ], 
            [  'IdSetDetalleEquipoRopa' => 34,'IdSetEquipoRopa' => 9, 'IdProcedencia' => 5, 'IdInstrumento' => 7,'Cantidad' => 1 ],
            [  'IdSetDetalleEquipoRopa' => 35,'IdSetEquipoRopa' => 9, 'IdProcedencia' => 5, 'IdInstrumento' => 8,'Cantidad' => 1 ],
            [  'IdSetDetalleEquipoRopa' => 36,'IdSetEquipoRopa' => 9, 'IdProcedencia' => 5, 'IdInstrumento' => 10,'Cantidad' => 1 ],
            [  'IdSetDetalleEquipoRopa' => 37,'IdSetEquipoRopa' => 9, 'IdProcedencia' => 5, 'IdInstrumento' => 82,'Cantidad' => 1 ],
            [  'IdSetDetalleEquipoRopa' => 38,'IdSetEquipoRopa' => 9, 'IdProcedencia' => 5, 'IdInstrumento' => 11,'Cantidad' => 2 ],



        ];
    }
}
