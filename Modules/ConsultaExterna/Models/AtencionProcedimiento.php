<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\Configuracion\SubclasificacionDiagnostico;
use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use Modules\Common\Models\Empleado;
use Modules\Facturacion\Models\CatalogoServicio;

class AtencionProcedimiento extends ModelBase {

    protected $table = 'SISJAEN.dbo.atenciones_procedimientos';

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
        'Resultado',

        'IdSubclasificacionDx',
        'IdHisLab',
        'IdHisLab2',
        'IdHisLab3',
        'ValorNumericoLabs',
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
        'Resultado'=>'string',

        'IdHisLab' => 'integer',
        'IdHisLab2' => 'integer',
        'IdHisLab3' => 'integer',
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

    public function hisLab()
    {
        return $this->belongsTo(HisLab::class, 'IdHisLab', 'Id')->withDefault();
    }

    public function hisLab2()
    {
        return $this->belongsTo(HisLab::class, 'IdHisLab2', 'Id')->withDefault();
    }

    public function hisLab3()
    {
        return $this->belongsTo(HisLab::class, 'IdHisLab3', 'Id')->withDefault();
    }

    public function getLabsNumericosAttribute(){
        return explode(';', $this->ValorNumericoLabs);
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

        $this->IdSubclasificacionDx = $request->IdSubclasificacionDx ?? null;
        $this->IdHisLab   = $request->IdHisLab;
        $this->IdHisLab2  = $request->IdHisLab2;
        $this->IdHisLab3  = $request->IdHisLab3;

        $this->ValorNumericoLabs = $this->getValorNumericoLabs($request);

        $this->save();
        // dd('atencionProcedimiento', $this->toArray());
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }

    public function getValorNumericoLabs($request){
        if($request->LabNumeric || $request->Lab2Numeric || $request->Lab3Numeric){
            return implode(';', [$request->LabNumeric, $request->Lab2Numeric, $request->Lab3Numeric]);
        }
        return null;

    }
}
