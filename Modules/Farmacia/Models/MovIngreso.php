<?php

namespace Modules\Farmacia\Models;

class MovIngreso extends FarmMovimiento
{
    // protected $primaryKey   = "MovNumero";
    protected $attributes = [
        'MovTipo' => 'E',
    ];

    protected static function booted()
    {
        static::addGlobalScope('MovIngreso', function ($query) {
            $query->where('MovTipo', 'E');
        });
    }

    // public function saveMovimiento($request){
    //     $this->MovNumero = $request->MovNumero;
    //     $this->MovTipo = $request->MovTipo;
    //     $this->idAlmacenOrigen = $request->IdAlmacenOrigen;
    //     $this->idAlmacenDestino = $request->IdAlmacenDestino;
    //     $this->idTipoConcepto = $request->IdTipoConcepto;
    //     $this->DocumentoIdtipo = $request->DocumentoId;
    //     $this->DocumentoNumero = $request->DocumentoNumero;
    //     $this->Observaciones = $request->Observaciones;
    //     $this->Total = $request->Total;
    //     $this->idUsuario = auth()->id();
    //     $this->fechaCreacion = now();
    //     $this->idEstadoMovimiento = 1;
    //     $this->save();
    //     auditSIGH($this->AuditTabla, 'A', 0);
    // }
}
