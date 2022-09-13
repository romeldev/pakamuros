<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\ConsultaExterna\Models\Odonto\Diente;

class CreateCeOdontDientesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_odont_dientes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('odontograma_id')->constrained('ce_odontogramas');
            $table->string('cuadrante_text');
            $table->integer('cuadrante');
            $table->integer('posicion');
            $table->foreignId('tipo_raiz_id')->constrained('ce_odont_tipos_raiz');
            $table->foreignId('tipo_oclusal_id')->constrained('ce_odont_tipos_oclusales');
            $table->timestamps();
        });

        // Insertar dientes
        Diente::insert($this->data());

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ce_odont_dientes');
    }

    private function data() : array {
        $cuadrantes = [1, 2, 3, 4, 5, 6, 7, 8];
        $cuadrates_text = ['sup_izq', 'sup_der',  'inf_der', 'inf_izq', 'sup_izq_infante', 'sup_der_infante', 'inf_der_infante' , 'inf_izq_infante'];
        $posiciones = [1, 2, 3, 4, 5, 6, 7, 8];
        $tiposRaiz = [
            '36' => 2,
            '37' => 2,
            '38' => 2,
            '46' => 2,
            '47' => 2,
            '48' => 2,
            '74' => 2,
            '75' => 2,
            '84' => 2,
            '85' => 2,
            '14' => 3,
            '24' => 4,
            '16' => 5,
            '17' => 5,
            '18' => 5,
            '26' => 5,
            '27' => 5,
            '28' => 5,
            '54' => 5,
            '55' => 5,
            '64' => 5,
            '65' => 5,
        ];
        $tiposOclusales = [
            '14' => 2,
            '15' => 2,
            '16' => 4,
            '17' => 4,
            '18' => 4,
            '24' => 2,
            '25' => 2,
            '26' => 4,
            '27' => 4,
            '28' => 4,
            '34' => 2,
            '35' => 2,
            '36' => 7,
            '37' => 4,
            '38' => 4,
            '44' => 2,
            '45' => 2,
            '46' => 6,
            '47' => 4,
            '48' => 4,
            '54' => 3,
            '55' => 4,
            '64' => 3,
            '65' => 4,
            '74' => 4,
            '75' => 5,
            '84' => 4,
            '85' => 5,
        ];
        $output = [];
        foreach ($cuadrantes as $c) {
            foreach ($posiciones as $p) {
                if ($c > 4 && $p > 5) {
                    break;
                }
                array_push($output, [
                    'odontograma_id' => 1,
                    'cuadrante' => $c,
                    'cuadrante_text' => $cuadrates_text[$c - 1],
                    'posicion' => $p,
                    'tipo_raiz_id' => isset($tiposRaiz["$c$p"]) ? $tiposRaiz["$c$p"] : 1,
                    'tipo_oclusal_id' => isset($tiposOclusales["$c$p"]) ? $tiposOclusales["$c$p"] : 1,
                ]);
            }
        }
        return $output;
    }
}
