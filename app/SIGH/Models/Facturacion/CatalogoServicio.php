<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;
use Modules\Facturacion\Models\CatalogoServicioGrupo;
use Modules\Facturacion\Models\CatalogoServicioSubGrupo;
use Modules\Facturacion\Models\TipoFinanciamiento;
use Modules\His\Models\ActividadHis;
use Modules\His\Models\HisTipoActividad;

class CatalogoServicio extends ModelSIGH {

    protected $table = 'SIGH.dbo.FactCatalogoServicios';

    protected $primaryKey = 'IdProducto';

    const ES_INSUMO = 0;

    const ES_CPT = 1;

    protected $fillable = [
        'Codigo',
        'Nombre',
        'IdServicioGrupo',
        'IdServicioSubGrupo',
        'IdServicioSeccion',
        'IdServicioSubSeccion',
        'IdPartida',
        'IdCentroCosto',
        'CodMINSA',
        'CodMINSAnoActualiza',
        'EsCPT',
        'idOpcs',
        'NombreMINSA',
        'idEstado',
        'codigoSIS',
        'NoCubreSIS',

        // (new)
        'CodigoCpt',
        'IdTipoActividad',
        'CodigoHis',
        'IdTipoModalidadRis',
    ];

    protected $casts = [
        'IdServicioGrupo' => 'integer',
        'IdServicioSubGrupo' => 'integer',
        'IdServicioSeccion' => 'integer',
        'IdServicioSubSeccion' => 'integer',
        'IdPartida' => 'integer',
        'IdCentroCosto' => 'integer',
        'idOpcs' => 'integer',
        'idEstado' => 'integer',
        'CodMINSAnoActualiza' => 'boolean',
        'NoCubreSIS' => 'boolean',
        'EsCPT' => 'integer',
        'IdTipoActividad' => 'integer',
        'IdTipoModalidadRis' => 'integer',
    ];

    public $appends = [
        'Nombre',
        'NombreMINSA',
    ];

    public function getCodigoNombreAttribute()
    {
        return $this->attributes['Codigo'] . ' - ' . $this->attributes['Nombre'];
    }

    public function getTextAttribute()
    {
        return "({$this->Codigo}) {$this->Nombre}";
    }

    public function grupo()
    {
        return $this->belongsTo(CatalogoServicioGrupo::class, 'IdServicioGrupo', 'IdServicioGrupo')->withDefault();
    }

    public function subGrupo()
    {
        return $this->belongsTo(CatalogoServicioSubGrupo::class, 'IdServicioSubGrupo', 'IdServicioSubGrupo')->withDefault();
    }

    public function financiamientos()
    {
        return $this->hasMany(CatalogoServicioHosp::class, 'IdProducto', 'IdProducto');
    }

    public function precios()
    {
        return $this->hasMany(CatalogoServicioHosp::class, 'IdProducto', 'IdProducto');
    }

    public function puntos()
    {
        return $this->hasMany(CatalogoServicioPto::class, 'idProducto', 'IdProducto');
    }

    public function puntosCargaPivot()
    {
        return $this->hasMany(CatalogoServicioPto::class, 'idProducto');
    }

    public function tipoActividad()
    {
        return $this->belongsTo(HisTipoActividad::class, 'IdTipoActividad', 'Id')->withDefault();
    }

    public function actividadHis()
    {
        return $this->hasOne(ActividadHis::class, 'Codigo', 'CodigoHis');
    }

    public function tiposFinanciamiento()
    {
        return $this->belongsToMany(TipoFinanciamiento::class, 'FactCatalogoServiciosHosp', 'IdProducto', 'IdTipoFinanciamiento')
            // ->using(CatalogoBienInsumoHosp::class)
            // ->withPivot([
            //     'PrecioUnitario',
            //     'Activo',
            // ])
            ;
    }
    // return $this->belongsToMany(PuntoCarga::class, 'FactCatalogoServiciosPtos', 'idProducto', 'IdPuntoCarga');
    public function puntosCarga()
    {
        return $this->belongsToMany(
            PuntoCarga::class,
            'FactCatalogoServiciosPtos',
            'idProducto', 'idPuntoCarga',
            'IdProducto', 'IdPuntoCarga'
        );
    }

    public function getNombreAttribute()
    {
        return trim($this->attributes['Nombre']?? "");
    }

    public function getNombreMINSAAttribute()
    {
        return trim($this->attributes['NombreMINSA']?? "");
    }

