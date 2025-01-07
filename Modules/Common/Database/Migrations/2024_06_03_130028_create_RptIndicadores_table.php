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
        \Modules\Common\Models\RptIndicador::insert([
            'IdTipoIndicador' => 1,
            'Descripcion' => 'Productividad hora Médico',
            'html' => '<iframe title="CON_ATENCI_ATENDI" width="600" height="373.5" src="https://app.powerbi.com/view?r=eyJrIjoiMDc1NTc2MmYtODBjNy00MjQxLTlmYzktOGVjNGUzMjI3Y2UwIiwidCI6ImQ1NjU3MDA4LTBlYzItNDA3MS04YjZmLTNjYjg0MDUzYjAwMiJ9" frameborder="0" allowFullScreen="true"></iframe>']);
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
