<?php

use App\Models\Laboratorio\AreaLaboratorio;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAreasLaboratorioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('AreasLaboratorio', function (Blueprint $table) {
            $table->bigIncrements('IdAreaLaboratorio');
            $table->string('Nombre');
            $table->boolean('Estado')->default(true);
            $table->string('Detalle')->nullable();
        });
        $areas = [
            [
                'Nombre'         => 'HEMATOLOGIA',
            ],
            [
                'Nombre'         => 'BIOQUIMICA',
            ],
            [
                'Nombre'         => 'INMUNOLOGIA',
            ],
            [
                'Nombre'         => 'MICROBIOLOGIA',
            ],
        ];
        foreach ($areas as $key => $area) {
            AreaLaboratorio::create($area);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('AreasLaboratorio');
    }
}
