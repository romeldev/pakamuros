<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxSetDetalleMaterialesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_SetDetalleMateriales', function (Blueprint $table) {
            $table->id('IdSetDetalleMateriales');
            $table->foreignId('IdSetMateriales');
            $table->foreignId('IdInstrumento');
            $table->Integer('Cantidad')->nullable();
          //  $table->Integer('Total')->nullable();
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
        Schema::dropIfExists('cqx_SetDetalleMateriales');
    }
    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT cqx_SetDetalleMateriales ON');
        DB::table('cqx_SetDetalleMateriales')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT cqx_SetDetalleMateriales OFF');
    }

    public function data()
    {
        return [
            [ 'IdSetDetalleMateriales' => 1, 'IdSetMateriales' => 1, 'IdInstrumento' => 25,'Cantidad' => 2 ],
            [ 'IdSetDetalleMateriales' => 2, 'IdSetMateriales' => 1, 'IdInstrumento' => 26,'Cantidad' => 1 ],
            [ 'IdSetDetalleMateriales' => 3, 'IdSetMateriales' => 1, 'IdInstrumento' => 27,'Cantidad' => 3 ],
            [ 'IdSetDetalleMateriales' => 4, 'IdSetMateriales' => 1, 'IdInstrumento' => 28,'Cantidad' => 1 ],
            [ 'IdSetDetalleMateriales' => 5, 'IdSetMateriales' => 1, 'IdInstrumento' => 29,'Cantidad' => 1 ],
            [ 'IdSetDetalleMateriales' => 6, 'IdSetMateriales' => 1, 'IdInstrumento' => 30,'Cantidad' => 1 ],
            [ 'IdSetDetalleMateriales' => 7, 'IdSetMateriales' => 1, 'IdInstrumento' => 31,'Cantidad' => 1 ],
            [ 'IdSetDetalleMateriales' => 8, 'IdSetMateriales' => 1, 'IdInstrumento' => 32,'Cantidad' => 1 ],
            [ 'IdSetDetalleMateriales' => 9, 'IdSetMateriales' => 1, 'IdInstrumento' => 33,'Cantidad' => 1 ],
            [ 'IdSetDetalleMateriales' => 10, 'IdSetMateriales' => 1, 'IdInstrumento' => 34,'Cantidad' => 1 ],
            [ 'IdSetDetalleMateriales' => 11, 'IdSetMateriales' => 1, 'IdInstrumento' => 35,'Cantidad' => 3 ],
            [ 'IdSetDetalleMateriales' => 12, 'IdSetMateriales' => 1, 'IdInstrumento' => 36,'Cantidad' => 4 ],
            [ 'IdSetDetalleMateriales' => 13, 'IdSetMateriales' => 1, 'IdInstrumento' => 37,'Cantidad' => 1 ],
            [ 'IdSetDetalleMateriales' => 14, 'IdSetMateriales' => 1, 'IdInstrumento' => 38,'Cantidad' => 5 ],
            [ 'IdSetDetalleMateriales' => 15, 'IdSetMateriales' => 1, 'IdInstrumento' => 39,'Cantidad' => 1 ],
            [ 'IdSetDetalleMateriales' => 16, 'IdSetMateriales' => 1, 'IdInstrumento' => 40,'Cantidad' => 2 ],
            [ 'IdSetDetalleMateriales' => 17, 'IdSetMateriales' => 1, 'IdInstrumento' => 41,'Cantidad' => 2 ],
            [ 'IdSetDetalleMateriales' => 18, 'IdSetMateriales' => 1, 'IdInstrumento' => 42,'Cantidad' => 1 ],
            [ 'IdSetDetalleMateriales' => 19, 'IdSetMateriales' => 1, 'IdInstrumento' => 43,'Cantidad' => 1 ],

            [ 'IdSetDetalleMateriales' => 20, 'IdSetMateriales' => 2, 'IdInstrumento' => 25,'Cantidad' => 2 ],
            [ 'IdSetDetalleMateriales' => 21, 'IdSetMateriales' => 2, 'IdInstrumento' => 26,'Cantidad' => 1 ],
            [ 'IdSetDetalleMateriales' => 22, 'IdSetMateriales' => 2, 'IdInstrumento' => 27,'Cantidad' => 3 ],
            [ 'IdSetDetalleMateriales' => 23, 'IdSetMateriales' => 2, 'IdInstrumento' => 28,'Cantidad' => 1 ],
            [ 'IdSetDetalleMateriales' => 24, 'IdSetMateriales' => 2, 'IdInstrumento' => 29,'Cantidad' => 1 ],
            [ 'IdSetDetalleMateriales' => 25, 'IdSetMateriales' => 2, 'IdInstrumento' => 30,'Cantidad' => 2 ],
            [ 'IdSetDetalleMateriales' => 26, 'IdSetMateriales' => 2, 'IdInstrumento' => 32,'Cantidad' => 1 ],
            [ 'IdSetDetalleMateriales' => 27, 'IdSetMateriales' => 2, 'IdInstrumento' => 33,'Cantidad' => 1 ],
            [ 'IdSetDetalleMateriales' => 28, 'IdSetMateriales' => 2, 'IdInstrumento' => 34,'Cantidad' => 1 ],
            [ 'IdSetDetalleMateriales' => 29, 'IdSetMateriales' => 2, 'IdInstrumento' => 35,'Cantidad' => 4 ],
            [ 'IdSetDetalleMateriales' => 30, 'IdSetMateriales' => 2, 'IdInstrumento' => 36,'Cantidad' => 4 ],
            [ 'IdSetDetalleMateriales' => 31, 'IdSetMateriales' => 2, 'IdInstrumento' => 37,'Cantidad' => 2 ],
            [ 'IdSetDetalleMateriales' => 32, 'IdSetMateriales' => 2, 'IdInstrumento' => 49,'Cantidad' => 5 ],
            [ 'IdSetDetalleMateriales' => 33, 'IdSetMateriales' => 2, 'IdInstrumento' => 44,'Cantidad' => 2 ],
            [ 'IdSetDetalleMateriales' => 34, 'IdSetMateriales' => 2, 'IdInstrumento' => 41,'Cantidad' => 2 ],
            [ 'IdSetDetalleMateriales' => 35, 'IdSetMateriales' => 2, 'IdInstrumento' => 42,'Cantidad' => 1 ],
            [ 'IdSetDetalleMateriales' => 36, 'IdSetMateriales' => 2, 'IdInstrumento' => 45,'Cantidad' => 1 ],
            [ 'IdSetDetalleMateriales' => 37, 'IdSetMateriales' => 2, 'IdInstrumento' => 43,'Cantidad' => 1 ],

           

          
            
        ];
    }
}
