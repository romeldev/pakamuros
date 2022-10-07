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
            $table->string('texto_class')->nullable();
            $table->string('clave');
            $table->boolean('tiene_estado')->default(false);
            $table->boolean('especial')->default(false);
            $table->boolean('no_seccion')->default(false);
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
                'nombre' => 'APARATO ORTODONTICO',
                'clave' => 'apa_ort',
                'childs' => [
                    [
                        'nombre' => 'FIJO',
                        'clave' => 'fijo',
                        'mixed' => true,
                        'no_seccion' => true,
                        'tiene_estado' => true,
                    ],
                    [
                        'nombre' => 'REMOVIBLE',
                        'clave' => 'removible',
                        'no_seccion' => true,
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
                        'clave' => null,
                        'texto' => 'CM',
                        'no_seccion' => true,
                        'especial' => true,
                        'tiene_estado' => true,
                    ],
                    [
                        'nombre' => 'FENESTRADA',
                        'clave' => null,
                        'texto' => 'CF',
                        'especial' => true,
                        'no_seccion' => true,
                        'tiene_estado' => true,
                    ],
                    [
                        'nombre' => 'METAL CERAMICA',
                        'clave' => null,
                        'texto' => 'CMC',
                        'especial' => true,
                        'no_seccion' => true,
                        'tiene_estado' => true,
                    ],
                    [
                        'nombre' => 'VENEER',
                        'clave' => null,
                        'texto' => 'CV',
                        'especial' => true,
                        'no_seccion' => true,
                        'tiene_estado' => true,
                    ],
                    [
                        'nombre' => 'LIBRE DE METAL CON NÚCLEO',
                        'clave' => null,
                        'texto' => 'CLM',
                        'especial' => true,
                        'no_seccion' => true,
                        'tiene_estado' => true,
                    ],
                    [
                        'nombre' => 'TEMPORAL',
                        'clave' => null,
                        'texto' => 'CT',
                        'texto_class' => 'red--text',
                        'especial' => true,
                        'no_seccion' => true,
                        'tiene_estado' => false,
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
                        'no_seccion' => true,
                    ],
                    [
                        'nombre' => 'PIGMENTACION',
                        'clave' => 'pigmentacion',
                        'texto' => 'PE',
                        'no_seccion' => true,
                    ],
                    [
                        'nombre' => 'FLUOROSIS',
                        'clave' => 'fluorosis',
                        'texto' => 'F',
                        'no_seccion' => true,
                    ],
                ]
            ],
            [
                'nombre' => 'DIASTEMA',
                'clave' => 'diastema',
                'no_seccion' => true,
            ],
            [
                'nombre' => 'EDENTULOS',
                'clave' => 'edentulos',
                'no_seccion' => true,
                'mixed' => true,

            ],
            [
                'nombre' => 'ESPIGO-MUÑON',
                'clave' => 'espigo_munon',
                'no_seccion' => true,
                'tiene_estado' => true,
            ],
            [
                'nombre' => 'FOSAS Y FISURAS PROFUNDAS',
                'clave' => 'fosas_fisuras_profundas',
                'no_seccion' => true,
                'texto' => 'FFP',
                'texto_class' => 'blue--text',
            ],
            [
                'nombre' => 'FRACTURA DENTAL',
                'clave' => 'frac_dental',
                'childs' => [
                    [
                        'nombre' => 'CORONA',
                        'clave' => 'corona',
                        'mixed' => true,
                        'no_seccion' => true,
                        'texto_class' => 'red--text',
                    ],
                    [
                        'nombre' => 'RAIZ',
                        'clave' => 'raiz',
                        'no_seccion' => true,
                        'mixed' => true,
                        'texto_class' => 'red--text',
                    ],
                ]
            ],
            [
                'nombre' => 'FUSION',
                'clave' => 'fusion',
                'no_seccion' => true,
                'mixed' => true,
            ],
            [
                'nombre' => 'GEMINACION',
                'clave' => 'geminacion',
                'no_seccion' => true,
                'mixed' => true,
            ],
            [
                'nombre' => 'GIROVERSION',
                'clave' => 'giroversion',
                'no_seccion' => true,
                'mixed' => true,
                'activo' => false,
            ],
            [
                'nombre' => 'IMPACTACION',
                'clave' => 'impactacion',
                'no_seccion' => true,
                'texto' => 'I',
                'texto_class' => 'blue--text',

            ],
            [
                'nombre' => 'IMPLANTE DENTAL',
                'clave' => 'impactacion',
                'texto' => 'IMP',
                'especial' => true,
                'no_seccion' => true,
                'tiene_estado' => true,

            ],
            [
                'nombre' => 'LESION CARIES DENTAL',
                'clave' => 'lesion_caries_dental',
                'childs' => [
                    [
                        'nombre' => 'MANCHA BLANCA',
                        'clave' => null,
                        'texto_class' => 'red--text',
                        'texto' => 'MB'
                    ],
                    [
                        'nombre' => 'ESMALTE',
                        'clave' => null,
                        'texto_class' => 'red--text',
                        'texto' => 'CE'
                    ],
                    [
                        'nombre' => 'DENTINA',
                        'clave' => null,
                        'texto_class' => 'red--text',
                        'texto' => 'CD'
                    ],
                    [
                        'nombre' => 'DENTINA/PULPA',
                        'clave' => null,
                        'texto_class' => 'red--text',
                        'texto' => 'CDP'
                    ],
                ]
            ],
            [
                'nombre' => 'MACRODONCIA',
                'clave' => 'macrodoncia',
                'texto' => 'MAC',
                'texto_class' => 'blue--text',
                'mixed' => true,
                'no_seccion' => true,
            ],
            [
                'nombre' => 'MICRODONCIA',
                'clave' => 'microdoncia',
                'texto' => 'MIC',
                'texto_class' => 'blue--text',
                'mixed' => true,
                'no_seccion' => true,
            ],
            [
                'nombre' => 'MOVILIDAD PATOLOGICA',
                'clave' => 'movilidad_patologica',
                'mixed' => true,
                'childs' => [
                    [
                        'nombre' => 'NIVEL 1',
                        'clave' => 'nivel_1',
                        'texto_class' => 'red--text',
                        'mixed' => true,
                        'no_seccion' => true,
                        'texto' => 'M1'
                    ],
                    [
                        'nombre' => 'NIVEL 2',
                        'clave' => 'nivel_2',
                        'texto_class' => 'red--text',
                        'mixed' => true,
                        'no_seccion' => true,
                        'texto' => 'M2'
                    ],
                    [
                        'nombre' => 'NIVEL 3',
                        'clave' => 'nivel_3',
                        'texto_class' => 'red--text',
                        'mixed' => true,
                        'no_seccion' => true,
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
                        'clave' => 'ausente',
                        'texto_class' => 'blue--text',
                        'especial' => true,
                        'no_seccion' => true,
                        'texto' => 'DNE'
                    ],
                    [
                        'nombre' => 'AUSENTE EXTRACCION',
                        'clave' => 'ausente',
                        'texto_class' => 'blue--text',
                        'especial' => true,
                        'no_seccion' => true,
                        'texto' => 'DEX'
                    ],
                    [
                        'nombre' => 'AUSENTE OTRAS CAUSAS',
                        'clave' => 'ausente',
                        'texto_class' => 'blue--text',
                        'especial' => true,
                        'no_seccion' => true,
                        'texto' => 'DAO'
                    ],
                    [
                        'nombre' => 'CLAVIJA',
                        'clave' => 'clavija',
                        'no_seccion' => true,
                        'mixed' => true,
                    ],
                    [
                        'nombre' => 'ECTOPICA',
                        'clave' => 'ectopica',
                        'texto_class' => 'blue--text',
                        'no_seccion' => true,
                        'mixed' => true,
                        'texto' => 'E'
                    ],
                    [
                        'nombre' => 'ERUPCION',
                        'clave' => 'erupcion',
                        'texto_class' => 'blue--text',
                        'no_seccion' => true,
                    ],
                    [
                        'nombre' => 'EXTRUIDA',
                        'clave' => 'extruida',
                        'no_seccion' => true,
                        'mixed' => true,
                    ],
                    [
                        'nombre' => 'INTRUIDA',
                        'clave' => 'intruida',
                        'no_seccion' => true,
                        'mixed' => true,
                    ],
                    [
                        'nombre' => 'SUPERNUMERARIA',
                        'clave' => 'supernumeraria',
                        'no_seccion' => true,
                    ],
                ]
            ],
            [
                'nombre' => 'PULPOTOMIA',
                'clave' => 'pulpotomia',
                'no_seccion' => true,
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
                        'no_seccion' => true,
                        'texto' => 'M'
                    ],
                    [
                        'nombre' => 'DISTALIZADO',
                        'clave' => 'distalizado',
                        'no_seccion' => true,
                        'texto' => 'D'
                    ],
                    [
                        'nombre' => 'VESTIBULARIZADO',
                        'clave' => 'vestibularizado',
                        'no_seccion' => true,
                        'texto' => 'V'
                    ],
                    [
                        'nombre' => 'PALATINIZADO',
                        'clave' => 'palatinizado',
                        'no_seccion' => true,
                        'texto' => 'P'
                    ],
                    [
                        'nombre' => 'LINGUALIZADO',
                        'clave' => 'lingualizado',
                        'no_seccion' => true,
                        'texto' => 'L'
                    ],
                ]
            ],
            [
                'nombre' => 'PROTESIS DENTAL',
                'clave' => 'protesis_dental',
                'childs' => [
                    [
                        'nombre' => 'PARCIAL FIJA',
                        'clave' => 'parcial_fija',
                        'tiene_estado' => true,
                        'no_seccion' => true,
                        'mixed' => true,
                    ],
                    [
                        'nombre' => 'COMPLETA',
                        'clave' => 'completa',
                        'tiene_estado' => true,
                        'no_seccion' => true,
                        'mixed' => true,
                    ],
                    [
                        'nombre' => 'PARCIAL REMOVIBLE',
                        'clave' => 'parcial_removible',
                        'tiene_estado' => true,
                        'no_seccion' => true,
                        'mixed' => true,
                    ],
                ]
            ],
            [
                'nombre' => 'REMANENTE RADICULAR',
                'clave' => 'remanente_radicular',
                'no_seccion' => true,
                'texto' => 'RR'
            ],
            [
                'nombre' => 'RESTAURACION',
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
                        'nombre' => 'DEFINITIVA (IONOMERO VIDRIO)',
                        'clave' => 'definitiva_ionomero_vidrio',
                        'tiene_estado' => true,
                        'texto' => 'IV'
                    ],
                    [
                        'nombre' => 'DEFINITIVA (INCRUSTACION METÁLICA)',
                        'clave' => 'definitiva_incrust_metalica',
                        'tiene_estado' => true,
                        'texto' => 'IM'
                    ],
                    [
                        'nombre' => 'DEFINITIVA (INCRUSTACION ESTETICA)',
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
                'no_seccion' => true,
                'tiene_estado' => true,
                'texto' => 'S'
            ],
            [
                'nombre' => 'SUPERFICIE DESGASTADA',
                'clave' => 'superficie_desgastada',
                'texto' => 'DES',
                'texto_class' => 'red--text',
            ],
            [
                'nombre' => 'TRATAMIENTO DE CONDUCTO',
                'clave' => 'tratamiento_conducto', 'childs' => [
                    [
                        'nombre' => 'UNIRADICULAR',
                        'clave' => null,
                        'tiene_estado' => true,
                        'no_seccion' => true,
                        'texto' => 'TC'
                    ],
                    [
                        'nombre' => 'PULPECTOMIA',
                        'clave' => null,
                        'tiene_estado' => true,
                        'no_seccion' => true,
                        'texto' => 'PC'
                    ],
                ]
            ],
            [
                'nombre' => 'TRANSPOSICION DENTARIA',
                'clave' => 'transposicion_dentaria',
                'no_seccion' => true,
                'mixed' => true,
                'activo' => false,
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
        $no_seccion = needle($tratamiento)->no_seccion;
        $texto_class = needle($tratamiento)->texto_class;
        if ($parent) {
            $new->parent_id  = $parent->id;
            $nombre          = $parent->nombre . ' - ' . $nombre;
            $clave           = $parent->clave . (isset($clave) ? '_' . $clave : '');
        }
        $new->nombre       = $nombre;
        $new->especial     = $especial ?? false;
        $new->mixed        = $mixed ?? false;
        $new->tiene_estado = $tiene_estado ?? false;
        $new->no_seccion   = $no_seccion ?? false;
        $new->texto_class  = $texto_class;
        $new->clave        = $clave;
        $new->texto        = $texto;
        $new->activo        = needle($tratamiento)->activo ?? True;
        $new->save();
        if (isset($tratamiento['childs'])) {
            foreach ($tratamiento['childs'] as $child) {
                $this->register($child, $new);
            }
        }
    }
}
