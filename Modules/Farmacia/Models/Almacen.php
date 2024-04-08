<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\TipoSubsector;

/*El servio es un alias vinculado a la tabla especialidades */

class Almacen  extends ModelSIGH
{
    protected $table = 'farmAlmacen';
    protected $primaryKey = 'idAlmacen';

    protected $fillable = [
        'descripcion',
        'idTipoLocales',
        'idTipoSuministro',
        'idEstado',
        'codigoSISMED',
        'regenerarDias',
        'regenerarHora',
        'regenerarEstado',
    ];
    protected $casts = [
        'idAlmacen' => 'integer',
        'idEstado' => 'boolean',
        // 'regenerarDias' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idAlmacen,
                'text'  => $item->descripcion,
                'TipoAlmacen'   => $item->idTipoLocales,
                'TipoSuministro' => $item->idTipoSuministro,
            ];
        });
    }

    public function tipoLocal()
    {
        return $this->belongsTo(TipoLocal::class, 'idTipoLocales', 'idTipoLocal')->withDefault();
    }

    public function tipoSuministro()
    {
        return $this->belongsTo(TipoSuministro::class, 'idTipoSuministro', 'idTipoSuministro')->withDefault();
    }

    public function getRegenerarEstadoAttribute($value)
    {
        return trim($value);
    }

    public function getRegenerarDiasAttribute($value)
    {
        return trim($value);
    }

    public function saveData($request)
    {
        $this->descripcion = $request->descripcion;
        $this->save();
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}
