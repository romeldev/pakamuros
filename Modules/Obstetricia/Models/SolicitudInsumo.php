<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;

class SolicitudInsumo extends ModelBase {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'enf_solicitudes_insumos';

    protected $primaryKey = 'IdSolicitudInsumo';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'IdEmpleado',
        'IdServicio',
        'SecuenciaEstancia',
        'Fecha',
        'Observacion',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdEmpleado' => 'integer',
        'IdServicio' => 'integer',
        'SecuenciaEstancia' => 'integer',
        'Fecha' => 'datetime',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado', 'IdEmpleado');
    }

    public function solicitudInsumoDetalles()
    {
        return $this->hasMany(SolicitudInsumoDetalle::class, 'IdSolicitudInsumo', 'IdSolicitudInsumo');
    }

    public function estancia()
    {
        return $this->belongsTo(Estancia::class, 'IdAtencion', 'IdAtencion',
            [ 'IdAtencion', 'Secuencia' ],
            [ 'IdAtencion', 'SecuenciaEstancia' ],
        );
    }

    public function insumos()
    {
        return $this->belongsToMany(Insumo::class, 'enf_solicitudes_insumos_detalles', 'IdSolicitudInsumo', 'IdProducto')
            ->withPivot('Cantidad');
        // return $this->belongsToMany(CatalogoBienInsumo::class, 'SISJAEN.dbo.enf_solicitudes_insumos_detalles', 'IdSolicitudInsumo', 'IdProducto')
        //     ->withPivot('Cantidad');
    }

    public function saveData($request)
    {
        if(!$this->IdSolicitudInsumo){
            $this->IdAtencion = $request->IdAtencion;
            $this->Fecha = $request->Fecha;
            $this->IdEmpleado = $request->IdEmpleado;
            $this->SecuenciaEstancia = $request->SecuenciaEstancia;
        }
        $this->Observacion = $request->Observacion;
        $this->save();
        // dd('SolicitudInsumo', $this->toArray());
        $this->saveInsumos($request->Insumos);
        return $this;
    }

    public function deleteData()
    {
        $this->solicitudInsumoDetalles()->delete();
        return $this->delete();
    }

    public function saveInsumos($insumos)
    {
        $insumos = collect($insumos);

        $data = $insumos->mapWithKeys(function($item){
            return [
                $item['IdProducto'] => ['Cantidad' => $item['Cantidad']]
            ];
        })->toArray();

        $this->insumos()->sync($data);
    }
}
