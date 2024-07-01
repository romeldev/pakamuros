<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use Modules\Common\Models\Empleado;
use Modules\Facturacion\Models\CatalogoServicio;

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
        'Resultado'
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdProducto' => 'integer',
        'IdDiagnostico' => 'integer',
        'CantidadSolicitada' => 'integer',
        'CantidadEjecutada' => 'integer',

        'IdResponsable' => 'integer',
        'FechaRegistro' => 'datetime',
        'IdEvolucion' => 'integer',
        'Resultado'=>'string',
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
        $this->Resultado=$request->Resultado;

        $this->save();
        // dd('atencionProcedimiento', $this->toArray());
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}