    public function scopeCatalogo($query, $IdPuntoCarga, $IdFuenteFiananciamiento=0)
    {
        $query->where('idEstado', '<>', 0)
        ->where('EsCPT', 1)
        ->whereHas('puntos', function($query) use($IdPuntoCarga) {
            return $query->where('idPuntoCarga', $IdPuntoCarga);
        })
        ->with(['puntos' => function($query) use($IdPuntoCarga) {
            return $query->where('idPuntoCarga', $IdPuntoCarga);
        }]);

        if($IdFuenteFiananciamiento==0){ // COMO SI FUERA SIS -  sis
            $query->whereHas('precios', function($query){
                return $query->where('IdTipoFinanciamiento', 2)
                    ->where(function($query){
                        return $query->where('PrecioUnitario', '>', 0)
                            ->orWhere('SeUsaSinPrecio', '<>', 0);
                    });
            })
            ->with(['precios' => function($query){
                return $query->where('IdTipoFinanciamiento', 2)
                    ->where(function($query){
                        return $query->where('PrecioUnitario', '>', 0)
                            ->orWhere('SeUsaSinPrecio', '<>', 0);
                    });
            }]);
        }else if($IdFuenteFiananciamiento==3) {   // SIS - sis
            $query->whereHas('precios', function($query){
                return $query->where('IdTipoFinanciamiento', 2)
                    ->where(function($query){
                        return $query->where('PrecioUnitario', '>', 0)
                            ->orWhere('SeUsaSinPrecio', '<>', 0);
                    });
            })
            ->with(['precios' => function($query){
                return $query->where('IdTipoFinanciamiento', 2)
                    ->where(function($query){
                        return $query->where('PrecioUnitario', '>', 0)
                            ->orWhere('SeUsaSinPrecio', '<>', 0);
                    });
            }]);
        }else if($IdFuenteFiananciamiento==4) { // SOAT - seguros la positiva
            $query->whereHas('precios', function($query){
                return $query->where('IdTipoFinanciamiento', 19);
            })
            ->with(['precios' => function($query){
                return $query->where('IdTipoFinanciamiento', 19);
            }]);
        }else { // OTROS (particular, etc...) OTROS - particular
            $query->whereHas('precios', function($query){
                return $query->where('IdTipoFinanciamiento', 1);
            })
            ->with(['precios' => function($query){
                return $query->where('IdTipoFinanciamiento', 1);
            }]);
        }

        return $query;


    }

    public static function buscarProcedimientos($IdPuntoCarga, $IdFuenteFiananciamiento=0, $IdProductos=null, $search=null)
    {

        $query = CatalogoServicio::where('idEstado', '<>', 0)
            ->where('EsCPT', 1)
            ->when($search, function($query) use($search){
                return $query->where('Nombre', 'like', "%$search%");
            })
            ->whereHas('puntos', function($query) use($IdPuntoCarga) {
                return $query->where('idPuntoCarga', $IdPuntoCarga);
            })
            ->with(['puntos' => function($query) use($IdPuntoCarga) {
                return $query->where('idPuntoCarga', $IdPuntoCarga);
            }]);

        if($IdProductos) $query->whereIn('IdProducto', $IdProductos);

        if($IdFuenteFiananciamiento==0){ // COMO SI FUERA SIS -  sis
            $query->whereHas('precios', function($query){
                return $query->where('IdTipoFinanciamiento', 2)
                    ->where(function($query){
                        return $query->where('PrecioUnitario', '>', 0)
                            ->orWhere('SeUsaSinPrecio', '<>', 0);
                    });
            })
            ->with(['precios' => function($query){
                return $query->where('IdTipoFinanciamiento', 2)
                    ->where(function($query){
                        return $query->where('PrecioUnitario', '>', 0)
                            ->orWhere('SeUsaSinPrecio', '<>', 0);
                    });
            }]);
        }else if($IdFuenteFiananciamiento==3) {   // SIS - sis
            $query->whereHas('precios', function($query){
                return $query->where('IdTipoFinanciamiento', 2)
                    ->where(function($query){
                        return $query->where('PrecioUnitario', '>', 0)
                            ->orWhere('SeUsaSinPrecio', '<>', 0);
                    });
            })
            ->with(['precios' => function($query){
                return $query->where('IdTipoFinanciamiento', 2)
                    ->where(function($query){
                        return $query->where('PrecioUnitario', '>', 0)
                            ->orWhere('SeUsaSinPrecio', '<>', 0);
                    });
            }]);
        }else if($IdFuenteFiananciamiento==4) { // SOAT - seguros la positiva
            $query->whereHas('precios', function($query){
                return $query->where('IdTipoFinanciamiento', 19);
            })
            ->with(['precios' => function($query){
                return $query->where('IdTipoFinanciamiento', 19);
            }]);
        }else { // OTROS (particular, etc...) OTROS - particular
            $query->whereHas('precios', function($query){
                return $query->where('IdTipoFinanciamiento', 1);
            })
            ->with(['precios' => function($query){
                return $query->where('IdTipoFinanciamiento', 1);
            }]);
        }

        $data = $query->orderBy('Nombre')->get();

        return $data;
    }

    public function catalogoServiciosHosp(){
        return $this->hasMany(CatalogoServicioHosp::class, 'IdProducto', 'IdProducto');
    }

