<?php

use App\Models\Authorization\Reporte;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRptIndicadoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Reporte::create([
            'Reporte' => 'INDICADORES',
            'id_MenuReporte' => 'ID_Indicadores',
            'MODULO' => 'INDICADORES',
        ]);
        Schema::create('RptIndicadores', function (Blueprint $table) {
            $table->id('IdIndicador');
            $table->foreignId('IdTipoIndicador')->constrained('RptTiposIndicadores', 'IdTipoIndicador');
            $table->string('Descripcion');
            $table->boolean('Activo')->default(1);
            $table->longText('html');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Reporte::where('Reporte', 'INDICADORES')->delete();
        Schema::dropIfExists('RptIndicadores');
    }
}
