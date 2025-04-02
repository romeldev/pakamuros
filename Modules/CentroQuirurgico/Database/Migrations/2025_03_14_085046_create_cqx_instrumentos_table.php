<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxInstrumentosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_instrumentos', function (Blueprint $table) {
            $table->id('IdInstrumento');
            $table->string('Codigo')->nullable();
            $table->string('Nombre');
            $table->foreignId('IdTipoInstrumento');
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
        Schema::dropIfExists('cqx_instrumentos');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT cqx_instrumentos ON');
        DB::table('cqx_instrumentos')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT cqx_instrumentos OFF');
    }

    public function data()
    {
        return [
            [ 'IdInstrumento' => 1, 'Nombre' => 'MANDILES', 'Codigo' => '0001','IdTipoInstrumento' => 2 ],
            [ 'IdInstrumento' => 2, 'Nombre' => 'SECADORES X 3', 'Codigo' => '0002','IdTipoInstrumento' => 2 ],
            [ 'IdInstrumento' => 3, 'Nombre' => 'OPTICA CON FUNDA', 'Codigo' => '0003','IdTipoInstrumento' => 2 ],
            [ 'IdInstrumento' => 4, 'Nombre' => 'FUNDAS PARA CABLE X2PZAS','Codigo' => '0004', 'IdTipoInstrumento' => 2 ],
            [ 'IdInstrumento' => 5, 'Nombre' => 'FUNDA PARA OPTICA', 'Codigo' => '0005','IdTipoInstrumento' => 3 ],
            [ 'IdInstrumento' => 6, 'Nombre' => 'FUNDA DE ÓPTICA - HISTEROSCOPIA', 'Codigo' => '0006','IdTipoInstrumento' => 2 ],
            [ 'IdInstrumento' => 7, 'Nombre' => 'FUNDA DE MESA MAYO', 'Codigo' => '0007','IdTipoInstrumento' => 2 ],
            [ 'IdInstrumento' => 8, 'Nombre' => 'ACOLCHADO', 'Codigo' => '0008','IdTipoInstrumento' => 2 ],
            [ 'IdInstrumento' => 9, 'Nombre' => 'SABANAS','Codigo' => '0009', 'IdTipoInstrumento' => 2 ],
            [ 'IdInstrumento' => 10, 'Nombre' => 'SABANA DE MEDIA LUNA', 'Codigo' => '0010','IdTipoInstrumento' => 2 ],
            [ 'IdInstrumento' => 11, 'Nombre' => 'CAMPOS 90X90', 'Codigo' => '0011','IdTipoInstrumento' => 2 ],
            [ 'IdInstrumento' => 12, 'Nombre' => 'CAMPOS 90X90','Codigo' => '0012', 'IdTipoInstrumento' => 2 ],
            [ 'IdInstrumento' => 13, 'Nombre' => 'PONCHO SIN BOLSILLO','Codigo' => '0013', 'IdTipoInstrumento' => 2 ],
            [ 'IdInstrumento' => 14, 'Nombre' => 'PONCHOS','Codigo' => '0014', 'IdTipoInstrumento' => 2 ],

            [ 'IdInstrumento' => 15, 'Nombre' => 'ACCESORIOS PARA EL NEBULIZADOR - TRAMPA','Codigo' => '0015', 'IdTipoInstrumento' => 1 ],
            [ 'IdInstrumento' => 16, 'Nombre' => 'ALGODÓN TAMBOR','Codigo' => '0016', 'IdTipoInstrumento' => 1 ],
            [ 'IdInstrumento' => 17, 'Nombre' => 'ALGODÓN X 100 TORUNDAS','Codigo' => '0017', 'IdTipoInstrumento' => 1 ],
            [ 'IdInstrumento' => 18, 'Nombre' => 'ALGODÓN X 30 TORUNDAS','Codigo' => '0018', 'IdTipoInstrumento' => 1 ],
            [ 'IdInstrumento' => 19, 'Nombre' => 'ALGODÓN X 50 TORUNDAS','Codigo' => '0019', 'IdTipoInstrumento' => 1 ],
            [ 'IdInstrumento' => 20, 'Nombre' => 'ANODEX CO2','Codigo' => '0020', 'IdTipoInstrumento' => 1 ],
            [ 'IdInstrumento' => 21, 'Nombre' => 'APOSITOS','Codigo' => '0021', 'IdTipoInstrumento' => 1 ],
            [ 'IdInstrumento' => 22, 'Nombre' => 'ASPIRADOR FRASIER','Codigo' => '0022', 'IdTipoInstrumento' => 1 ],
            [ 'IdInstrumento' => 23, 'Nombre' => 'BANDEJA PRUEBAS LORDOTICAS X12 PZAS','Codigo' => '0023', 'IdTipoInstrumento' => 1 ],
            [ 'IdInstrumento' => 24, 'Nombre' => 'BANDEJA QX ESTANDAR B X 6 PZAS','Codigo' => '0024', 'IdTipoInstrumento' => 1 ],


            
        ];
    }
}
