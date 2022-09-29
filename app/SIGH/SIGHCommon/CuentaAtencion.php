<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;
use App\Services\Procedure;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CuentaAtencion extends ModelSIGH {

    protected $table = 'FacturacionCuentasAtencion';
    protected $primaryKey = 'IdCuentaAtencion';

    protected $fillable = [
        'TotalPorPagar',
        'IdEstado',
        'TotalPagado',
        'TotalAsegurado',
        'TotalExonerado',
        'HoraCierre',
        'FechaCierre',
        'HoraApertura',
        'FechaApertura',
        'IdPaciente',
        'IdCuentaAtencion',
        'FechaCreacion',
    ];

    protected $casts = [
        'FechaApertura' => 'date',
        'FechaCreacion' => 'datetime',
    ];


    public function insertar()
    {
        $data = [
            'TotalPorPagar' => $this->TotalPorPagar,
            'IdEstado' => $this->IdEstado,
            'TotalPagado' => $this->TotalPagado,
            'TotalAsegurado' => $this->TotalAsegurado,
            'TotalExonerado' => $this->TotalExonerado,
            'HoraCierre' => $this->HoraCierre,
            'FechaCierre' => $this->FechaCierre,
            'HoraApertura' => $this->HoraApertura,
            'FechaApertura' => $this->FechaApertura,
            'IdPaciente' => $this->IdPaciente,
            'IdUsuarioCrea' => $this->IdUsuarioCrea,
            'FechaCreacion' => $this->FechaCreacion,
        ];
        // dd($data);
        $cuentaAtencion = CuentaAtencion::create($data);
        Auditoria::Agregar(auth()->id() ,'A', $cuentaAtencion->IdCuentaAtencion,'FacturacionCuentasAtencion');
        return $cuentaAtencion;
    }
}