<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateCqxComplicacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_complicaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipo_complicacion_id')->constrained('cqx_tipos_complicaciones');
            $table->string('descripcion')->unique();

            $table->timestamps();
        });
        $data = [
            'Respiratorias' => [
                'Atelectasias'
            ],
            'Gastrointestinales' => [
                'Ileo Paralítico',
                'Obstrucción Intestinal',
                'Distensión Gástrica',
                'Absceso Abdominal',
            ],
            'Urinarias' => [
                'Retención Urinaria',
                'Oligoanuria',
            ],
            'Sangrados' => [
                'Hemorragias',
                'Hematomas',
            ],
            'Medio Interno' => [
                'Sobrehidratación',
                'Hiponatremia (SIHAD)',
                'Hipovolemia',
            ],
            'Cardiovasculares' => [
                'Tremboembolismo',
            ],
            'Neurológicas' => [],
            'Otros' => [
                'Infección del Sitio Quirúrgico',
                'Fiebre Postoperatoria',
            ],
        ];
        foreach ($data as $tipo => $complicaciones) {
            $tipo_id = DB::table('cqx_tipos_complicaciones')->insertGetId(['descripcion' => $tipo]);
            foreach ($complicaciones as $complicacion) {
                DB::table('cqx_complicaciones')->insert(['tipo_complicacion_id' => $tipo_id, 'descripcion' => $complicacion]);
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_complicaciones');
    }
}
