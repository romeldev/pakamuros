<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;

/*El servio es un alias vinculado a la tabla especialidades */

class Almacen  extends ModelSIGH
{
    protected $table = 'SIGH.dbo.farmAlmacen';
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
        'esFarmacia',
    ];
    protected $casts = [
        'idAlmacen' => 'integer',
        'idEstado' => 'boolean',
        'esFarmacia' => 'boolean',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('descripcion')->get()->transform(function ($item) {
            return [
                'value' => $item->idAlmacen,
                'text'  => $item->descripcion,
                'TipoAlmacen'   => $item->idTipoLocales,
                'TipoSuministro' => $item->idTipoSuministro,
                'esFarmacia'    => $item->esFarmacia,
            ];
        });
    }

    public function hConfig()
    {
        return $this->hasOne(HFarmaciaConfig::class, 'valorInt', 'idAlmacen')
            ->where('tipo', 'int')
            ->withDefault();
    }

    public function tipoLocal()
    {
        return $this->belongsTo(TipoLocal::class, 'idTipoLocales', 'idTipoLocal')->withDefault();
    }

    public function tipoSuministro()
    {
        return $this->belongsTo(TipoSuministro::class, 'idTipoSuministro', 'idTipoSuministro')->withDefault();
    }

    public static function dias()
    {
        return collect([
            ['value' => '1', 'text' => 'Lunes'],
            ['value' => '2', 'text' => 'Martes'],
            ['value' => '3', 'text' => 'Miercoles'],
            ['value' => '4', 'text' => 'Jueves'],
            ['value' => '5', 'text' => 'Viernes'],
            ['value' => '6', 'text' => 'Sabado'],
            ['value' => '7', 'text' => 'Domingo'],
        ]);
    }

    public static function estadosRegeneracion()
    {
        return collect([
            ['value' => 'T', 'text' => 'Terminado'],
            ['value' => 'P', 'text' => 'Proceso'],
        ]);
    }

    public function getDiasAttribute()
    {
        $dias = $this->regenerarDias;
        return collect(self::dias())->filter(function ($item) use ($dias) {
            return in_array($item['value'], $dias);
        });
    }

    public function getEstadoRegeneracionObjAttribute()
    {
        $estado = $this->regenerarEstado;
        return collect(self::estadosRegeneracion())->firstWhere('value', $estado);
    }

    public function getRegenerarEstadoAttribute($value)
    {
        return trim($value);
    }

    public function setRegenerarDiasAttribute(?array $value)
    {
        $this->attributes['regenerarDias'] = isset($value) ?  implode('', $value) : null;
    }

    public function getRegenerarDiasAttribute($value)
    {
        return trim($value) ? str_split($value, 1) : [];
    }

    public function saveData($request)
    {
        $action = 'A';
        $this->descripcion = $request->Descripcion;
        $this->idTipoLocales = $request->IdTipoLocales;
        $this->idTipoSuministro = $request->IdTipoSuministro;
        $this->idEstado = $request->IdEstado;
        $this->codigoSISMED = $request->CodigoSISMED;
        $this->regenerarDias = $request->RegenerarDias;
        $this->regenerarHora = $request->RegenerarHora;
        $this->regenerarEstado = $request->RegenerarEstado;
        $this->esFarmacia = $request->EsFarmacia;
        if ($this->idAlmacen > 0) {
            $action = 'M';
            //UPDATE
        } else {
            $this->idAlmacen = Almacen::withoutGlobalScopes()->max('idAlmacen') + 1;
        }
        $this->save();
        auditSIGH($this, $action);
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}
