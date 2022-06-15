<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\BancoSangre\Models\Preguntavf;

class CreatePreguntaVFsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_preguntas_vf', function (Blueprint $table) {
            $table->id();
            $table->integer('orden_pregunta')->default(0);
            $table->integer('tipo_sexo_id')->nullable();
            $table->String('title')->nullable();
            $table->String('type')->default('boolean');
            $table->String('pregunta', 250)->unique();
            $table->boolean('tiene_repregunta')->default(false);
            $table->integer('n_campos_res_repregunta')->nullable();
            $table->string('repregunta', 200)->nullable();
            $table->foreignId('catalogo_id')->constrained('bs_catalogos');
            $table->timestamps();
        });

        foreach ($this->data() as $key_c => $catalogo) {
            foreach ($catalogo as $key_q => $questions) {
                $mQues = new Preguntavf($questions);
                $mQues->catalogo_id = $key_c;
                $mQues->save();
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
        Schema::dropIfExists('bs_preguntas_vf');
    }

    public function data()
    {
        return [
            1 => [
                [
                    'pregunta' => '¿Ha leído y entendido el material informativo que le entregamos?',
                ],
                [
                    'pregunta' => '¿Tiene más de 18 años?',
                ],
                [
                    'pregunta' => '¿Pesa más de 50 kilos?',
                ],
                [
                    'pregunta' => '¿Ha donado sangre?',
                    'tiene_repregunta' => true,
                    'n_campos_res_repregunta' => 0,
                    'repregunta' => '¿Dónde y Cuando?',
                ],
                [
                    'pregunta' => '¿Está tomando o tomó algún medicamente en los ultimos días?',
                    'tiene_repregunta' => true,
                    'n_campos_res_repregunta' => 0,
                    'repregunta' => '¿Porque?',
                ],
                [
                    'pregunta' => '¿Se encuentra ahora bien de salud?',
                ],
                [
                    'title' => 'EN LAS PRÓXIMAS 24 HORAS',
                    'pregunta' => '¿Va a realizar actividad laboral deportivas u otras actividades riesgosas?',
                ],
                [
                    'title' => 'EN LAS ÚLTIMAS DOS(2) SEMANAS',
                    'pregunta' => '¿Ha tenido fiebre o dolor de cabeza o evidencia de enfermedad?',
                ],
                [
                    'title' => 'EN EL ÚLTIMO MES',
                    'pregunta' => '¿Recibió alguna vacuna?',
                    'tiene_repregunta' => true,
                    'n_campos_res_repregunta' => 0,
                    'repregunta' => '¿Cuál?',
                ],
                [
                    'pregunta' => '¿Tuvo contacto con algún paciente portador de alguna enfermedad contagiosa?',
                ],
                [
                    'title' => 'EN LOS ÚLTIMOS DOCE (12) MESES',
                    'pregunta' => '¿Se colocó Ud. "tatuajes","piercing" tatuajes, en algún lugar del cuerpo u contacto accidental con sangre?'
                ],
                [
                    'pregunta' => '¿Tuvo Ud. intervenciones quirúrgicas?',
                ],
                [
                    'title' => 'EN ALGUNAS OCASIÓN DURANTE SU VIDA',
                    'pregunta' => '¿Padece de alguna enfermedad o molestia que require control?',
                    'tiene_repregunta' => true,
                    'n_campos_res_repregunta' => 0,
                    'repregunta' => '¿Mencione la enfermedad o molestia?',
                ],
                [
                    'title' => 'SI ES UD. MUJER',
                    'pregunta' => '¿¿Fecha de última regla?',
                    'type' => 'date',
                    'tipo_sexo_id' => 2,
                ],
                [
                    'pregunta' => '¿Está gestando actualmente?',
                    'tipo_sexo_id' => 2,
                ],
                [
                    'pregunta' => '¿Está Ud. actualmente dando de lactar?',
                    'tipo_sexo_id' => 2,
                ],
                [
                    'pregunta' => '¿Fecha de último parto?',
                    'type' => 'date',
                    'tipo_sexo_id' => 2,
                ],
                [
                    'pregunta' => '¿N° de gestaciones?',
                    'type' => 'number',
                    'tipo_sexo_id' => 2,
                ],
                [
                    'pregunta' => '¿N° de abortos?',
                    'type' => 'number',
                    'tipo_sexo_id' => 2,
                ],
            ],
            2 => [
                [
                    'pregunta' => '¿Cree que podría ser o tiene dudas respectoa que podría ser portador de VIH, Hepatitis B y C?',
                ],
                [
                    'pregunta' => '¿Alguna vez en su vida uso drogas ilícitas endovenosas u otras?',
                    'tiene_repregunta' => true,
                    'n_campos_res_repregunta' => 0,
                    'repregunta' => '¿Cuales?',
                ],
                [
                    'pregunta' => '¿Tiene o ah tenido conducta sexual de riesgo en el ultimo año?',
                    'tiene_repregunta' => true,
                    'n_campos_res_repregunta' => 0,
                    'repregunta' => '¿Cuales?',
                ],
                [
                    'pregunta' => '¿Se ha hecho alguna prueba de descarte de VIH?',
                ],
                [
                    'pregunta' => '¿Ha mantenido relaciones Ímtimas con personas diagnosticas de hepatitis B, C, VIH?',
                ],
                [
                    'pregunta' => '¿Ha padecido de alguna enfermedad de transmisión sexual?',
                    'tiene_repregunta' => true,
                    'n_campos_res_repregunta' => 0,
                    'repregunta' => '¿Cual?',
                ],
            ]
        ];
    }
}
