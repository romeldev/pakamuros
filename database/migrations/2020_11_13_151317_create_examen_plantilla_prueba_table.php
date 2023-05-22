<?php

use App\Models\ExamenPlantilla;
use App\Models\Prueba;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateExamenPlantillaPruebaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ExamenPlantillaPrueba', function (Blueprint $table) {
            $table->bigIncrements('IdExamenPlantillaPrueba');
            $table->unsignedBigInteger('IdExamenPlantilla');
            $table->unsignedBigInteger('IdPrueba');

            $table->foreign('IdPrueba')->references('IdPrueba')->on('Pruebas')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('IdExamenPlantilla')->references('IdExamenPlantilla')->on('ExamenPlantillas')->onDelete('cascade')->onUpdate('cascade');
        });

        $comboReactivo = ['REACTIVO', 'NO REACTIVO'];
        $examenes = [
            ['Descripcion' => 'HEMOGRAMA'],
            ['Descripcion' => 'RECUENTO_DE_PLAQUETAS_MANUAL'],
            ['Descripcion' => 'RECUENTO_DE_RETICULOCITOS'],
            ['Descripcion' => 'GRUPO_SANGUÍNEO'],
            ['Descripcion' => 'FACTOR_RH'],
            ['Descripcion' => 'COOMBS_DIRECTO'],
            ['Descripcion' => 'COOMBS_INDIRECTO'],
            ['Descripcion' => 'VSG'],
            ['Descripcion' => 'TIEMPO_DE_SANGRIA'],
            ['Descripcion' => 'TIEMPO_DE_COAGULACION'],
            ['Descripcion' => 'TP_INR'],
            ['Descripcion' => 'TPTa'],
            ['Descripcion' => 'TT'],
            ['Descripcion' => 'FIBRINÓGENO'],
            ['Descripcion' => 'ÁCIDO_ÚRICO'],
            ['Descripcion' => 'AMILASA'],
            ['Descripcion' => 'LIPASA'],
            ['Descripcion' => 'BILIRRUBINA_TOTAL'],
            ['Descripcion' => 'BILIRRUBINA_DIRECTA'],
            ['Descripcion' => 'BILIRRUBINA_INDIRECTA'],
            ['Descripcion' => 'CALCIO'],
            ['Descripcion' => 'COLESTEROL_TOTAL'],
            ['Descripcion' => 'LDL_COLESTEROL'],
            ['Descripcion' => 'HDL_COLESTEROL'],
            ['Descripcion' => 'TRIGLICÉRIDOS'],
            ['Descripcion' => 'FOSFATASA_ALCALINA'],
            ['Descripcion' => 'GGTP'],
            ['Descripcion' => 'GLUCOSA'],
            ['Descripcion' => 'CREATININA'],
            ['Descripcion' => 'PROTEÍNAS_TOTALES'],
            ['Descripcion' => 'ALBÚMINA'],
            ['Descripcion' => 'GLOBULINAS'],
            ['Descripcion' => 'TGP'],
            ['Descripcion' => 'TGO'],
            ['Descripcion' => 'UREA'],
            ['Descripcion' => 'FACTOR_REUMATOIDE'],
            ['Descripcion' => 'FSH'],
            ['Descripcion' => 'ESTRADIOL'],
            ['Descripcion' => 'PROGESTERONA'],
            ['Descripcion' => 'LH'],
            ['Descripcion' => 'TSH'],
            ['Descripcion' => 'PROLACTINA'],
            ['Descripcion' => 'ESTRIOL_LIBRE'],
            ['Descripcion' => 'CORTISOL'],
            ['Descripcion' => 'PEPTIDO_C'],
            ['Descripcion' => 'ACTH'],
            ['Descripcion' => 'T4_LIBRE'],
            ['Descripcion' => 'TESTOSTERONA_TOTAL'],
            ['Descripcion' => 'BETA_HCG'],
            ['Descripcion' => 'DHEA'],
            ['Descripcion' => 'TROPONINA_I'],
            ['Descripcion' => 'VIT_V_12'],
            ['Descripcion' => 'TG_TIROGLOBULINA'],
            ['Descripcion' => 'CEA'],
            ['Descripcion' => 'CYFRA_21_1'],
            ['Descripcion' => 'CA_125'],
            ['Descripcion' => 'CA_153'],
            ['Descripcion' => 'HBsAg'],
            ['Descripcion' => 'ANTI_TG'],
            ['Descripcion' => 'ANTI_TPO'],
            ['Descripcion' => 'VIH_AG_AC'],
            ['Descripcion' => 'CA_199'],
            ['Descripcion' => 'ANTI_HCV'],
            ['Descripcion' => 'ANTI_HBe'],
            ['Descripcion' => 'PSA_LIBRE'],
            ['Descripcion' => 'PSA_TOTAL'],
            ['Descripcion' => 'AFP'],
            ['Descripcion' => 'B2_MG'],
            ['Descripcion' => 'FERRITINA'],
            ['Descripcion' => 'RPR_SÍFILIS'],
            ['Descripcion' => 'HIV_PRUEBA_RÁPIDA'],
            ['Descripcion' => 'HCV_PRUEBA_RÁPIDA'],
            ['Descripcion' => 'HBsAg_PRUEBA_RÁPIDA'],
            ['Descripcion' => 'PCR_CUALITATIVO'],
            ['Descripcion' => 'ANTI_ESTREPTOLISINA_O__ASO'],
            ['Descripcion' => 'FACTOR_REUMATOIDE'],
            ['Descripcion' => 'AGLUTINACIONES_FIBRALES_PRUEBA_DE_VIDAL'],
            ['Descripcion' => 'PSA_PRUEBA_RÁPIDA'],
            ['Descripcion' => 'URIANALISIS'],
            ['Descripcion' => 'PARASITOLOGÍA'],
            ['Descripcion' => 'MICROBIOLOGÍA'],
            ['Descripcion' => 'CULTIVO_ANTIBIOGRAMA'],
            ['Descripcion' => 'ANTIBIOGRAMA'],
        ];



        $HEMOGRAMA = [
            [
                'Descripcion'      => 'LEUCOCITOS (WBC) #',
                'Medida'                => 'X 10^3/uL',
                'EsPlantilla'           => true,
                'TieneValorReferencial' => true,
                'TipoValorReferencial'  => 'rango',
                'MinimoValorReferencial' => 4.00,
                'MaximoValorReferencial' => 10.00,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'           => 'PROMIELOCITOS',
                'Medida'                => '%',
                'EsPlantilla'           => true,
                'TipoCampo'              => 'number'
            ],
            [
                'Descripcion'      => 'MIELOCITOS',
                'EsPlantilla' => true,
                'Medida'           => '%',
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'METAMIELOCITOS',
                'EsPlantilla' => true,
                'Medida'           => '%',
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'ABASTONADOS',
                'EsPlantilla' => true,
                'Medida'           => '%',
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'SEGMENTADOS',
                'EsPlantilla' => true,
                'Medida'           => '%',
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'            => 'NEUTRÓFILOS%',
                'EsPlantilla'            => true,
                'Medida'                 => '%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 50,
                'MaximoValorReferencial' => 70,
                'TipoCampo'              => 'number'
            ],
            [
                'Descripcion'      => 'LINFOCITOS%',
                'EsPlantilla' => true,
                'Medida'           => '%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 20,
                'MaximoValorReferencial' => 40,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'MONOCITOS%',
                'EsPlantilla' => true,
                'Medida'           => '%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 3,
                'MaximoValorReferencial' => 12,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'EOSINOFILOS%',
                'EsPlantilla' => true,
                'Medida'           => '%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0.5,
                'MaximoValorReferencial' => 5,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'BASOFILOS%',
                'EsPlantilla' => true,
                'Medida'           => '%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0,
                'MaximoValorReferencial' => 1,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'            => 'NEUTRÓFILOS#',
                'EsPlantilla'            => true,
                'Medida'                 => 'X10^3/uL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 2,
                'MaximoValorReferencial' => 7,
                'TipoCampo'              => 'number'
            ],
            [
                'Descripcion'      => 'LINFOCITOS#',
                'EsPlantilla' => true,
                'Medida'           => 'X10^3/uL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0.80,
                'MaximoValorReferencial' => 4.00,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'MONOCITOS#',
                'EsPlantilla' => true,
                'Medida'           => 'X10^3/uL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0.12,
                'MaximoValorReferencial' => 1.20,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'EOSINOFILOS#',
                'EsPlantilla' => true,
                'Medida'           => 'X10^3/uL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0.02,
                'MaximoValorReferencial' => 0.50,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'BASOFILOS#',
                'EsPlantilla' => true,
                'Medida'           => 'X10^6/uL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0,
                'MaximoValorReferencial' => 0.1,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'           => 'HEMATIES (RBC) #',
                'Medida'                => 'X10^3/uL',
                'EsPlantilla'           => true,
                'TieneValorReferencial' => true,
                'TipoValorReferencial'  => 'rango',
                'MinimoValorReferencial' => 3.5,
                'MaximoValorReferencial' => 5,
                'TipoCampo'              => 'number'
            ],
            [
                'Descripcion'           => 'HGB / HEMOGLOBINA',
                'Medida'                => 'g/dl',
                'EsPlantilla'           => true,
                'TieneValorReferencial' => true,
                'TipoValorReferencial'  => 'rango',
                'MinimoValorReferencial' => 11.0,
                'MaximoValorReferencial' => 15.0,
                'TipoCampo'              => 'number'
            ],
            [
                'Descripcion'           => 'HCT / HEMATOCRITOS',
                'Medida'                => '%',
                'EsPlantilla'           => true,
                'TieneValorReferencial' => true,
                'TipoValorReferencial'  => 'rango',
                'MinimoValorReferencial' => 37.0,
                'MaximoValorReferencial' => 47.0,
                'TipoCampo'              => 'number'
            ],
            [
                'Descripcion'           => 'VCM',
                'Medida'                => 'fL',
                'EsPlantilla'           => true,
                'TieneValorReferencial' => true,
                'TipoValorReferencial'  => 'rango',
                'MinimoValorReferencial' => 80.0,
                'MaximoValorReferencial' => 100.0,
                'TipoCampo'              => 'number'
            ],
            [
                'Descripcion'           => 'MCH',
                'Medida'                => 'pg',
                'EsPlantilla'           => true,
                'TieneValorReferencial' => true,
                'TipoValorReferencial'  => 'rango',
                'MinimoValorReferencial' => 27.0,
                'MaximoValorReferencial' => 34.0,
                'TipoCampo'              => 'number'
            ],
            [
                'Descripcion'           => 'MCHC',
                'Medida'                => 'g/dL',
                'EsPlantilla'           => true,
                'TieneValorReferencial' => true,
                'TipoValorReferencial'  => 'rango',
                'MinimoValorReferencial' => 32.0,
                'MaximoValorReferencial' => 36.0,
                'TipoCampo'              => 'number'
            ],
            [
                'Descripcion'           => 'RDW-CV',
                'Medida'                => '%',
                'EsPlantilla'           => true,
                'TieneValorReferencial' => true,
                'TipoValorReferencial'  => 'rango',
                'MinimoValorReferencial' => 11.0,
                'MaximoValorReferencial' => 16.0,
                'TipoCampo'              => 'number'
            ],
            [
                'Descripcion'           => 'RDW-SD',
                'Medida'                => 'fL',
                'EsPlantilla'           => true,
                'TieneValorReferencial' => true,
                'TipoValorReferencial'  => 'rango',
                'MinimoValorReferencial' => 35.0,
                'MaximoValorReferencial' => 56.0,
                'TipoCampo'              => 'number'
            ],
            [
                'Descripcion'      => 'PLAQUETAS#',
                'EsPlantilla' => true,
                'Medida'           => 'X10^6/uL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 150,
                'MaximoValorReferencial' => 450,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'MPV',
                'EsPlantilla' => true,
                'Medida'           => 'fL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 6.5,
                'MaximoValorReferencial' => 12,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'PDW',
                'EsPlantilla' => true,
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 9.0,
                'MaximoValorReferencial' => 17.0,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'PCT',
                'EsPlantilla' => true,
                'Medida'           => '%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0.108,
                'MaximoValorReferencial' => 0.282,
                'TipoCampo'        => 'number'
            ]
        ];

        $RECUENTO_DE_PLAQUETAS_MANUAL = [
            [
                'Descripcion'      => 'RECUENTO DE PLAQUETAS MANUAL',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string'
            ],
        ];

        $RECUENTO_DE_RETICULOCITOS                  = [
            [
                'Descripcion'      => 'RECUENTO DE RETICULOCITOS',
                'EsPlantilla' => true,
                'Medida'           => '%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0.5,
                'MaximoValorReferencial' => 2.5,
                'TipoCampo'        => 'number'
            ],
        ];

        $GRUPO_SANGUÍNEO                            = [
            [
                'Descripcion'      => 'GRUPO SANGUINEO',
                'EsPlantilla' => true,
                'TipoCampo'        => 'combo',
                'DatosCombo'        => ['O', 'A', 'B', 'AB']
            ],
        ];
        $FACTOR_RH                                  = [
            [
                'Descripcion'      => 'FACTOR RH',
                'EsPlantilla' => true,
                'TipoCampo'        => 'combo',
                'DatosCombo'        => ['POSITIVO', 'NEGATIVO']
            ],
        ];
        $COOMBS_DIRECTO                             = [
            [
                'Descripcion'      => 'COOMBS DIRECTO',
                'EsPlantilla' => true,
                'TipoCampo'        => 'combo',
                'DatosCombo'        => ['POSITIVO', 'NEGATIVO']
            ]
        ];
        $COOMBS_INDIRECTO                           = [
            [
                'Descripcion'      => 'COOMBS INDIRECTO',
                'EsPlantilla' => true,
                'TipoCampo'        => 'combo',
                'DatosCombo'        => ['POSITIVO', 'NEGATIVO']
            ]
        ];
        $VSG                                        = [
            [
                'Descripcion'      => 'VSG',
                'EsPlantilla' => true,
                'Medida'           => 'mm/H',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0,
                'MaximoValorReferencial' => 20,
                'TipoCampo'        => 'number'
            ]
        ];
        $TIEMPO_DE_SANGRIA                          = [
            [
                'Descripcion'      => 'TIEMPO DE SANGRIA',
                'EsPlantilla' => true,
                'Medida'           => 'min',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 1,
                'MaximoValorReferencial' => 3,
                'TipoCampo'        => 'number'
            ],
        ];
        $TIEMPO_DE_COAGULACION                      = [
            [
                'Descripcion'      => 'TIEMPO DE COAGULACIÓN',
                'EsPlantilla' => true,
                'Medida'           => 'min',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 7,
                'MaximoValorReferencial' => 9,
                'TipoCampo'        => 'number'
            ],
        ];
        $TP_INR             = [
            [
                'Descripcion'      => 'TP - INR',
                'EsPlantilla' => true,
                'Medida'           => 'seg',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 10,
                'MaximoValorReferencial' => 14,
                'TipoCampo'        => 'number'
            ],
        ];
        $TPTa                                       = [
            [
                'Descripcion'      => 'TPTa',
                'EsPlantilla' => true,
                'Medida'           => 'seg',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 26,
                'MaximoValorReferencial' => 47,
                'TipoCampo'        => 'number'
            ],
        ];
        $TT                                         = [
            [
                'Descripcion'      => 'TT',
                'EsPlantilla' => true,
                'Medida'           => 'seg',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 12,
                'MaximoValorReferencial' => 24,
                'TipoCampo'        => 'number'
            ],
        ];
        $FIBRINÓGENO                                = [
            [
                'Descripcion'      => 'FIBRINÓGENO',
                'EsPlantilla' => true,
                'Medida'           => 'mg/dL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 150,
                'MaximoValorReferencial' => 350,
                'TipoCampo'        => 'number'
            ],
        ];

        $ÁCIDO_ÚRICO                                = [
            [
                'Descripcion'      => 'ÁCIDO ÚRICO',
                'EsPlantilla' => true,
                'Medida'           => 'mg/dL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 1.5,
                'MaximoValorReferencial' => 7.2,
                'TipoCampo'        => 'number'
            ],
        ];
        $AMILASA                                    = [
            [
                'Descripcion'      => 'AMILASA',
                'EsPlantilla' => true,
                'Medida'           => 'U/L',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0,
                'MaximoValorReferencial' => 137,
                'TipoCampo'        => 'number'
            ],
        ];
        $LIPASA                                     = [
            [
                'Descripcion'      => 'LIPASA',
                'EsPlantilla' => true,
                'Medida'           => 'U/L',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 12,
                'MaximoValorReferencial' => 70,
                'TipoCampo'        => 'number'
            ],
        ];
        $BILIRRUBINA_TOTAL                          = [
            [
                'Descripcion'      => 'BILIRRUBINA TOTAL',
                'EsPlantilla' => true,
                'Medida'           => 'mg/dL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0.1,
                'MaximoValorReferencial' => 1.2,
                'TipoCampo'        => 'number'
            ],
        ];
        $BILIRRUBINA_DIRECTA                        = [
            [
                'Descripcion'      => 'BILIRRUBINA DIRECTA',
                'EsPlantilla' => true,
                'Medida'           => 'mg/dL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'menorQue',
                'MaximoValorReferencial' => 0.3,
                'TipoCampo'        => 'number'
            ],
        ];
        $BILIRRUBINA_INDIRECTA                      = [
            [
                'Descripcion'      => 'BILIRRUBINA INDIRECTA',
                'EsPlantilla' => true,
                'Medida'           => 'mg%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0.1,
                'MaximoValorReferencial' => 0.8,
                'TipoCampo'        => 'number'
            ],
        ];
        $CALCIO                                     = [
            [
                'Descripcion'      => 'CALCIO',
                'EsPlantilla' => true,
                'Medida'           => 'mg%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 8.5,
                'MaximoValorReferencial' => 10.5,
                'TipoCampo'        => 'number'
            ],
        ];
        $COLESTEROL_TOTAL                           = [
            [
                'Descripcion'      => 'COLESTEROL TOTAL',
                'EsPlantilla' => true,
                'Medida'           => 'mg%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'menorQue',
                'MaximoValorReferencial' => 200,
                'TipoCampo'        => 'number'
            ],
        ];
        $LDL_COLESTEROL                             = [
            [
                'Descripcion'      => 'LDL COLESTEROL',
                'EsPlantilla' => true,
                'Medida'           => 'mg%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'menorQue',
                'MaximoValorReferencial' => 140,
                'TipoCampo'        => 'number'
            ],
        ];
        $HDL_COLESTEROL                             = [
            [
                'Descripcion'      => 'HDL COLESTEROL',
                'EsPlantilla' => true,
                'Medida'           => 'mg%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 35,
                'MaximoValorReferencial' => 55,
                'TipoCampo'        => 'number'
            ],
        ];
        $TRIGLICÉRIDOS                              = [
            [
                'Descripcion'      => 'TRIGLICERIDOS',
                'EsPlantilla' => true,
                'Medida'           => 'mg%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'menorQue',
                'MaximoValorReferencial' => 150,
                'TipoCampo'        => 'number'
            ],
        ];
        $FOSFATASA_ALCALINA                         = [
            [
                'Descripcion'      => 'FOSFATASA ALCALINA',
                'EsPlantilla' => true,
                'Medida'           => 'UI',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'menorQue',
                'MaximoValorReferencial' => 180,
                'TipoCampo'        => 'number'
            ],
        ];
        $GGTP                                       = [
            [
                'Descripcion'      => 'GGTP',
                'EsPlantilla' => true,
                'Medida'           => 'U/L',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 5,
                'MaximoValorReferencial' => 58,
                'TipoCampo'        => 'number'
            ],
        ];
        $GLUCOSA                                    = [
            [
                'Descripcion'      => 'GLUCOSA',
                'EsPlantilla' => true,
                'Medida'           => 'mg%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 70,
                'MaximoValorReferencial' => 100,
                'TipoCampo'        => 'number'
            ],
        ];
        $CREATININA                                 = [
            [
                'Descripcion'      => 'CREATININA',
                'EsPlantilla' => true,
                'Medida'           => 'mg%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0.8,
                'MaximoValorReferencial' => 1.2,
                'TipoCampo'        => 'number'
            ],
        ];
        $PROTEÍNAS_TOTALES                          = [
            [
                'Descripcion'      => 'PROTEÍNAS TOTALES',
                'EsPlantilla' => true,
                'Medida'           => 'gr%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 6.2,
                'MaximoValorReferencial' => 7.9,
                'TipoCampo'        => 'number'
            ],
        ];
        $ALBÚMINA                                   = [
            [
                'Descripcion'      => 'ALBÚMINA',
                'EsPlantilla' => true,
                'Medida'           => 'gr%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 3.5,
                'MaximoValorReferencial' => 4.8,
                'TipoCampo'        => 'number'
            ],
        ];
        $GLOBULINAS                                 = [
            [
                'Descripcion'      => 'GLOBULINAS',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string'
            ],
        ];
        $TGP                                        = [
            [
                'Descripcion'      => 'TGP',
                'EsPlantilla' => true,
                'Medida'           => 'UI',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'menorQue',
                'MaximoValorReferencial' => 40,
                'TipoCampo'        => 'number'
            ],
        ];
        $TGO                                        = [
            [
                'Descripcion'      => 'TGO',
                'EsPlantilla' => true,
                'Medida'           => 'UI',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'menorQue',
                'MaximoValorReferencial' => 40,
                'TipoCampo'        => 'number'
            ],
        ];
        $UREA                                       = [
            [
                'Descripcion'      => 'UREA',
                'EsPlantilla' => true,
                'Medida'           => 'mg/dL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 10,
                'MaximoValorReferencial' => 50,
                'TipoCampo'        => 'number'
            ],
        ];
        $FACTOR_REUMATOIDE                          = [
            [
                'Descripcion'      => 'FACTOR REUMATOIDE',
                'EsPlantilla' => true,
                'Medida'           => 'IU/ml',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'menorQue',
                'MaximoValorReferencial' => 15,
                'TipoCampo'        => 'number'
            ],
        ];
        $FSH                                        = [
            [
                'Descripcion'      => 'FSH',
                'EsPlantilla' => true,
                'Medida'           => 'mlU/ml',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 1.3,
                'MaximoValorReferencial' => 138,
                'TipoCampo'        => 'number'
            ],
        ];
        $ESTRADIOL                                  = [
            [
                'Descripcion'      => 'ESTRADIOL',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
        ];
        $PROGESTERONA                               = [
            [
                'Descripcion'      => 'PROGESTERONA',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
        ];
        $LH                                         = [
            [
                'Descripcion'      => 'LH',
                'EsPlantilla' => true,
                'Medida'           => 'mlU/ml',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0.4,
                'MaximoValorReferencial' => 82,
                'TipoCampo'        => 'number'
            ],
        ];
        $TSH                                        = [
            [
                'Descripcion'      => 'TSH',
                'EsPlantilla' => true,
                'Medida'           => 'ulu/mL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0.3,
                'MaximoValorReferencial' => 4.5,
                'TipoCampo'        => 'number'
            ],
        ];
        $PROLACTINA                                 = [
            [
                'Descripcion'      => 'PROLACTICA',
                'EsPlantilla' => true,
                'Medida'           => 'ng/mL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 2.5,
                'MaximoValorReferencial' => 23,
                'TipoCampo'        => 'number'
            ],
        ];
        $ESTRIOL_LIBRE                              = [
            [
                'Descripcion'      => 'ESTRIOL LIBRE',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string'
            ],
        ];
        $CORTISOL                                   = [
            [
                'Descripcion'      => 'CORTISOL',
                'EsPlantilla' => true,
                'Medida'           => 'ug/dL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 5.2,
                'MaximoValorReferencial' => 35,
                'TipoCampo'        => 'number'
            ],
        ];
        $PEPTIDO_C                                  = [
            [
                'Descripcion'      => 'PEPTIDO C',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string'
            ],
        ];
        $ACTH                                       = [
            [
                'Descripcion'      => 'ACTH',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string'
            ],
        ];
        $T4_LIBRE                                   = [
            [
                'Descripcion'      => 'T4 LIBRE',
                'EsPlantilla' => true,
                'Medida'           => 'ng/mL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0.89,
                'MaximoValorReferencial' => 1.72,
                'TipoCampo'        => 'number'
            ],
        ];
        $TESTOSTERONA_TOTAL                         = [
            [
                'Descripcion'      => 'TESTOSTERONA TOTAL',
                'EsPlantilla' => true,
                'Medida'           => 'ng/mL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0,
                'MaximoValorReferencial' => 10.5,
                'TipoCampo'        => 'number'
            ],
        ];
        $BETA_HCG                                   = [
            [
                'Descripcion'      => 'BETA - HCG',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string'
            ],
        ];
        $DHEA                                       = [
            [
                'Descripcion'      => 'DHEA',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string'
            ],
        ];
        $TROPONINA_I                                = [
            [
                'Descripcion'      => 'TROPONINA I',
                'EsPlantilla' => true,
                'Medida'           => 'ug/L',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0,
                'MaximoValorReferencial' => 0.1,
                'TipoCampo'        => 'number'
            ],
        ];
        $VIT_V_12                                   = [
            [
                'Descripcion'      => 'VIT V 12',
                'EsPlantilla' => true,
                'Medida'           => 'pg/mL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 200,
                'MaximoValorReferencial' => 1100,
                'TipoCampo'        => 'number'
            ],
        ];
        $TG_TIROGLOBULINA                           = [
            [
                'Descripcion'      => 'TG / TIROGLOBULINA',
                'EsPlantilla' => true,
                'Medida'           => 'ng/mL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0,
                'MaximoValorReferencial' => 55,
                'TipoCampo'        => 'number'
            ],
        ];
        $CEA                                        = [
            [
                'Descripcion'      => 'CEA',
                'EsPlantilla' => true,
                'Medida'           => 'ng/mL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0,
                'MaximoValorReferencial' => 5,
                'TipoCampo'        => 'number'
            ],
        ];
        $CYFRA_21_1                                 = [
            [
                'Descripcion'      => 'CYFRA 21.1',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string'
            ],
        ];
        $CA_125                                     = [
            [
                'Descripcion'      => 'CA 125',
                'EsPlantilla' => true,
                'Medida'           => 'U/mL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0,
                'MaximoValorReferencial' => 35,
                'TipoCampo'        => 'number'
            ],
        ];

        $CA_153                                     = [
            [
                'Descripcion'      => 'CA 153',
                'EsPlantilla' => true,
                'Medida'           => 'U/mL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0,
                'MaximoValorReferencial' => 25,
                'TipoCampo'        => 'number'
            ],
        ];

        $HBsAg                                      = [
            [
                'Descripcion'      => 'HBSsAg',
                'EsPlantilla' => true,
                'EsPlantilla' => true,
                'Medida'           => '',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0.01,
                'MaximoValorReferencial' => 1,
                'TipoCampo'        => 'number'
            ],
        ];
        $ANTI_TG                                    = [
            [
                'Descripcion'      => 'ANTI - TG',
                'EsPlantilla' => true,
                'Medida'           => 'IU/mL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0,
                'MaximoValorReferencial' => 30,
                'TipoCampo'        => 'number'
            ],
        ];
        $ANTI_TPO                                   = [
            [
                'Descripcion'      => 'ANTI - TPO',
                'EsPlantilla' => true,
                'Medida'           => 'IU/mL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0,
                'MaximoValorReferencial' => 10,
                'TipoCampo'        => 'number'
            ],
        ];
        $VIH_AG_AC                                  = [
            [
                'Descripcion'      => 'VIH AG/AC',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
        ];
        $CA_199                                     = [
            [
                'Descripcion'      => 'CA 199',
                'EsPlantilla' => true,
                'Medida'           => 'U/mL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0,
                'MaximoValorReferencial' => 37,
                'TipoCampo'        => 'number'
            ],
        ];
        $ANTI_HCV                                   = [
            [
                'Descripcion'      => 'ANTI - HCV',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
        ];
        $ANTI_HBe                                   = [
            [
                'Descripcion'      => 'ANTI - HBe',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
        ];
        $PSA_LIBRE                                  = [
            [
                'Descripcion'      => 'PSA LIBRE',
                'EsPlantilla' => true,
                'Medida'           => 'ng/ml',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0,
                'MaximoValorReferencial' => 1.5,
                'TipoCampo'        => 'number'
            ],
        ];
        $PSA_TOTAL                                  = [
            [
                'Descripcion'      => 'PSA TOTAL',
                'EsPlantilla' => true,
                'Medida'           => 'ng/ml',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0,
                'MaximoValorReferencial' => 4,
                'TipoCampo'        => 'number'
            ],
        ];
        $AFP                                        = [
            [
                'Descripcion'      => 'AFP',
                'EsPlantilla' => true,
                'Medida'           => 'ng/ml',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0,
                'MaximoValorReferencial' => 6.05,
                'TipoCampo'        => 'number'
            ],
        ];
        $B2_MG                                      = [
            [
                'Descripcion'      => 'B2 MG',
                'EsPlantilla' => true,
                'Medida'           => 'mg/L',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 900,
                'MaximoValorReferencial' => 2700,
                'TipoCampo'        => 'number'
            ],
        ];
        $FERRITINA                                  = [
            [
                'Descripcion'      => 'FERRITINA',
                'EsPlantilla' => true,
                'Medida'           => 'ng/ml',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 13,
                'MaximoValorReferencial' => 350,
                'TipoCampo'        => 'number'
            ],
        ];
        $RPR_SÍFILIS                              = [
            [
                'Descripcion'      => 'RPR (SÍFILIS)',
                'EsPlantilla' => true,
                'TipoCampo'        => 'combo',
                'DatosCombo'        => $comboReactivo
            ],
        ];
        $HIV_PRUEBA_RÁPIDA                          = [
            [
                'Descripcion'      => 'HIV PRUEBA RAPIDA',
                'EsPlantilla' => true,
                'TipoCampo'        => 'combo',
                'DatosCombo'        => $comboReactivo
            ],
        ];
        $HCV_PRUEBA_RÁPIDA                          = [
            [
                'Descripcion'      => 'HVC PRUEBA RAP.',
                'EsPlantilla' => true,
                'TipoCampo'        => 'combo',
                'DatosCombo'        => $comboReactivo
            ],
        ];
        $HBsAg_PRUEBA_RÁPIDA                        = [
            [
                'Descripcion'      => 'HBsAg Prueba Rapida',
                'EsPlantilla' => true,
                'TipoCampo'        => 'combo',
                'DatosCombo'        => $comboReactivo
            ],
        ];
        $PCR_CUALITATIVO                            = [
            [
                'Descripcion'      => 'PCR CUALITATIVO',
                'EsPlantilla' => true,
                'TipoCampo'        => 'combo',
                'DatosCombo'        => $comboReactivo
            ],
        ];
        $ANTI_ESTREPTOLISINA_O__ASO                = [
            [
                'Descripcion'      => 'ANTI ESTREPTOLISINA  "O" (ASO)',
                'EsPlantilla' => true,
                'TipoCampo'        => 'combo',
                'DatosCombo'        => $comboReactivo
            ],
        ];
        $FACTOR_REUMATOIDE                          = [
            [
                'Descripcion'      => 'FACTOR REUMATOIDE',
                'EsPlantilla' => true,
                'TipoCampo'        => 'combo',
                'DatosCombo'        => $comboReactivo
            ],
        ];
        $AGLUTINACIONES_FIBRALES_PRUEBA_DE_VIDAL  = [
            [
                'Descripcion'      => 'TIFICO O',
                'EsPlantilla' => true,
                'TipoCampo'        => 'combo',
                'DatosCombo'        => $comboReactivo
            ],
            [
                'Descripcion'      => 'TIFICO H',
                'EsPlantilla' => true,
                'TipoCampo'        => 'combo',
                'DatosCombo'        => $comboReactivo
            ],
            [
                'Descripcion'      => 'PARATIFICO B',
                'EsPlantilla' => true,
                'TipoCampo'        => 'combo',
                'DatosCombo'        => $comboReactivo
            ],
            [
                'Descripcion'      => 'BRUCELLAS AB',
                'EsPlantilla' => true,
                'TipoCampo'        => 'combo',
                'DatosCombo'        => $comboReactivo
            ],

        ];

        $PSA_PRUEBA_RÁPIDA                          = [
            [
                'Descripcion'      => 'PSA PRUEBA RAPIDA',
                'EsPlantilla' => true,
                'TipoCampo'        => 'combo',
                'DatosCombo'        => $comboReactivo
            ],
        ];

        $BIOQUÍMICA = [
            /*Bioquimica*/
            [
                'Descripcion'      => 'ACIDO URICO',
                'EsPlantilla' => true,
                'Medida'           => 'mg/dl',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 1.5,
                'MaximoValorReferencial' => 7.2,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'AMILASA',
                'EsPlantilla' => true,
                'Medida'           => 'U/L',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0,
                'MaximoValorReferencial' => 137,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'LIPASA',
                'EsPlantilla' => true,
                'Medida'           => 'U/L',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 12,
                'MaximoValorReferencial' => 70,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'BILIRRUBINA TOTAL',
                'EsPlantilla' => true,
                'Medida'           => 'mg/dL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0.1,
                'MaximoValorReferencial' => 1.2,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'BILIRRUBINA DIRECTA',
                'EsPlantilla' => true,
                'Medida'           => 'mg/dL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'menorQue',
                'MaximoValorReferencial' => 0.3,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'BILIRRUBINA INDIRECTA',
                'EsPlantilla' => true,
                'Medida'           => 'mg%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0.1,
                'MaximoValorReferencial' => 0.8,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'CALCIO',
                'EsPlantilla' => true,
                'Medida'           => 'mg%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 8.5,
                'MaximoValorReferencial' => 10.5,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'COLESTEROL TOTAL',
                'EsPlantilla' => true,
                'Medida'           => 'mg%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'menorQue',
                'MaximoValorReferencial' => 200,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'COLESTEROL HDL',
                'EsPlantilla' => true,
                'Medida'           => 'mg%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 35,
                'MaximoValorReferencial' => 55,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'COLESTEROL LDL',
                'EsPlantilla' => true,
                'Medida'           => 'mg%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'menorQue',
                'MaximoValorReferencial' => 140,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'CREATININA',
                'EsPlantilla' => true,
                'Medida'           => 'mg%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 0.8,
                'MaximoValorReferencial' => 1.2,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'FOSFATASA ALCALINA',
                'EsPlantilla' => true,
                'Medida'           => 'UI',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'menorQue',
                'MaximoValorReferencial' => 180,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'GGTP',
                'EsPlantilla' => true,
                'Medida'           => 'U/L',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 5,
                'MaximoValorReferencial' => 58,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'GLUCOSA',
                'EsPlantilla' => true,
                'Medida'           => 'mg%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 70,
                'MaximoValorReferencial' => 100,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'PROTEINAS TOTALES',
                'EsPlantilla' => true,
                'Medida'           => 'gr%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 6.2,
                'MaximoValorReferencial' => 7.9,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'ALBUMINA',
                'EsPlantilla' => true,
                'Medida'           => 'gr%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 3.5,
                'MaximoValorReferencial' => 4.8,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'GLOBULINA',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string'
            ],
            [
                'Descripcion'      => 'TGP',
                'EsPlantilla' => true,
                'Medida'           => 'UI',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'menorQue',
                'MaximoValorReferencial' => 40,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'TGO',
                'EsPlantilla' => true,
                'Medida'           => 'UI',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'menorQue',
                'MaximoValorReferencial' => 40,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'R. ALB. / GLOB.',
                'EsPlantilla' => true,
                'Medida'           => 'gr%',
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'TRIGLICERIDOS',
                'EsPlantilla' => true,
                'Medida'           => 'mg%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'menorQue',
                'MaximoValorReferencial' => 150,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'TRANS GOT',
                'EsPlantilla' => true,
                'Medida'           => 'UI',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'menorQue',
                'MaximoValorReferencial' => 40,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'TRANS GPT',
                'EsPlantilla' => true,
                'Medida'           => 'gr%',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'menorQue',
                'MaximoValorReferencial' => 40,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'UREA',
                'EsPlantilla' => true,
                'Medida'           => 'mg/dL',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'rango',
                'MinimoValorReferencial' => 10,
                'MaximoValorReferencial' => 50,
                'TipoCampo'        => 'number'
            ],
            [
                'Descripcion'      => 'FACTOR REUMATOIDE',
                'EsPlantilla' => true,
                'Medida'           => 'IU/ml',
                'TieneValorReferencial'  => true,
                'TipoValorReferencial'   => 'menorQue',
                'MaximoValorReferencial' => 15,
                'TipoCampo'        => 'number'
            ],
        ];



        $color = ['TRANSPARENTE', 'AMARILLO', 'MEDICAMENTOSO', 'ROSADO', 'ROJO', 'CASTAÑO', 'AMARILLO VERDOSO'];
        $aspecto = ['NORNAL', 'LIG. TURBIO', 'TURBIO', 'LECHOSO'];
        $reaccionPH = ['ACIDO: 4.5-6.5', 'NEUTRO: 7', 'ALCALINO: 7.5-14'];
        $densidad = ['1.000', '1.005', '1.010', '1.015', '1.020', '1.025', '1.030'];
        $leucocitos = ['NEGATIVO', 'CA 25(+)', 'CA 75(++)', 'CA 500(+++)'];

        $URIANALISIS = [
            /*URIANALISIS*/
            [
                'Descripcion'      => 'COLOR',
                'EsPlantilla' => true,
                'TipoCampo'        => 'combo',
                'DatosCombo'        => $color
            ],
            [
                'Descripcion'      => 'ASPECTO',
                'EsPlantilla' => true,
                'TipoCampo'        => 'combo',
                'DatosCombo'        => $aspecto
            ],
            [
                'Descripcion'      => 'REACCIÓN',
                'EsPlantilla' => true,
                'TipoCampo'        => 'combo',
                'DatosCombo'        => $reaccionPH
            ],
            [
                'Descripcion'      => 'DENSIDAD',
                'EsPlantilla' => true,
                'TipoCampo'        => 'combo',
                'DatosCombo'        => $densidad
            ],
            [
                'Descripcion'      => 'C. CETONICOS',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string'
            ],
            [
                'Descripcion'      => 'AC. ASCORBIC',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string'
            ],
            [
                'Descripcion'      => 'BILLIRRUBINA',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string'
            ],
            [
                'Descripcion'      => 'UROBILINA',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string'
            ],
            [
                'Descripcion'      => 'NITRITOS',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string'
            ],
            [
                'Descripcion'      => 'SANGRE',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string'
            ],
            [
                'Descripcion'      => 'CEL EPITELIA',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string'
            ],
            [
                'Descripcion'      => 'LEUCOCITOS',
                'EsPlantilla' => true,
                'TipoCampo'        => 'combo',
                'DatosCombo'        => $leucocitos
            ],
            [
                'Descripcion'      => 'HEMATIES',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'CRISTALES',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'CILINDROS',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'PIOCITOS',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'GERMENES',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'OTROS',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
        ];
        $PARASITOLOGÍA = [
            /**PARASITOLOGIA */
            [
                'Descripcion'      => 'GOTA GRUESA',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'BARTONELA',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'LEISHMANIA',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'HECES 1M',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'HECES 2M',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'HECES 3M',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'THEVENON',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'RX INFLAMAT',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'PH',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'BENEDICT',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'GRAHAM',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
        ];

        $MICROBIOLOGÍA = [
            /** MICROBIOLOGÍA */
            [
                'Descripcion'      => 'INV BAAR',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => '1° MUESTRA',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => '2° MUESTRA',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => '3° MUESTRA',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'COLORACIÓN GRAM',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'RESULTADO',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'SECRECIÓN',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'DIRECTO',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'KOH',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'REACC AMIN',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'GRAM',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'PH',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
        ];
        $CULTIVO_ANTIBIOGRAMA = [
            [
                'Descripcion'      => 'MUESTRA',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'COLORACIÓN GRAM',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'BACTERIA AISLADA',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
            [
                'Descripcion'      => 'RTO DE COLONIAS',
                'EsPlantilla' => true,
                'TipoCampo'        => 'string',
            ],
        ];
        $ANTIBIOGRAMA = [
            [
                'Descripcion'      => 'SENSIBLE',
                'EsPlantilla' => true,
                'TipoCampo'        => 'text',
            ],
            [
                'Descripcion'      => 'MED SENSIBLE',
                'EsPlantilla' => true,
                'TipoCampo'        => 'text',
            ],
            [
                'Descripcion'      => 'RESISTENTE',
                'EsPlantilla' => true,
                'TipoCampo'        => 'text',
            ],
        ];

        foreach ($examenes as $value) {
            $examen = ExamenPlantilla::create($value);
            foreach (${$value['Descripcion']} as $key => $value) {
                $examen->pruebas()->create($value);
            }
        };
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('ExamenPlantillaPrueba');
        Schema::enableForeignKeyConstraints();
    }
}