    public static function buscarProcedimientosV2($IdPuntoCarga, $IdFuenteFiananciamiento=0, $search=null)
    {
        $query = CatalogoServicio::where('idEstado', '<>', 0)
            ->where('EsCPT', 1)
            ->whereHas('puntos', function($query) use($IdPuntoCarga) {
                return $query->where('idPuntoCarga', $IdPuntoCarga);
            })
            ->with(['puntos' => function($query) use($IdPuntoCarga) {
                return $query->where('idPuntoCarga', $IdPuntoCarga);
            }]);

        if($IdFuenteFiananciamiento==0){ // COMO SI FUERA SIS -  sis
            $query->whereHas('precios', function($query){
                return $query->where('IdTipoFinanciamiento', 2)
                    ->where(function($query){
                        return $query->where('PrecioUnitario', '>', 0)
                            ->orWhere('SeUsaSinPrecio', '<>', 0);
                    });
            })
            ->with(['precios' => function($query){
                return $query->where('IdTipoFinanciamiento', 2)
                    ->where(function($query){
                        return $query->where('PrecioUnitario', '>', 0)
                            ->orWhere('SeUsaSinPrecio', '<>', 0);
                    });
            }]);
        }else if($IdFuenteFiananciamiento==3) {   // SIS - sis
            $query->whereHas('precios', function($query){
                return $query->where('IdTipoFinanciamiento', 2)
                    ->where(function($query){
                        return $query->where('PrecioUnitario', '>', 0)
                            ->orWhere('SeUsaSinPrecio', '<>', 0);
                    });
            })
            ->with(['precios' => function($query){
                return $query->where('IdTipoFinanciamiento', 2)
                    ->where(function($query){
                        return $query->where('PrecioUnitario', '>', 0)
                            ->orWhere('SeUsaSinPrecio', '<>', 0);
                    });
            }]);
        }else if($IdFuenteFiananciamiento==4) { // SOAT - seguros la positiva
            $query->whereHas('precios', function($query){
                return $query->where('IdTipoFinanciamiento', 19);
            })
            ->with(['precios' => function($query){
                return $query->where('IdTipoFinanciamiento', 19);
            }]);
        }else { // OTROS (particular, etc...) OTROS - particular
            $query->whereHas('precios', function($query){
                return $query->where('IdTipoFinanciamiento', 1);
            })
            ->with(['precios' => function($query){
                return $query->where('IdTipoFinanciamiento', 1);
            }]);
        }

        $data = $query->orderBy('Nombre')->get();

        return $data;
    }

    public function saveData($request)
    {
        $this->Codigo = $request->Codigo;
        $this->Nombre = $request->Nombre;
        $this->IdServicioGrupo = $request->IdServicioGrupo;
        $this->IdServicioSubGrupo = $request->IdServicioSubGrupo;
        $this->IdServicioSeccion = $request->IdServicioSeccion;
        $this->IdServicioSubSeccion = $request->IdServicioSubSeccion;
        $this->IdPartida = $request->IdPartida;
        $this->IdCentroCosto = $request->IdCentroCosto;
        // $this->CodMINSA = $request->CodMinsa;
        // $this->CodMINSAnoActualiza = $request->CodMinsaNoActualiza;
        $this->EsCPT = $request->EsCpt;
        // $this->idOpcs = $request->IdOpcs;
        $this->NombreMINSA = $request->NombreMinsa;
        $this->idEstado = $request->IdEstado;
        $this->codigoSIS = $request->CodigoSis;
        // $this->NoCubreSIS = $request->NoCubreSis;
        // $this->CodigoCpt = $request->CodigoCpt;
        $this->IdTipoActividad = $request->IdTipoActividad;
        $this->CodigoHis = $request->CodigoHis;
        $this->IdTipoModalidadRis = $request->IdTipoModalidadRis;
        $this->save();

        $this->savePrecios($request->Precios);

        $this->savePuntos($request->Puntos);
        // dd('catalogoServicio', $this->load(['Precios', 'Puntos'])->toArray());
        return $this;
    }


    public function savePrecios($data)
    {
        $data = collect($data)->filter(function($row){
            $precio = trim($row['PrecioUnitario']);
            return $precio != '';
        });

        $data = $data->mapWithKeys(function($row){
            return [
                $row['IdTipoFinanciamiento'] => [
                    'PrecioUnitario' => $row['PrecioUnitario'],
                    'Activo' => true,
                    'SeUsaSinPrecio' => $row['PrecioUnitario']==0
                ]
            ];
        })->toArray();

        $x = $this->tiposFinanciamiento()->sync($data);
    }

    public function savePuntos($data)
    {
        $data = collect($data);

        $data = $data->mapWithKeys(function($row){

            return [
                $row['IdPuntoCarga'] => [
                    'EsPreventa' => $row['EsPreVenta']?? false,
                ]
            ];
        })->toArray();

        $x = $this->puntosCarga()->sync($data);
    }

    public function deleteData()
    {
        $this->tiposFinanciamiento()->detach();
        $this->puntosCarga()->detach();
        $this->delete();
        return true;
    }
}
