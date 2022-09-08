<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\ConsultaExterna\Models\Odonto\TipoTratamiento;

class CreateCeOdontTiposTratamientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_odont_tipos_tratamientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('ce_odont_tipos_tratamientos');
            $table->string('nombre');
            $table->string('clave');
            $table->string('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        $tipos = $this->data();
        foreach ($tipos as $tipo) {
            $this->register($tipo);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ce_odont_tipos_tratamientos');
    }

    private function data(): array
    {
        return [
            [
                'nombre' => 'APARATO ORTODÓNTICO',
                'clave' => 'apa_ort',
                'childs' => [
                    [
                        'nombre' => 'FIJO',
                        'clave' => 'fijo',

                    ],
                    [
                        'nombre' => 'REMOVIBLE',
                        'clave' => 'removible',

                    ],
                ]
            ],
            [
                'nombre' => 'CORONA',
                'clave' => 'corona',
                'childs' => [
                    [
                        'nombre' => 'TEMPORAL',
                        'clave' => 'temporal',

                    ],
                ]
            ],
            [
                'nombre' => 'DEFECTOS DE DESARROLLO DE ESMALTE (DDE)',
                'clave' => 'defectos_desarrollo_esmalte',

            ],
            [
                'nombre' => 'DIASTEMA',
                'clave' => 'diastema',

            ],
            [
                'nombre' => 'EDÉNTULOS',
                'clave' => 'edentulos',

            ],
            [
                'nombre' => 'ESPIGO-MUÑON',
                'clave' => 'espigo_muñon',

            ],
            [
                'nombre' => 'FOSAS Y FISURAS PROFUNDAS',
                'clave' => 'fosas_fisuras_profundas',

            ],
            [
                'nombre' => 'FRACTURA DENTAL',
                'clave' => 'frac_dental',

            ],
            [
                'nombre' => 'FUSIÓN',
                'clave' => 'fusion',

            ],
            [
                'nombre' => 'GEMINACIÓN',
                'clave' => 'geminacion',

            ],
            [
                'nombre' => 'GIROVERSIÓN',
                'clave' => 'giroversion',

            ],
            [
                'nombre' => 'IMPACTACIÓN',
                'clave' => 'impactacion',

            ],
            [
                'nombre' => 'IMPLANTE DENTAL',
                'clave' => 'impactacion',

            ],
            [
                'nombre' => 'LESIÓN DE CARIES DENTAL',
                'clave' => 'lesion_caries_dental',

            ],
            [
                'nombre' => 'MACRODONCIA',
                'clave' => 'macrodoncia',

            ],
            [
                'nombre' => 'MOVILIDAD PATOLOGICA',
                'clave' => 'movilidad_patologica',

            ],
            [
                'nombre' => 'PIEZA DENTARIA',
                'clave' => 'pieza_dentaria',
                'childs' => [
                    [
                        'nombre' => 'AUSENTE',
                        'clave' => 'ausente',
                    ],
                    [
                        'nombre' => 'CLAVIJA',
                        'clave' => 'clavija',
                    ],
                    [
                        'nombre' => 'EPTÓPICA',
                        'clave' => 'ectopica',
                    ],
                    [
                        'nombre' => 'ERUPCIÓN',
                        'clave' => 'erupcion',
                    ],
                    [
                        'nombre' => 'EXTRUIDA',
                        'clave' => 'extruida',
                    ],
                    [
                        'nombre' => 'INTRUIDA',
                        'clave' => 'intruida',
                    ],
                    [
                        'nombre' => 'SUPERNUMERARIA',
                        'clave' => 'supernumeraria',
                    ],
                ]
            ],
            [
                'nombre' => 'PULPOTOMÍA',
                'clave' => 'pulpotomia',
            ],
            [
                'nombre' => 'POSICIÓN ANORMAL DENTARIA',
                'clave' => 'posicion_anormal_dentaria',
            ],
            [
                'nombre' => 'PRÓTESIS DENTAL',
                'clave' => 'protesis_dental',
                'childs' => [
                    [
                        'nombre' => 'PARCIAL FIJA',
                        'clave' => 'parcial_fija',
                    ],
                    [
                        'nombre' => 'COMPLETA SUPERIOR',
                        'clave' => 'completa_superior',
                    ],
                    [
                        'nombre' => 'COMPLETA INFERIOR',
                        'clave' => 'completa_superior',
                    ],
                    [
                        'nombre' => 'PARCIAL REMOVIBLE',
                        'clave' => 'parcial_removible',
                    ],
                ]
            ],
            [
                'nombre' => 'REMANENTE RADICULAR',
                'clave' => 'remanente_radicular',
            ],
            [
                'nombre' => 'RESTAURACIÓN',
                'clave' => 'restauracion',
                'childs' => [
                    [
                        'nombre' => 'DEFINITIVA',
                        'clave' => 'definitiva',
                    ],
                    [
                        'nombre' => 'TEMPORAL',
                        'clave' => 'temporal',
                    ],
                ]
            ],
            [
                'nombre' => 'SELLANTES',
                'clave' => 'sellantes',
            ],
            [
                'nombre' => 'SUPERFICIE DESGASTADA',
                'clave' => 'superficie_desgastada',
            ],
            [
                'nombre' => 'TRATAMIENTO DE CONDUCTO',
                'clave' => 'tratamiento_conducto',
            ],
            [
                'nombre' => 'TRANSPOSICIÓN DENTARIA',
                'clave' => 'transposicion_dentaria',
            ],

        ];
    }

    private function register($tratamiento, $parent = null){
        $new = new TipoTratamiento();
        $nombre = $tratamiento['nombre'];
        $clave = $tratamiento['clave'];
        if ($parent) {
            $new->parent_id = $parent->id;
            $nombre = $parent->nombre . ' - ' . $nombre;
            $clave = $parent->clave . '_' . $clave;
        }
        $new->nombre = $nombre;
        $new->clave = $clave;
        $new->save();
        if (isset($tratamiento['childs'])) {
            foreach ($tratamiento['childs'] as $child) {
                $this->register($child, $new);
            }
        }
    }
}
