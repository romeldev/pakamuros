<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;

class Valorizacion extends ModelSIGH {

    protected $table = 'FactValorizaciones';

    protected $primaryKey = 'IdValorizacion';

    const TIPO_RECURSO_MANUAL = 'MANUAL';
    const TIPO_RECURSO_FUA = 'FUA';
    const TIPO_RECURSO_ATENCION = 'ATENCION';
    const TIPO_RECURSO_RECETA = 'RECETA';

    protected $fillable = [
        'FechaRegistro',
        'TotalSolicitado',
        'TotalDespachado',
        'Cumplimiento',
        'TipoRecurso',
        'IdRecurso',
        'CodigoRecurso',
        'IdEstado',
        'IdUsuarioRegistro',
        'Observacion',
    ];

    protected $casts = [
        'FechaRegistro' => 'datetime',
        'TotalSolicitado' => 'float',
        'TotalDespachado' => 'float',
        'Cumplimiento' => 'float',
        'TipoRecurso' => 'string',
        'IdRecurso' => 'string',
        'IdEstado' => 'integer',
        'IdUsuarioRegistro' => 'integer',
        'Observacion' => 'string',
    ];

    public function EstadoValorizacion()
    {
        return $this->belongsTo(EstadoValorizacion::class, 'IdEstado', 'IdEstado');
    }

    public function ValorizacionGrupos()
    {
        return $this->hasMany(ValorizacionGrupo::class, 'IdValorizacion');
    }

    public function ValorizacionDetalles()
    {
        return $this->hasMany(ValorizacionDetalle::class, 'IdValorizacion');
    }

    public function getCumplimientoAttribute()
    {
        if($this->TotalSolicitado > 0 && $this->TotalDespachado > 0) {
            return $this->TotalDespachado / $this->TotalSolicitado * 100;
        } else {
            return 0;
        }
    }

    public static function tiposRecursos()
    {
        return [
            ['value' => self::TIPO_RECURSO_MANUAL, 'text' => 'MANUAL'],
            ['value' => self::TIPO_RECURSO_FUA, 'text' => 'FUA'],
            ['value' => self::TIPO_RECURSO_ATENCION, 'text' => 'ATENCIÓN'],
            // ['value' => self::RECURSO_RECETA, 'text' => 'RECETA'],
        ];
    }

    public function deleteData()
    {
        $this->delete();
        return $this;
    }

    public function saveData($request)
    {
        if(!$this->IdValorizacion) {
            $this->IdUsuarioRegistro = auth()->id();
        }
        $this->Nombre = $request->Nombre;
        $this->FechaRegistro = $request->FechaRegistro;
        $this->TipoRecurso = $request->TipoRecurso;
        $this->IdRecurso = $request->IdRecurso;
        $this->CodigoRecurso = $request->CodigoRecurso;
        $this->IdEstado = $request->IdEstado;
        $this->Observacion = $request->Observacion;
        $this->TotalSolicitado = 0;
        $this->TotalDespachado = 0;

        if($this->TipoRecurso != self::TIPO_RECURSO_MANUAL) {
            $this->Nombre = $this->TipoRecurso . ' - ' . $this->CodigoRecurso;
        }

        $this->save();

        $this->saveDetalles($request->Detalles);

        $this->TotalSolicitado = $this->ValorizacionDetalles->sum('TotalSolicitado');
        $this->TotalDespachado = $this->ValorizacionDetalles->sum('TotalDespachado');
        $this->save();

        return $this;
    }

    public function saveDetalles($data)
    {
        $this->ValorizacionDetalles()->delete();

        $detalles = collect($data)->map(function($item) {
            $detalle = new ValorizacionDetalle();
            $detalle->Fecha = $item['Fecha'];
            $detalle->TipoProducto = $item['TipoProducto'];
            $detalle->IdFinanciamiento = $item['IdFinanciamiento'];
            $detalle->IdProducto = $item['IdProducto'];
            $detalle->Precio = $item['Precio'];
            $detalle->CantidadSolicitada = $item['CantidadSolicitada'];
            $detalle->CantidadDespachada = $item['CantidadDespachada'];
            $detalle->TotalSolicitado = $detalle->Precio * $detalle->CantidadSolicitada;
            $detalle->TotalDespachado = $detalle->Precio * $detalle->CantidadDespachada;
            $detalle->IdDiagnostico = $item['IdDiagnostico']?? null;
            $detalle->EsManual = $item['EsManual']?? false;
            $detalle->Excluir = $item['Excluir']?? false;
            $detalle->Observacion = $item['Observacion']?? null;
            $detalle->Descripcion = $item['Descripcion'];
            return $detalle;
        });

        $this->ValorizacionDetalles()->saveMany($detalles);
        
        $this->save();
    }
}
