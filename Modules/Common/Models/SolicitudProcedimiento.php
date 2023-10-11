<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use Modules\Facturacion\Models\CatalogoServicio;

class SolicitudProcedimiento extends ModelSIGH {

    protected $table = 'SolicitudProcedimientos';

    protected $primaryKey = 'IdSolicitudProc';

    protected $fillable = [
        'IdCuenta',
        'IdProducto',
        'Cantidad',
        'Observación',
        'FechaRegistro',
        'IdUsuario',
        'Estado',

        // (new)
        'IdDiagnostico',
    ];

    protected $casts = [
        'IdCuenta' => 'integer',
        'IdProducto' => 'integer',
        'IdUsuario' => 'integer',
        'FechaRegistro' => 'datetime',
        'Estado' => 'integer',
        'IdDiagnostico' => 'integer',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdCuenta', 'IdCuentaAtencion')->withDefault();
    }

    public function producto()
    {
        return $this->belongsTo(CatalogoServicio::class, 'IdProducto', 'IdProducto')->withDefault();
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }

    public function getObservacionAttribute()
    {
        return $this->attributes['Observación'];
    }

    public function setObservacionAttribute($value)
    {
        $this->attributes['Observación'] = $value;
    }

    public function saveData($request)
    {
        $this->IdCuenta = $request->IdCuenta;
        $this->IdProducto = $request->IdProducto;
        $this->Cantidad = $request->Cantidad;
        $this->Observacion = $request->Observacion;
        $this->FechaRegistro = now();
        $this->IdUsuario = auth()->id();
        $this->Estado = 1;
        $this->IdDiagnostico = $request->IdDiagnostico;
        $this->save();
        // dd('solicitud', $this->toArray());
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}
