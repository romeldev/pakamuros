<?php
namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\FarmAlmacen;
use App\SIGH\Models\Common\TipoFinanciamiento;
use App\SIGH\Models\Facturacion\PuntoCarga;
use App\SIGH\Models\Maestra\AreaTramitaSeguro;
use App\SIGH\Models\Maestra\Especialidad;

class EmpleadoLugarTrabajo extends ModelSIGH {

    protected $table = "EmpleadosLugarDeTrabajo";

    protected $primaryKey = null;

    public $incrementing = false;

    const AREA_ALMACEN_FARMACIA = 1;
    const AREA_IMAGENOLOGIA = 2;
    const AREA_LABORATORIO = 3;
    const AREA_SEGUROS = 4;
    const AREA_CONSULTA_EXTERNA = 5;
    const AREA_HOSPITALIZACION = 6;
    const AREA_EMERGENCIA_OBSERVACION = 7;
    const AREA_EMERGENCIA_CONSULTORIOS = 8;
    const AREA_TRAMITE_SEGUROS = 9;


    protected $fillable = [
        'idEmpleado',
        'idLaboraArea',
        'idLaboraSubArea',
    ];

    protected $casts  = [
        'idEmpleado' => 'integer',
        'idLaboraArea' => 'integer',
        'idLaboraSubArea' => 'integer',
    ];

    public static function areas()
    {
        return collect([
            (object) [ 'IdArea' => self::AREA_ALMACEN_FARMACIA, 'Descripcion' => 'Almacen o Farmacia' ],

            (object) [ 'IdArea' => self::AREA_IMAGENOLOGIA, 'Descripcion' => 'Imagenologia' ],
            (object) [ 'IdArea' => self::AREA_LABORATORIO, 'Descripcion' => 'Laboratorio' ],

            (object) [ 'IdArea' => self::AREA_SEGUROS, 'Descripcion' => 'Seguros' ],

            (object) [ 'IdArea' => self::AREA_CONSULTA_EXTERNA, 'Descripcion' => 'Especialidades de Consulta Externa' ],
            (object) [ 'IdArea' => self::AREA_HOSPITALIZACION, 'Descripcion' => 'Especialidades de Hospitalizacion' ],
            (object) [ 'IdArea' => self::AREA_EMERGENCIA_OBSERVACION, 'Descripcion' => 'Especialidades de Emergencia - Observacion' ],
            (object) [ 'IdArea' => self::AREA_EMERGENCIA_CONSULTORIOS, 'Descripcion' => 'Especialidades de Emergencia - Consultorios' ],

            (object) [ 'IdArea' => self::AREA_TRAMITE_SEGUROS, 'Descripcion' => 'Area Tramita seguros' ],
        ])->sortBy('Descripcion')->values();
    }

    public function getAreaAttribute()
    {
        return self::areas()->firstWhere('IdArea', $this->idLaboraArea)?? (object) [];
    }

    public function getSubAreaAttribute() {
        $descripcion = 'none';

        if( $this->idLaboraArea == self::AREA_ALMACEN_FARMACIA) {
            $almacen = FarmAlmacen::find($this->idLaboraSubArea);
            if($almacen) {
                $descripcion = $almacen->descripcion;
            }
        }

        if( in_array($this->idLaboraArea, [self::AREA_IMAGENOLOGIA, self::AREA_LABORATORIO])) {
            $puntoCarga = PuntoCarga::find($this->idLaboraSubArea);
            if($puntoCarga) {
                $descripcion = $puntoCarga->Descripcion;
            }
        }

        if( $this->idLaboraArea == self::AREA_SEGUROS) {
            $tipoFinanciamiento = TipoFinanciamiento::find($this->idLaboraSubArea);
            if($tipoFinanciamiento) {
                $descripcion = $tipoFinanciamiento->Descripcion;
            }
        }

        if( in_array($this->idLaboraArea, [self::AREA_CONSULTA_EXTERNA, self::AREA_HOSPITALIZACION, self::AREA_EMERGENCIA_OBSERVACION, self::AREA_EMERGENCIA_CONSULTORIOS])) {
            $especialidad = Especialidad::find($this->idLaboraSubArea);
            if($especialidad) {
                $descripcion = $especialidad->Nombre;
            }
        }

        if( $this->idLaboraArea == self::AREA_TRAMITE_SEGUROS) {
            $areaTramitaSeguro = AreaTramitaSeguro::find($this->idLaboraSubArea);
            if($areaTramitaSeguro) {
                $descripcion = $areaTramitaSeguro->Descripcion;
            }
        }

        return (object) [
            'IdSubArea' => $this->idLaboraSubArea,
            'Descripcion' => $descripcion,
        ];
    }

    public static function buscarLugaresTrabajo($idArea)
    {
        $items = [];

        if( $idArea == self::AREA_ALMACEN_FARMACIA) {
            $items = FarmAlmacen::where('idTipoLocales', '<>', 'X')->where('idEstado', 1)->orderBy('descripcion')->get()->map(function($item){
                return [
                    'IdSubArea' => $item->idAlmacen,
                    'Descripcion' => $item->descripcion,
                ];
            });
        }

        if( in_array($idArea, [self::AREA_IMAGENOLOGIA, self::AREA_LABORATORIO])) {
            $items = PuntoCarga::where('TipoPunto', 'I')->orderBy('Descripcion')->get()->map(function($item){
                return [
                    'IdSubArea' => $item->IdPuntoCarga,
                    'Descripcion' => $item->Descripcion,
                ];
            });
        }

        if( $idArea == self::AREA_SEGUROS) {
            $items = TipoFinanciamiento::where('esOficina', 1)->orderBy('Descripcion')->get()->map(function($item){
                return [
                    'IdSubArea' => $item->IdTipoFinanciamiento,
                    'Descripcion' => $item->Descripcion,
                ];
            });
        }

        if( in_array($idArea, [self::AREA_CONSULTA_EXTERNA, self::AREA_HOSPITALIZACION, self::AREA_EMERGENCIA_OBSERVACION, self::AREA_EMERGENCIA_CONSULTORIOS])) {

            $idTipoServicio = $idArea==self::AREA_CONSULTA_EXTERNA? 1
                : ($idArea==self::AREA_EMERGENCIA_CONSULTORIOS? 2
                    : ($idArea==self::AREA_HOSPITALIZACION? 3
                        : ($idArea==self::AREA_EMERGENCIA_OBSERVACION? 4
                            : 0
                        )
                    )
                );


            $items = Especialidad::whereHas('servicios', function($q) use($idTipoServicio) {
                $q->where('IdTipoServicio', $idTipoServicio);
            })->orderBy('Nombre')->get()->map(function($item){
                return [
                    'IdSubArea' => $item->IdEspecialidad,
                    'Descripcion' => $item->Nombre,
                ];
            });
        }

        if( $idArea == self::AREA_TRAMITE_SEGUROS) {
            $items = AreaTramitaSeguro::orderBy('Descripcion')->get()->map(function($item){
                return [
                    'IdSubArea' => $item->idAreaTramitaSeguros,
                    'Descripcion' => $item->Descripcion,
                ];
            });
        }

        return $items;
    }
}
