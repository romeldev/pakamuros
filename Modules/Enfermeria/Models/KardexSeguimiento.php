<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Cama;
use App\User;
use Carbon\Carbon;

class KardexSeguimiento extends ModelBase
{

    use \Awobaz\Compoships\Compoships;
    protected $table = 'EnfKardexSeguimientos';
    protected $primaryKey = 'IdSeguimiento';
    public $timestamps = false;

    protected $fillable = [
        'IdKardex',
        'IdEmpleado',
        'Dieta',
        'FechaApertura',
        'FechaCierre',
        'FechaHoraValidacion',
        'IdEmpleadoResponsable',
    ];

    protected $casts = [
        'IdKardex' => 'integer',
        'IdEmpleado' => 'integer',
        'Dieta' => 'string',
        'FechaApertura' => 'datetime',
        'FechaCierre' => 'datetime',
        'FechaRegistro' => 'datetime',
        'FechaHoraValidacion' => 'datetime',
        'IdEmpleadoResponsable' => 'integer',
    ];

    public function kardex()
    {
        return $this->belongsTo(Kardex::class, 'IdKardex')->withDefault();
    }

    public function empleado()
    {
        return $this->belongsTo(User::class, 'IdEmpleado')->withDefault();
    }

    public function solucionAdministraciones()
    {
        return $this->hasMany(KardexSolucionAdministracion::class, 'IdSeguimiento');
    }

    public function medicamentoAdministraciones()
    {
        return $this->hasMany(KardexMedicamentoAdministracion::class, 'IdSeguimiento');
    }

    public function solicitudesEjecutadas()
    {
        return $this->hasMany(KardexSolicitudEjecutada::class, 'IdSeguimiento');
    }

    public function interconsultasEjecutadas()
    {
        return $this->hasMany(KardexInterconsultaEjecutada::class, 'IdSeguimiento');
    }

    public function intervencionesEjecutadas()
    {
        return $this->hasMany(KardexIntervencionEjecutada::class, 'IdSeguimiento');
    }

    public function saveData($data)
    {
        $exits = isset($this->IdSeguimiento);
        $this->IdKardex = $data['IdKardex'];
        $this->Dieta = $data['Dieta'];
        $this->FechaApertura = $data['FechaApertura'];
        $this->FechaCierre = $data['FechaCierre'];
        $this->IdEmpleado = $data['IdEmpleado'] ?? auth()->user()->IdEmpleado;
        $json = $exits ?  json_encode($this->getChanges()) : $this->toJson();
        $this->save();

        $json = $exits ?  json_encode($this->getChanges()) : $this->toJson();
        $accion = $exits ? 'ACTUALIZO' : 'REGISTRO';
        auditStore($this, $accion, null, $json);
        return $this;
    }

    public function deleteData()
    {
        $json = $this->toJson();
        $this->delete();
        auditStore($this, 'ELIMINO', null, $json);
        return true;
    }

    public static function closeAllOpen($idKardex)
    {
        KardexSeguimiento::where('IdKardex', $idKardex)
            ->whereNull('FechaCierre')
            ->update(['FechaCierre' => Carbon::now()->format('d-m-Y H:i:s')]);
        return KardexSeguimiento::where('IdKardex', $idKardex)->orderByDesc('FechaApertura')->get();
    }
}
