<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\ConsultaExterna\Models\Odonto\Condicion;

class CreateCeOdontCondicionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_odont_condiciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('ce_odont_condiciones');
            $table->string('nombre');
            $table->string('texto')->nullable();
            $table->string('clave');
            $table->boolean('tiene_estado')->default(false);
            $table->boolean('especial')->default(false);
            $table->boolean('mixed')->default(false);
            $table->string('descripcion')->nullable();
            $table->boolean('activo')->default(true);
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
        Schema::dropIfExists('ce_odont_condiciones');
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
                        'mixed' => true,
                        'tiene_estado' => true,
                    ],
                    [
                        'nombre' => 'REMOVIBLE',
                        'clave' => 'removible',
                        'mixed' => true,
                        'tiene_estado' => true,
                    ],
                ]
            ],
            [
                'nombre' => 'CORONA',
                'clave' => 'corona',
                'childs' => [
                    [
                        'nombre' => 'METALICA',
                        'clave' => 'metalica',
                        'texto' => 'CM',
                        'especial' => true,
                        'tiene_estado' => true,
                    ],
                    [
                        'nombre' => 'FENESTRADA',
                        'clave' => 'fenestrada',
                        'texto' => 'CF',
                        'especial' => true,
                        'tiene_estado' => true,
                    ],
                    [
                        'nombre' => 'METAL CERAMICA',
                        'clave' => 'meta_ceramica',
                        'texto' => 'CMC',
                        'especial' => true,
                        'tiene_estado' => true,
                    ],
                    [
                        'nombre' => 'VENEER',
                        'clave' => 'veneer',
                        'texto' => 'CV',
                        'especial' => true,
                        'tiene_estado' => true,
                    ],
                    [
                        'nombre' => 'LIBRE DE METAL CON NÚCLEO',
                        'clave' => 'libre_metal_nucleo',
                        'texto' => 'CLM',
                        'especial' => true,
                        'tiene_estado' => true,
                    ],
                    [
                        'nombre' => 'TEMPORAL',
                        'clave' => 'temporal',
                        'texto' => 'CT',
                        'especial' => true,
                        'tiene_estado' => true,
                    ],
                ]
            ],
            [
                'nombre' => 'DEFECTO DESARR. ESMALTE',
                'clave' => 'defecto_des_esmalte',
                'childs' => [
                    [
                        'nombre' => 'OPACIDAD',
                        'clave' => 'opacidad',
                        'texto' => 'O',
                        'especial' => true,
                    ],
                    [
                        'nombre' => 'PIGMENTACIÓN',
                        'clave' => 'pigmentacion',
                        'texto' => 'PE',
                        'especial' => true,
                    ],
                    [
                        'nombre' => 'FLUOROSIS',
                        'clave' => 'fluorosis',
                        'texto' => 'F',
                        'especial' => true,
                    ],
                ]
            ],
            [
                'nombre' => 'DIASTEMA',
                'clave' => 'diastema',
            ],
            [
                'nombre' => 'EDÉNTULOS',
                'clave' => 'edentulos',
                'mixed' => true,

            ],
            [
                'nombre' => 'ESPIGO-MUÑON',
                'clave' => 'espigo_muñon',
                'tiene_estado' => true,
            ],
            [
                'nombre' => 'FOSAS Y FISURAS PROFUNDAS',
                'clave' => 'fosas_fisuras_profundas',
                'texto' => 'FFP',
            ],
            [
                'nombre' => 'FRACTURA DENTAL',
                'clave' => 'frac_dental',
            ],
            [
                'nombre' => 'FUSIÓN',
                'clave' => 'fusion',
                'mixed' => true,
            ],
            [
                'nombre' => 'GEMINACIÓN',
                'clave' => 'geminacion',
                'mixed' => true,
            ],
            [
                'nombre' => 'GIROVERSIÓN',
                'clave' => 'giroversion',
                'mixed' => true,
            ],
            [
                'nombre' => 'IMPACTACIÓN',
                'clave' => 'impactacion',
                'texto' => 'I',

            ],
            [
                'nombre' => 'IMPLANTE DENTAL',
                'clave' => 'impactacion',
                'texto' => 'IMP',
                'especial' => true,
                'tiene_estado' => true,

            ],
            [
                'nombre' => 'LESIÓN CARIES DENTAL',
                'clave' => 'lesion_caries_dental',
                'childs' => [
                    [
                        'nombre' => 'MANCHA BLANCA',
                        'clave' => null,
                        'texto' => 'MB'
                    ],
                    [
                        'nombre' => 'ESMALTE',
                        'clave' => null,
                        'texto' => 'CE'
                    ],
                    [
                        'nombre' => 'DENTINA',
                        'clave' => null,
                        'texto' => 'CD'
                    ],
                    [
                        'nombre' => 'DENTINA/PULPA',
                        'clave' => null,
                        'texto' => 'CDP'
                    ],
                ]
            ],
            [
                'nombre' => 'MACRODONCIA',
                'clave' => 'macrodoncia',
                'texto' => 'MAC',
                'mixed' => true,
            ],
            [
                'nombre' => 'MICRODONCIA',
                'clave' => 'microdoncia',
                'texto' => 'MIC',
                'mixed' => true,
            ],
            [
                'nombre' => 'MOVILIDAD PATOLOGICA',
                'clave' => 'movilidad_patologica',
                'mixed' => true,
                'childs' => [
                    [
                        'nombre' => 'NIVEL 1',
                        'clave' => 'nivel_1',
                        'mixed' => true,
                        'texto' => 'M1'
                    ],
                    [
                        'nombre' => 'NIVEL 2',
                        'clave' => 'nivel_2',
                        'mixed' => true,
                        'texto' => 'M2'
                    ],
                    [
                        'nombre' => 'NIVEL 3',
                        'clave' => 'nivel_3',
                        'mixed' => true,
                        'texto' => 'M3'
                    ],
                ]
            ],
            [
                'nombre' => 'PIEZA DENTARIA',
                'clave' => 'pieza_dentaria',
                'childs' => [
                    [
                        'nombre' => 'AUSENTE NO ERUPCIONADO',
                        'clave' => 'ausente_no_erupcionado',
                        'especial' => true,
                        'texto' => 'DNE'
                    ],
                    [
                        'nombre' => 'AUSENTE EXTRACCIÓN',
                        'clave' => 'ausente_extraccion',
                        'especial' => true,
                        'texto' => 'DEX'
                    ],
                    [
                        'nombre' => 'AUSENTE OTRAS CAUSAS',
                        'clave' => 'ausente_otras_causas',
                        'especial' => true,
                        'texto' => 'DAO'
                    ],
                    [
                        'nombre' => 'CLAVIJA',
                        'clave' => 'clavija',
                        'mixed' => true,
                    ],
                    [
                        'nombre' => 'EPTÓPICA',
                        'clave' => 'ectopica',
                        'mixed' => true,
                        'texto' => 'E'
                    ],
                    [
                        'nombre' => 'ERUPCIÓN',
                        'clave' => 'erupcion',
                    ],
                    [
                        'nombre' => 'EXTRUIDA',
                        'clave' => 'extruida',
                        'mixed' => true,
                    ],
                    [
                        'nombre' => 'INTRUIDA',
                        'clave' => 'intruida',
                        'mixed' => true,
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
                'tiene_estado' => true,
                'texto' => 'PP'
            ],
            [
                'nombre' => 'POS. ANORMAL DENTARIA',
                'clave' => 'pos_anormal_dentaria',
                'childs' => [
                    [
                        'nombre' => 'MESIALIZADO',
                        'clave' => 'mesializado',
                        'texto' => 'M'
                    ],
                    [
                        'nombre' => 'DISTALIZADO',
                        'clave' => 'distalizado',
                        'texto' => 'D'
                    ],
                    [
                        'nombre' => 'VESTIBULARIZADO',
                        'clave' => 'vestibularizado',
                        'texto' => 'V'
                    ],
                    [
                        'nombre' => 'PALATINIZADO',
                        'clave' => 'palatinizado',
                        'texto' => 'P'
                    ],
                    [
                        'nombre' => 'LINGUALIZADO',
                        'clave' => 'lingualizado',
                        'texto' => 'L'
                    ],
                ]
            ],
            [
                'nombre' => 'PRÓTESIS DENTAL',
                'clave' => 'protesis_dental',
                'childs' => [
                    [
                        'nombre' => 'PARCIAL FIJA',
                        'clave' => 'parcial_fija',
                        'tiene_estado' => true,
                        'mixed' => true,
                    ],
                    [
                        'nombre' => 'COMPLETA SUPERIOR',
                        'clave' => 'completa_superior',
                        'tiene_estado' => true,
                        'mixed' => true,
                    ],
                    [
                        'nombre' => 'COMPLETA INFERIOR',
                        'clave' => 'completa_superior',
                        'tiene_estado' => true,
                        'mixed' => true,
                    ],
                    [
                        'nombre' => 'PARCIAL REMOVIBLE',
                        'clave' => 'parcial_removible',
                        'tiene_estado' => true,
                        'mixed' => true,
                    ],
                ]
            ],
            [
                'nombre' => 'REMANENTE RADICULAR',
                'clave' => 'remanente_radicular',
                'texto' => 'RR'
            ],
            [
                'nombre' => 'RESTAURACIÓN',
                'clave' => 'restauracion',
                'childs' => [
                    [
                        'nombre' => 'DEFINITIVA (AMALGAMA)',
                        'clave' => 'definitiva_amalgama',
                        'tiene_estado' => true,
                        'texto' => 'AM'
                    ],
                    [
                        'nombre' => 'DEFINITIVA (RESINA)',
                        'clave' => 'definitiva_resina',
                        'tiene_estado' => true,
                        'texto' => 'R'
                    ],
                    [
                        'nombre' => 'DEFINITIVA (IONÓMERO VIDRIO)',
                        'clave' => 'definitiva_ionomero_vidrio',
                        'tiene_estado' => true,
                        'texto' => 'IV'
                    ],
                    [
                        'nombre' => 'DEFINITIVA (INCRUSTACIÓN METÁLICA)',
                        'clave' => 'definitiva_incrust_metalica',
                        'tiene_estado' => true,
                        'texto' => 'IM'
                    ],
                    [
                        'nombre' => 'DEFINITIVA (INCRUSTACIÓN ESTETICA)',
                        'clave' => 'definitiva_incrust_estetica',
                        'tiene_estado' => true,
                        'texto' => 'IM'
                    ],
                    [
                        'nombre' => 'DEFINITIVA (CARILLA)',
                        'clave' => 'definitiva_carilla',
                        'tiene_estado' => true,
                        'texto' => 'C'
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
                'tiene_estado' => true,
                'texto' => 'S'
            ],
            [
                'nombre' => 'SUPERFICIE DESGASTADA',
                'clave' => 'superficie_desgastada',
                'texto' => 'DES'
            ],
            [
                'nombre' => 'TRATAMIENTO DE CONDUCTO',
                'clave' => 'tratamiento_conducto', 'childs' => [
                    [
                        'nombre' => 'UNIRADICULAR',
                        'clave' => 'uniradicular',
                        'tiene_estado' => true,
                        'texto' => 'TC'
                    ],
                    [
                        'nombre' => 'PULPECTOMÍA',
                        'clave' => 'pulpectomia',
                        'tiene_estado' => true,
                        'texto' => 'PC'
                    ],
                ]
            ],
            [
                'nombre' => 'TRANSPOSICIÓN DENTARIA',
                'clave' => 'transposicion_dentaria',
                'mixed' => true,
            ],

        ];
    }

    private function register($tratamiento, $parent = null)
    {
        $new = new Condicion();
        $nombre = $tratamiento['nombre'];
        $clave = $tratamiento['clave'];
        $texto = needle($tratamiento)->texto;
        $especial = needle($tratamiento)->especial;
        $mixed = needle($tratamiento)->mixed;
        $tiene_estado = needle($tratamiento)->tiene_estado;
        if ($parent) {
            $new->parent_id = $parent->id;
            $nombre = $parent->nombre . ' - ' . $nombre;
            $clave = $parent->clave . (isset($clave) ? '_' . $clave : '');
        }
        $new->nombre = $nombre;
        $new->especial = $especial ?? false;
        $new->mixed = $mixed ?? false;
        $new->tiene_estado = $tiene_estado ?? false;
        $new->clave = $clave;
        $new->texto = $texto;
        $new->save();
        if (isset($tratamiento['childs'])) {
            foreach ($tratamiento['childs'] as $child) {
                $this->register($child, $new);
            }
        }
    }
}
