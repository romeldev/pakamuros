<?php

namespace Modules\CentroQuirurgico\Models;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReporteChequeoPreSop extends Reporte
{
    public function saveData($request)
    {
        //dd($request->all()); // Verifica qué datos están llegando
        if(!$this->IdReporte){
            $this->FechaCreacion = now()->format('Y');
            $this->IdUsuario = auth()->id();
        }
        $this->IdProgramacion = $request->IdProgramacion;
        $this->Tipo = $request->Tipo;
        $this->Contenido = [
            'FechaRegistro' => $request->FechaRegistro,
            'DiagnosticosPreSop' => $request->DiagnosticosPreSop,
            'CirugiasPropuestas' => $request->CirugiasPropuestas,
            'Paciente' => $request->Paciente,
            'Items' => $request->Items,
        ];
        $this->save();
        // dd('save', $this->toArray());
        return $this;
    }

    public function deleteData()
    {

        if ($this->Tipo === 'LVCS') {
            DB::table('cqx_Reporte_Detalles_LVCS')
            ->where('IdReporte', $this->IdReporte)
            ->delete();
        }
        $this->delete();
        
        return;
    }

    public function generatePdf()
    {

    }
    public function programacion()
    {
        return $this->belongsTo(Programacion::class, 'IdProgramacion', 'IdProgramacion');
    }
}