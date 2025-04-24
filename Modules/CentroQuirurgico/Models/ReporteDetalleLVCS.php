<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class ReporteDetalleLVCS extends ModelBase
{
    protected $table = 'cqx_Reporte_Detalles_LVCS';

    public $primaryKey = 'IdReporteDetalle';
    
    public $timestamps = false;

    protected $fillable = [
        'IdReporte',
        'Contenido',
        'Tipo',
        'Estado',
        'FechaCreacion',
    ];

    protected $casts = [
        'IdReporte' => 'integer',
        'FechaCreacion' => 'datetime',
        'Contenido' => 'array',

    ];


    // public function saveData($request, $idReporte)
    // {
    //     //dd($request->all()); // Verifica qué datos están llegando
    //     $this->IdReporte = $idReporte;
    //     $this->Tipo = $request->TipoDetalle;
    //     $this->Contenido = [
    //         'FechaRegistro' => $request->FechaRegistro,
    //         'DiagnosticosPreSop' => $request->DiagnosticosPreSop,
    //         'CirugiasPropuestas' => $request->CirugiasPropuestas,
    //         'Paciente' => $request->Paciente,
    //         'Items' => $request->Items,
    //     ];
    //     $this->save();
    //     // dd('save', $this->toArray());
    //     return $this;
    // }
    public function saveData($request, $idReporte)
    {
        // Buscar si ya existe un detalle con ese Tipo y IdReporte
        $detalle = self::where('IdReporte', $idReporte)
            ->where('Tipo', $request->TipoDetalle)
            ->first();

        if (!$detalle) {
            // Si no existe, se crea uno nuevo
            $detalle = new self();
            $detalle->IdReporte = $idReporte;
            $detalle->Tipo = $request->TipoDetalle;
            $detalle->FechaCreacion = now(); // si manejas creación manual
        }

        // En ambos casos se actualiza el contenido
        $detalle->Contenido = [
            'FechaRegistro' => $request->FechaRegistro,
            'DiagnosticosPreSop' => $request->DiagnosticosPreSop,
            'CirugiasPropuestas' => $request->CirugiasPropuestas,
            'Paciente' => $request->Paciente,
            'Items' => $request->Items,
        ];

        $detalle->save();
        return $detalle;
    }



    public function reporte()
    {
        return $this->belongsTo(ReporteChequeoPreSop::class, 'IdReporte', 'IdReporte');
    }

}
