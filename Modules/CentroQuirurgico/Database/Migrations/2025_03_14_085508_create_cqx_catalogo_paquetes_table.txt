<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxCatalogoPaquetesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_CatalogoPaquetes', function (Blueprint $table) {
            $table->id('IdCatalogoPaquetes');
            $table->string('Codigo')->nullable();
            $table->string('Descripcion');
            $table->foreignId('IdProcedencia');
            $table->Integer('Estado')->nullable()->default(1);
            $table->dateTime('FechaCreacion')->nullable();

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
        Schema::dropIfExists('cqx_CatalogoPaquetes');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT cqx_CatalogoPaquetes ON');
        DB::table('cqx_CatalogoPaquetes')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT cqx_CatalogoPaquetes OFF');
    }

    public function data()
    {
        return [
            [ 'IdCatalogoPaquetes' => 1, 'Codigo' => 'CG001', 'Descripcion' => 'PAKETE N°1','IdProcedencia' => 1 ],
            [ 'IdCatalogoPaquetes' => 2, 'Codigo' => 'CL002', 'Descripcion' => 'PAKETE N°2','IdTipoInstrumento' => 2 ],
            [ 'IdCatalogoPaquetes' => 3, 'Codigo' => 'NL003', 'Descripcion' => 'PAKETE N°3','IdTipoInstrumento' => 3 ],
            [ 'IdCatalogoPaquetes' => 4, 'Codigo' => 'NC004', 'Descripcion' => 'PAKETE N°4','IdTipoInstrumento' => 4 ],
            [ 'IdCatalogoPaquetes' => 5, 'Codigo' => 'O005', 'Descripcion' => 'PAKETE N°5','IdTipoInstrumento' => 5 ],
            
        ];
    }
}
