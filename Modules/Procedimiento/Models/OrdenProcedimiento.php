<?php

namespace Modules\Procedimiento\Models;

use App\Models\ModelBase;
use Modules\Facturacion\Models\CatalogoServicio;
use App\SIGH\Models\Common\Diagnostico;

class OrdenProcedimiento extends ModelBase {

    protected $table = 'SISJAEN.dbo.ProcOrdenProcedimientos';

    protected $primaryKey = 'IdOrdenProcedimiento';
    public $timestamps = false;


    protected $fillable = [
        'IdOrden',
        'IdProducto',
        'IdDiagnostico',
        'CantidadSolicitada',
        'CantidadEjecutada',
        'Observacion',
        'IdResponsable',
        'FechaRegistro',
        'Resultado',
    ];

    protected $casts = [
        'FechaRegistro' => 'datetime',
        'IdOrden' => 'integer',
        'IdProducto' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdResponsable' => 'integer'
    ];

    public function producto()
    {
        return $this->belongsTo(CatalogoServicio::class, 'IdProducto', 'IdProducto')->withDefault();
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }

    public function saveData($request)
    {
        if($this->IdOrdenProcedimento == null){
            $this->IdResponsable = auth()->id();
            $this->FechaRegistro = now();
        }
        $this->IdOrden = $request->IdOrden;
        $this->IdProducto = $request->IdProducto;
        $this->IdDiagnostico = $request->IdDiagnostico;
        $this->CantidadSolicitada = $request->CantidadSolicitada;
        $this->CantidadEjecutada = $request->CantidadEjecutada;
        $this->Observacion = $request->Observacion;
        $this->Resultado=$request->Resultado;

        $this->save();
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }


}