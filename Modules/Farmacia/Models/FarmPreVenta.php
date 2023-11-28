<?php

namespace Modules\Farmacia\Models;

use App\Models\Farmacia\FarmAlmacen;
use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\TipoFinanciamiento;
use App\User;
use Awobaz\Compoships\Compoships;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FarmPreVenta extends ModelSIGH
{
    use Compoships;
    protected $table        = "farmPreVenta";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "idPreventa";

    protected $casts = [
        'idPreventa' => 'integer',
        'idAlmacen' => 'integer',
        'idVendedor' => 'integer',
        'idPaciente' => 'integer',
        'idTipoFinanciamiento' => 'integer',
        'Total' => 'float',
        'idDiagnostico' => 'integer',
        'idTipoReceta' => 'integer',
        'idCuentaAtencion' => 'integer',
        'idPrescriptor' => 'integer',
        'idUsuario' => 'integer',
        'idUsuarioModifica' => 'integer',
        'idEstadoPreventa' => 'integer',
        'FechaHoraPrescribe' => 'dateTime',
        'FechaCreacion' => 'date',
    ];

    public function detalles()
    {
        return $this->hasMany(FarmPreVentaDetalle::class, 'idPreventa', 'idPreventa');
    }

    public function almacen() : BelongsTo
    {
        return $this->belongsTo(FarmAlmacen::class, 'idAlmacen', 'idAlmacen');
    }

    public function vendedor() : BelongsTo
    {
        return $this->belongsTo(User::class, 'idVendedor', 'IdEmpleado');
    }

    public function paciente() : BelongsTo
    {
        return $this->belongsTo(Paciente::class, 'idPaciente', 'IdPaciente');
    }

    public function tipoFinanciamiento() : BelongsTo
    {
        return $this->belongsTo(TipoFinanciamiento::class, 'idTipoFinanciamiento', 'IdTipoFinanciamiento');
    }

    public function diagnostico() : BelongsTo
    {
        return $this->belongsTo(Diagnostico::class, 'idDiagnostico', 'IdDiagnostico');
    }

    public function tipoReceta() : BelongsTo
    {
        return $this->belongsTo(FarmTipoReceta::class, 'idTipoReceta', 'IdTipoReceta');
    }

    public function atencion() : BelongsTo
    {
        return $this->belongsTo(Atencion::class, 'idCuentaAtencion', 'IdCuentaAtencion');
    }

    public function prescriptor() : BelongsTo
    {
        return $this->belongsTo(User::class, 'idPrescriptor', 'IdEmpleado');
    }

    public function usuario() : BelongsTo
    {
        return $this->belongsTo(User::class, 'idUsuario', 'IdEmpleado');
    }

    public function usuarioModifica() : BelongsTo
    {
        return $this->belongsTo(User::class, 'idUsuarioModifica', 'IdEmpleado');
    }

    public function estado() : BelongsTo
    {
        return $this->belongsTo(EstadoPreventa::class, 'idEstadoPreventa', 'idEstadoPreventa');
    }

    public function movimientoVenta() : HasOne
    {
        return $this->hasOne(FarmMovimientoVenta::class, 'idPreVenta', 'idPreventa');
    }

    public function savePreVenta()
    {
        $this->idAlmacen = $this->request->IdAlmacen;
        $this->idVendedor = $this->request->IdVendedor;
        $this->idPaciente = $this->request->IdPaciente;
        $this->idTipoFinanciamiento = $this->request->IdTipoFinanciamiento;
        $this->Total = $this->request->Total;
        $this->idDiagnostico = $this->request->IdDiagnostico;
        $this->idTipoReceta = $this->request->IdTipoReceta;
        $this->idCuentaAtencion = $this->request->IdCuenta;
        $this->idPrescriptor = $this->request->IdPrescriptor;
        $this->idUsuario = $this->request->user()->IdEmpleado;
        $this->idEstadoPreventa = 1;
        $this->FechaHoraPrescribe = Carbon::now();
        $this->FechaCreacion = Carbon::now();
        $this->HoraCreacion = Carbon::now()->format('H:i');

        $this->save();
        auditSIGH($this);
    }
}
