<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\Configuracion\SubclasificacionDiagnostico;
use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use Modules\Common\Models\Empleado;
use Modules\Facturacion\Models\CatalogoServicio;
use phpDocumentor\Reflection\Types\This;

class AtencionProcedimiento extends ModelBase {

    protected $table = 'atenciones_procedimientos';

    protected $primaryKey = 'IdAtencionProcedimiento';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'IdProducto',
        'IdDiagnostico',
        'CantidadSolicitada',
        'CantidadEjecutada',
        'Observacion',
        'IdResponsable',
        'FechaRegistro',
        'IdEvolucion',
        'IdSubclasificacionDx',
        'labConfHIS',
        'labConfHIS2',
        'labConfHIS3'
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdProducto' => 'integer',
        'IdDiagnostico' => 'integer',
        'CantidadSolicitada' => 'integer',
        'CantidadEjecutada' => 'integer',
        'IdSubclasificacionDx' => 'integer',

        'IdResponsable' => 'integer',
        'FechaRegistro' => 'datetime',
        'IdEvolucion' => 'integer',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function producto()
    {
        return $this->belongsTo(CatalogoServicio::class, 'IdProducto', 'IdProducto')->withDefault();
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }

    public function responsable()
    {
        return $this->belongsTo(Empleado::class, 'IdResponsable', 'IdEmpleado')->withDefault();
    }

    public function subClasificacionDx(){

        return $this->hasOne(SubclasificacionDiagnostico::class, 'IdSubclasificacionDx', 'IdSubclasificacionDx')->withDefault();
    }

    public function saveData($request)
    {
        if($this->IdAtencionProcedimiento == null){
            $this->IdResponsable = auth()->id();
            $this->FechaRegistro = now();
        }

        $this->IdAtencion = $request->IdAtencion;
        $this->IdProducto = $request->IdProducto;
        $this->IdDiagnostico = $request->IdDiagnostico;
        $this->CantidadSolicitada = $request->CantidadSolicitada;
        $this->CantidadEjecutada = $request->CantidadEjecutada;
        $this->Observacion = $request->Observacion;
        $this->IdEvolucion = $request->IdEvolucion;
        $this->IdSubclasificacionDx = $request->IdSubclasificacionDx;
        $this->labConfHIS   = $request->labConfHIS;
        $this->labConfHIS2  = $request->labConfHIS2;
        $this->labConfHIS3  = $request->labConfHIS3;
        $this->save();
        // dd('atencionProcedimiento', $this->toArray());
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}
