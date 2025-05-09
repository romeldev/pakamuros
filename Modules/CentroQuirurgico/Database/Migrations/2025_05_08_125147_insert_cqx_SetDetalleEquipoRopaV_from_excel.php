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
        if (!Schema::hasTable('cqx_SetDetalleEquipoRopa')) {
            Schema::create('cqx_SetDetalleEquipoRopa', function (Blueprint $table) {
                $table->id('IdSetDetalleEquipoRopa');
                $table->foreignId('IdSetEquipoRopa');
                $table->foreignId('IdProcedencia');
                $table->foreignId('IdInstrumento');
                $table->integer('Cantidad')->nullable();
                $table->integer('Enviado')->nullable()->default(1);
            });
        }

        $this->seed(); // Ejecutar siempre, exista o no la tabla
    }

    public function down()
    {
        Schema::dropIfExists('cqx_SetDetalleEquipoRopa');
    }

    public function seed()
    {
        if (Schema::hasTable('cqx_SetDetalleEquipoRopa')) {
            // Borra los datos actuales
            DB::table('cqx_SetDetalleEquipoRopa')->truncate();

            // Inserta la nueva data
            DB::unprepared('SET IDENTITY_INSERT cqx_SetDetalleEquipoRopa ON');
            DB::table('cqx_SetDetalleEquipoRopa')->insert($this->data());
            DB::unprepared('SET IDENTITY_INSERT cqx_SetDetalleEquipoRopa OFF');
        }
    }

    public function data()
    {
        return [
            [  'IdSetDetalleEquipoRopa' => 1, 'IdSetEquipoRopa' => 1, 'IdProcedencia' => 1, 'IdInstrumento' => 928,'Cantidad' => 3 ],
            [  'IdSetDetalleEquipoRopa' => 2,'IdSetEquipoRopa' => 1, 'IdProcedencia' => 1, 'IdInstrumento' => 929,'Cantidad' => 3 ],
            [  'IdSetDetalleEquipoRopa' => 3,'IdSetEquipoRopa' => 1, 'IdProcedencia' => 1, 'IdInstrumento' => 930,'Cantidad' => 1 ],
            [  'IdSetDetalleEquipoRopa' => 4,'IdSetEquipoRopa' => 1, 'IdProcedencia' => 1, 'IdInstrumento' => 931,'Cantidad' => 1 ],
            [  'IdSetDetalleEquipoRopa' => 5,'IdSetEquipoRopa' => 1, 'IdProcedencia' => 1, 'IdInstrumento' => 932,'Cantidad' => 1 ], 

            [  'IdSetDetalleEquipoRopa' => 6,'IdSetEquipoRopa' => 2, 'IdProcedencia' => 2, 'IdInstrumento' => 928,'Cantidad' => 3 ], 
            [  'IdSetDetalleEquipoRopa' => 7,'IdSetEquipoRopa' => 2, 'IdProcedencia' => 2, 'IdInstrumento' => 929,'Cantidad' => 3 ], 
            [  'IdSetDetalleEquipoRopa' => 8,'IdSetEquipoRopa' => 2, 'IdProcedencia' => 2, 'IdInstrumento' => 930,'Cantidad' => 1 ], 
            [  'IdSetDetalleEquipoRopa' => 9,'IdSetEquipoRopa' => 2, 'IdProcedencia' => 2, 'IdInstrumento' => 931,'Cantidad' => 1 ], 

            [  'IdSetDetalleEquipoRopa' => 10,'IdSetEquipoRopa' => 3, 'IdProcedencia' => 1, 'IdInstrumento' => 934,'Cantidad' => 4 ], 
            [  'IdSetDetalleEquipoRopa' => 11,'IdSetEquipoRopa' => 3, 'IdProcedencia' => 1, 'IdInstrumento' => 935,'Cantidad' => 2 ], 
            [  'IdSetDetalleEquipoRopa' => 12,'IdSetEquipoRopa' => 3, 'IdProcedencia' => 1, 'IdInstrumento' => 936,'Cantidad' => 1 ], 

            [  'IdSetDetalleEquipoRopa' => 13,'IdSetEquipoRopa' => 4, 'IdProcedencia' => 2, 'IdInstrumento' => 934,'Cantidad' => 4 ], 
            [  'IdSetDetalleEquipoRopa' => 14,'IdSetEquipoRopa' => 4, 'IdProcedencia' => 2, 'IdInstrumento' => 935,'Cantidad' => 2 ], 
            [  'IdSetDetalleEquipoRopa' => 15,'IdSetEquipoRopa' => 4, 'IdProcedencia' => 2, 'IdInstrumento' => 936,'Cantidad' => 1 ],
            
            [  'IdSetDetalleEquipoRopa' => 16,'IdSetEquipoRopa' => 5, 'IdProcedencia' => 3, 'IdInstrumento' => 928,'Cantidad' => 5 ], 
            [  'IdSetDetalleEquipoRopa' => 17,'IdSetEquipoRopa' => 5, 'IdProcedencia' => 3, 'IdInstrumento' => 929,'Cantidad' => 5 ], 
            [  'IdSetDetalleEquipoRopa' => 18,'IdSetEquipoRopa' => 5, 'IdProcedencia' => 3, 'IdInstrumento' => 930,'Cantidad' => 1 ], 
            [  'IdSetDetalleEquipoRopa' => 19,'IdSetEquipoRopa' => 5, 'IdProcedencia' => 3, 'IdInstrumento' => 931,'Cantidad' => 1 ], 
            [  'IdSetDetalleEquipoRopa' => 20,'IdSetEquipoRopa' => 5, 'IdProcedencia' => 3, 'IdInstrumento' => 932,'Cantidad' => 2 ], 

            [  'IdSetDetalleEquipoRopa' => 21,'IdSetEquipoRopa' => 6, 'IdProcedencia' => 4, 'IdInstrumento' => 928,'Cantidad' => 4 ], 
            [  'IdSetDetalleEquipoRopa' => 22,'IdSetEquipoRopa' => 6, 'IdProcedencia' => 4, 'IdInstrumento' => 929,'Cantidad' => 4 ], 
            [  'IdSetDetalleEquipoRopa' => 23,'IdSetEquipoRopa' => 6, 'IdProcedencia' => 4, 'IdInstrumento' => 930,'Cantidad' => 2 ], 
            [  'IdSetDetalleEquipoRopa' => 24,'IdSetEquipoRopa' => 6, 'IdProcedencia' => 4, 'IdInstrumento' => 931,'Cantidad' => 2 ], 
            [  'IdSetDetalleEquipoRopa' => 25,'IdSetEquipoRopa' => 6, 'IdProcedencia' => 4, 'IdInstrumento' => 932,'Cantidad' => 1 ], 

            
            [  'IdSetDetalleEquipoRopa' => 26,'IdSetEquipoRopa' => 7, 'IdProcedencia' => 3, 'IdInstrumento' => 934,'Cantidad' => 4 ], 
            [  'IdSetDetalleEquipoRopa' => 27,'IdSetEquipoRopa' => 7, 'IdProcedencia' => 3, 'IdInstrumento' => 935,'Cantidad' => 3 ], 
            [  'IdSetDetalleEquipoRopa' => 28,'IdSetEquipoRopa' => 7, 'IdProcedencia' => 3, 'IdInstrumento' => 936,'Cantidad' => 1 ], 

            [  'IdSetDetalleEquipoRopa' => 29,'IdSetEquipoRopa' => 8, 'IdProcedencia' => 4, 'IdInstrumento' => 934,'Cantidad' => 4 ], 
            [  'IdSetDetalleEquipoRopa' => 30,'IdSetEquipoRopa' => 8, 'IdProcedencia' => 4, 'IdInstrumento' => 935,'Cantidad' => 3 ], 
            [  'IdSetDetalleEquipoRopa' => 31,'IdSetEquipoRopa' => 8, 'IdProcedencia' => 4, 'IdInstrumento' => 936,'Cantidad' => 1 ], 

            [  'IdSetDetalleEquipoRopa' => 32,'IdSetEquipoRopa' => 9, 'IdProcedencia' => 5, 'IdInstrumento' => 928,'Cantidad' => 2 ], 
            [  'IdSetDetalleEquipoRopa' => 33,'IdSetEquipoRopa' => 9, 'IdProcedencia' => 5, 'IdInstrumento' => 929,'Cantidad' => 2 ], 
            [  'IdSetDetalleEquipoRopa' => 34,'IdSetEquipoRopa' => 9, 'IdProcedencia' => 5, 'IdInstrumento' => 930,'Cantidad' => 1 ],
            [  'IdSetDetalleEquipoRopa' => 35,'IdSetEquipoRopa' => 9, 'IdProcedencia' => 5, 'IdInstrumento' => 8931,'Cantidad' => 1 ],
            [  'IdSetDetalleEquipoRopa' => 36,'IdSetEquipoRopa' => 9, 'IdProcedencia' => 5, 'IdInstrumento' => 932,'Cantidad' => 1 ],
            [  'IdSetDetalleEquipoRopa' => 37,'IdSetEquipoRopa' => 9, 'IdProcedencia' => 5, 'IdInstrumento' => 935,'Cantidad' => 1 ],
            [  'IdSetDetalleEquipoRopa' => 38,'IdSetEquipoRopa' => 9, 'IdProcedencia' => 5, 'IdInstrumento' => 937,'Cantidad' => 2 ],



        ];
    }
}
