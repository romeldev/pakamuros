<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxCatalogoDetallePaquetesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_CatalogoDetallePaquetes', function (Blueprint $table) {
            $table->id('IdCatalogoDetallePaquetes');
            $table->foreignId('IdCatalogoPaquetes');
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
        Schema::dropIfExists('cqx_CatalogoDetallePaquetes');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT cqx_CatalogoDetallePaquetes ON');
        DB::table('cqx_CatalogoDetallePaquetes')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT cqx_CatalogoDetallePaquetes OFF');
    }

    public function data()
    {
        return [
            [  'IdCatalogoDetallePaquetes' => 1, 'IdCatalogoPaquetes' => 1, 'IdProcedencia' => 1, 'IdInstrumento' => 2,'Cantidad' => 3 ],
            [  'IdCatalogoDetallePaquetes' => 2,'IdCatalogoPaquetes' => 1, 'IdProcedencia' => 1, 'IdInstrumento' => 1,'Cantidad' => 2 ],
            [  'IdCatalogoDetallePaquetes' => 3,'IdCatalogoPaquetes' => 1, 'IdProcedencia' => 1, 'IdInstrumento' => 7,'Cantidad' => 1 ],
            [  'IdCatalogoDetallePaquetes' => 4,'IdCatalogoPaquetes' => 1, 'IdProcedencia' => 1, 'IdInstrumento' => 8,'Cantidad' => 1 ],
            [  'IdCatalogoDetallePaquetes' => 5,'IdCatalogoPaquetes' => 1, 'IdProcedencia' => 1, 'IdInstrumento' => 10,'Cantidad' => 1 ],
            [  'IdCatalogoDetallePaquetes' => 6,'IdCatalogoPaquetes' => 1, 'IdProcedencia' => 1, 'IdInstrumento' => 11,'Cantidad' => 4 ],
            [  'IdCatalogoDetallePaquetes' => 7,'IdCatalogoPaquetes' => 1, 'IdProcedencia' => 1, 'IdInstrumento' => 9,'Cantidad' => 2 ],
            [  'IdCatalogoDetallePaquetes' => 8,'IdCatalogoPaquetes' => 1, 'IdProcedencia' => 1, 'IdInstrumento' => 13,'Cantidad' => 1 ],
           
            
        ];
    }
}
