<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\CuentaAtencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Paciente;
use App\Traits\HasCompositePrimaryKey;
use App\User;
use Awobaz\Compoships\Compoships;

class Donacion extends ModelSIGH
{
    use Compoships, HasCompositePrimaryKey;
    protected $table = 'FarmMovimientoDonaciones';
    protected $primaryKey   = ["movNumero", "movTipo"];
    public $incrementing = false;

    protected $fillable = [
        'movNumero',  //PK
        'movTipo',   //PK
        'idCuentaAtencion',
        'idPrescriptorReceta',
        'idCoordinadorServicioSocial',
        'idDiagnostico',
    ];

    protected $casts = [
        'idCuentaAtencion' => 'integer',
        'idPrescriptorReceta' => 'integer',
        'idCoordinadorServicioSocial' => 'integer',
        'idDiagnostico' => 'integer',
    ];

    public function movimiento()
    {
        return $this->belongsTo(FarmMovimiento::class, ['movNumero', 'movTipo'], ['MovNumero', 'MovTipo']);
    }

    public function cuenta()
    {
        return $this->belongsTo(CuentaAtencion::class, 'idCuentaAtencion', 'IdCuentaAtencion')->withDefault();
    }

    public function paciente(){
        return $this->hasOneThrough(Paciente::class, CuentaAtencion::class, 'IdCuentaAtencion', 'IdPaciente', 'idCuentaAtencion', 'IdPaciente');
    }

    public function prescriptor()
    {
        return $this->belongsTo(User::class, 'idPrescriptorReceta', 'IdEmpleado')->withDefault();
    }

    public function coordinador()
    {
        return $this->belongsTo(User::class, 'idCoordinadorServicioSocial', 'IdEmpleado')->withDefault();
    }

    public function diagnostico(){
        return $this->belongsTo(Diagnostico::class, 'idDiagnostico', 'IdDiagnostico')->withDefault();
    }
}
