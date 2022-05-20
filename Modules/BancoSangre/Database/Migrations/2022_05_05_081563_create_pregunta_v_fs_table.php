<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\BancoSangre\Models\PreguntasVF;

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
            $table->integer('ordenPregunta')->default(0);
            $table->String('title')->nullable();
            $table->String('type')->default('boolean');
            $table->String('pregunta', 250)->unique();
            $table->boolean('tieneRePregunta')->default(false);
            $table->integer('nCamposResRepregunta')->nullable();
            $table->string('rePregunta', 200)->nullable();
            $table->foreignId('catalogo_id')->constrained('bs_catalogos');
            $table->timestamps();
        });

        foreach ($this->data() as $key_c => $catalogo) {
            foreach ($catalogo as $key_q => $questions) {
                $mQues = new PreguntasVF($questions);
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
                    'pregunta' => '¿Ha donado sangre en los últimos dos (2) meses?',
                    'tieneRePregunta' => true,
                    'nCamposResRepregunta' => 0,
                    'rePregunta' => '¿Dónde?',
                ],
                [
                    'pregunta' => '¿Está tomando o tomó algún medicamente en los ultimos días?',
                    'tieneRePregunta' => true,
                    'nCamposResRepregunta' => 0,
                    'rePregunta' => '¿Porque?',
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
                    'tieneRePregunta' => true,
                    'nCamposResRepregunta' => 0,
                    'rePregunta' => '¿Cuál?',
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
                    'tieneRePregunta' => true,
                    'nCamposResRepregunta' => 0,
                    'rePregunta' => '¿Mencione la enfermedad o molestia?',
                ],
                [
                    'title' => 'SI ES UD. MUJER',
                    'pregunta' => '¿Está gestando actualmente?',
                    'tieneRePregunta' => true,
                    'nCamposResRepregunta' => 1,
                    'rePregunta' => '¿Fecha de última regla?',
                ],
                [
                    'pregunta' => '¿Está Ud. actualmente dando de lactar?',
                ],
                [
                    'pregunta' => '¿Fecha de último parto?',
                    'tieneRePregunta' => true,
                    'nCamposResRepregunta' => 1,
                    'rePregunta' => '¿N° de gestaciones?',
                ],
            ],
            2 => [
                [
                    'pregunta' => '¿Cree que podría ser o tiene dudas respectoa que podría ser portador de VIH, Hepatitis B y C?',
                ],
                [
                    'pregunta' => '¿Alguna vez en su vida uso drogas ilícitas endovenosas u otras?',
                ],
                [
                    'pregunta' => '¿Tiene o ah tenido conducta sexual de riesgo en el ultimo año?',
                ],
                [
                    'pregunta' => '¿Se ha hecho alguna prueba de descarte de VIH?',
                ],
                [
                    'pregunta' => '¿Ha mantenido relaciones Ímtimas con personas diagnosticas de hepatitis B, C, VIH?',
                ],
                [
                    'pregunta' => '¿Ha padecido de alguna enfermedad de transmisión sexual?',
                    'tieneRePregunta' => true,
                    'nCamposResRepregunta' => 0,
                    'rePregunta' => '¿Cual?',
                ],
            ]
        ];
    }
}
