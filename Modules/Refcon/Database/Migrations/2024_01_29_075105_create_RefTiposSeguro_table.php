<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefTiposSeguroTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefTiposSeguro', function (Blueprint $table) {
            $table->id('IdTipoSeguro');
            $table->string('Descripcion');
            $table->foreignId('IdFinanciador')->constrained('RefFinanciadores', 'IdFinanciador');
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
        Schema::dropIfExists('RefReferenciasDiagnosticos');
        Schema::dropIfExists('RefReferenciasResponsables');
        Schema::dropIfExists('RefReferenciasTratamientos');
        Schema::dropIfExists('RefReferenciasProcedimientos');
        Schema::dropIfExists('RefReferenciasTransportes');
        Schema::dropIfExists('RefReferenciasPacientes');
        Schema::dropIfExists('RefReferenciasCitas');
        Schema::dropIfExists('RefReferencias');

        Schema::dropIfExists('RefTiposSeguro');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT RefTiposSeguro ON');
        DB::table('RefTiposSeguro')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT RefTiposSeguro OFF');
    }

    public function data()
    {
        return [
            [ 'IdTipoSeguro' => 1, 'Descripcion' => 'SIS GRATUITO', 'IdFinanciador' => 2 ],
            [ 'IdTipoSeguro' => 2, 'Descripcion' => 'SIS INDEPENDIENTE', 'IdFinanciador' => 2 ],
            [ 'IdTipoSeguro' => 3, 'Descripcion' => 'SIS MICROEMPRESAS', 'IdFinanciador' => 2 ],
            [ 'IdTipoSeguro' => 4, 'Descripcion' => 'SIS EMPRENDEDOR', 'IdFinanciador' => 2 ],
            [ 'IdTipoSeguro' => 5, 'Descripcion' => 'SIS PARA TODOS', 'IdFinanciador' => 2 ],
        ];
    }
}
