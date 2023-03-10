<?php

namespace Modules\Caja\Models;

use App\Models\Atencion;
use App\Models\ModelSIGH;
use App\Models\Paciente;
use App\SIGH\Models\Facturacion\PuntoCarga;

class FactOrdenBien extends ModelSIGH
{
    protected $table        = "FactOrdenesBienes";
    protected $primaryKey   = "idOrden";
    public $timestamps      = false;

    protected $casts = [
        'FechaCreacion' => 'date',
        'idComprobantePago' => 'integer',
        'idCuentaAtencion' => 'integer',
        'idEstadoFacturacion' => 'integer',
        'idOrden' => 'integer',
        'IdPaciente' => 'integer',
        'idPreventa' => 'integer',
        'idPuntoCarga' => 'integer',
        'idUsuario' => 'integer',
        'idUsuarioExonera' => 'integer',
        'ImporteExonerado' => 'float',
    ];

    public function scopePendientePago($query)
    {
        return $query->where('idEstadoFacturacion', 1)->whereNotNull('idPreventa');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }

    public function puntoCarga()
    {
        return $this->belongsTo(PuntoCarga::class, 'idPuntoCarga', 'IdPuntoCarga');
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'idCuentaAtencion', 'IdCuentaAtencion');
    }

    public function estadoFacturacion()
    {
        return $this->belongsTo(EstadoFacturacion::class, 'idEstadoFacturacion', 'IdEstadoFacturacion');
    }
}
