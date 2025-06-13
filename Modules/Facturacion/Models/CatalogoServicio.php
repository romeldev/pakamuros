<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;
use Modules\His\Models\ActividadHis;
use Modules\His\Models\HisTipoActividad;

class CatalogoServicio extends ModelSIGH
{

    protected $table = 'FactCatalogoServicios';

    protected $primaryKey = 'IdProducto';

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
        'CodigoHis'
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
        'IdTipoActividad' => 'integer',
    ];

    public $appends = [
        'Nombre',
        'NombreMINSA',
    ];

    public function getCodigoNombreAttribute()
    {
        if (!$this->exists) return null;
        return $this->attributes['Codigo'] . ' - ' . $this->attributes['Nombre'];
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

    public function getNombreAttribute()
    {
        if (!$this->exists) return null;
        return trim($this->attributes['Nombre']);
    }

    public function getNombreMINSAAttribute()
    {
        if (!$this->exists) return null;
        return trim($this->attributes['NombreMINSA']);
    }

    public function tipoActividad()
    {
        return $this->belongsTo(HisTipoActividad::class, 'IdTipoActividad', 'Id')->withDefault();
    }

    public function actividadHis()
    {
        return $this->hasOne(ActividadHis::class, 'Codigo', 'CodigoHis');
    }

    public function scopeCatalogo($query, $IdPuntoCarga, $IdFuenteFiananciamiento=0)
    {
        $query->where('idEstado', '<>', 0)
            ->where('EsCPT', 1)
            ->whereHas('puntos', function ($query) use ($IdPuntoCarga) {
                return $query->where('idPuntoCarga', $IdPuntoCarga);
            })
            ->with(['puntos' => function ($query) use ($IdPuntoCarga) {
                return $query->where('idPuntoCarga', $IdPuntoCarga);
            }]);

        if ($IdFuenteFiananciamiento == 0) { // COMO SI FUERA SIS -  sis
            $query->whereHas('precios', function ($query) {
                return $query->where('IdTipoFinanciamiento', 2)
                    ->where(function ($query) {
                        return $query->where('PrecioUnitario', '>', 0)
                            ->orWhere('SeUsaSinPrecio', '<>', 0);
                    });
            })
                ->with(['precios' => function ($query) {
                    return $query->where('IdTipoFinanciamiento', 2)
                        ->where(function ($query) {
                            return $query->where('PrecioUnitario', '>', 0)
                                ->orWhere('SeUsaSinPrecio', '<>', 0);
                        });
                }]);
        } else if ($IdFuenteFiananciamiento == 3) {   // SIS - sis
            $query->whereHas('precios', function ($query) {
                return $query->where('IdTipoFinanciamiento', 2)
                    ->where(function ($query) {
                        return $query->where('PrecioUnitario', '>', 0)
                            ->orWhere('SeUsaSinPrecio', '<>', 0);
                    });
            })
                ->with(['precios' => function ($query) {
                    return $query->where('IdTipoFinanciamiento', 2)
                        ->where(function ($query) {
                            return $query->where('PrecioUnitario', '>', 0)
                                ->orWhere('SeUsaSinPrecio', '<>', 0);
                        });
                }]);
        } else if ($IdFuenteFiananciamiento == 4) { // SOAT - seguros la positiva
            $query->whereHas('precios', function ($query) {
                return $query->where('IdTipoFinanciamiento', 19);
            })
                ->with(['precios' => function ($query) {
                    return $query->where('IdTipoFinanciamiento', 19);
                }]);
        } else { // OTROS (particular, etc...) OTROS - particular
            $query->whereHas('precios', function ($query) {
                return $query->where('IdTipoFinanciamiento', 1);
            })
                ->with(['precios' => function ($query) {
                    return $query->where('IdTipoFinanciamiento', 1);
                }]);
        }

        return $query;
    }

    public static function buscarProcedimientos($IdPuntoCarga, $IdFuenteFiananciamiento = 0, $IdProductos = null, $search = null)
    {

        $query = CatalogoServicio::where('idEstado', '<>', 0)
            ->where('EsCPT', 1)
            ->when($search, function ($query) use ($search) {
                return $query->where('Nombre', 'like', "%$search%");
            })
            ->whereHas('puntos', function ($query) use ($IdPuntoCarga) {
                return $query->where('idPuntoCarga', $IdPuntoCarga);
            })
            ->with(['puntos' => function ($query) use ($IdPuntoCarga) {
                return $query->where('idPuntoCarga', $IdPuntoCarga);
            }]);

        if ($IdProductos) $query->whereIn('IdProducto', $IdProductos);

        if ($IdFuenteFiananciamiento == 0) { // COMO SI FUERA SIS -  sis
            $query->whereHas('precios', function ($query) {
                return $query->where('IdTipoFinanciamiento', 2)
                    ->where(function ($query) {
                        return $query->where('PrecioUnitario', '>', 0)
                            ->orWhere('SeUsaSinPrecio', '<>', 0);
                    });
            })
                ->with(['precios' => function ($query) {
                    return $query->where('IdTipoFinanciamiento', 2)
                        ->where(function ($query) {
                            return $query->where('PrecioUnitario', '>', 0)
                                ->orWhere('SeUsaSinPrecio', '<>', 0);
                        });
                }]);
        } else if ($IdFuenteFiananciamiento == 3) {   // SIS - sis
            $query->whereHas('precios', function ($query) {
                return $query->where('IdTipoFinanciamiento', 2)
                    ->where(function ($query) {
                        return $query->where('PrecioUnitario', '>', 0)
                            ->orWhere('SeUsaSinPrecio', '<>', 0);
                    });
            })
                ->with(['precios' => function ($query) {
                    return $query->where('IdTipoFinanciamiento', 2)
                        ->where(function ($query) {
                            return $query->where('PrecioUnitario', '>', 0)
                                ->orWhere('SeUsaSinPrecio', '<>', 0);
                        });
                }]);
        } else if ($IdFuenteFiananciamiento == 4) { // SOAT - seguros la positiva
            $query->whereHas('precios', function ($query) {
                return $query->where('IdTipoFinanciamiento', 19);
            })
                ->with(['precios' => function ($query) {
                    return $query->where('IdTipoFinanciamiento', 19);
                }]);
        } else { // OTROS (particular, etc...) OTROS - particular
            $query->whereHas('precios', function ($query) {
                return $query->where('IdTipoFinanciamiento', 1);
            })
                ->with(['precios' => function ($query) {
                    return $query->where('IdTipoFinanciamiento', 1);
                }]);
        }

        $data = $query->orderBy('Nombre')->get();

        return $data;
    }

    public function catalogoServiciosHosp()
    {
        return $this->hasMany(CatalogoServicioHosp::class, 'IdProducto', 'IdProducto');
    }

    public static function buscarProcedimientosV2($IdPuntoCarga, $IdFuenteFiananciamiento = 0, $search = null)
    {
        $query = CatalogoServicio::where('idEstado', '<>', 0)
            ->where('EsCPT', 1)
            ->whereHas('puntos', function ($query) use ($IdPuntoCarga) {
                return $query->where('idPuntoCarga', $IdPuntoCarga);
            })
            ->with(['puntos' => function ($query) use ($IdPuntoCarga) {
                return $query->where('idPuntoCarga', $IdPuntoCarga);
            }]);

        if ($IdFuenteFiananciamiento == 0) { // COMO SI FUERA SIS -  sis
            $query->whereHas('precios', function ($query) {
                return $query->where('IdTipoFinanciamiento', 2)
                    ->where(function ($query) {
                        return $query->where('PrecioUnitario', '>', 0)
                            ->orWhere('SeUsaSinPrecio', '<>', 0);
                    });
            })
                ->with(['precios' => function ($query) {
                    return $query->where('IdTipoFinanciamiento', 2)
                        ->where(function ($query) {
                            return $query->where('PrecioUnitario', '>', 0)
                                ->orWhere('SeUsaSinPrecio', '<>', 0);
                        });
                }]);
        } else if ($IdFuenteFiananciamiento == 3) {   // SIS - sis
            $query->whereHas('precios', function ($query) {
                return $query->where('IdTipoFinanciamiento', 2)
                    ->where(function ($query) {
                        return $query->where('PrecioUnitario', '>', 0)
                            ->orWhere('SeUsaSinPrecio', '<>', 0);
                    });
            })
                ->with(['precios' => function ($query) {
                    return $query->where('IdTipoFinanciamiento', 2)
                        ->where(function ($query) {
                            return $query->where('PrecioUnitario', '>', 0)
                                ->orWhere('SeUsaSinPrecio', '<>', 0);
                        });
                }]);
        } else if ($IdFuenteFiananciamiento == 4) { // SOAT - seguros la positiva
            $query->whereHas('precios', function ($query) {
                return $query->where('IdTipoFinanciamiento', 19);
            })
                ->with(['precios' => function ($query) {
                    return $query->where('IdTipoFinanciamiento', 19);
                }]);
        } else { // OTROS (particular, etc...) OTROS - particular
            $query->whereHas('precios', function ($query) {
                return $query->where('IdTipoFinanciamiento', 1);
            })
                ->with(['precios' => function ($query) {
                    return $query->where('IdTipoFinanciamiento', 1);
                }]);
        }

        $data = $query->orderBy('Nombre')->get();

        return $data;
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdProducto,
                'text'  => $item->Nombre,
            ];
        });
    }
}
