<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Estancia;
use Illuminate\Contracts\Support\Responsable;

class Egreso24 extends ModelBase {

    protected $table = 'EnfEgresos24';

    protected $primaryKey = 'IdEgreso';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'Diuresis',
        'Deposicion',
        'Vomito',
        'Aspiracion',
        'Drenaje',
        'Otros1',
        'Otros2',
        'IdEstancia',
        'SecEstancia',
        'IdResponsable',
        'FechaRegistro',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdEstancia' => 'integer',
        'SecEstancia' => 'integer',
        'IdResponsable' => 'integer',
        'FechaRegistro' => 'datetime',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function responsable()
    {
        return $this->belongsTo(Responsable::class, 'IdResponsable', 'IdEmpleado')->withDefault();
    }

    public function estancia()
    {
        return $this->belongsTo(Estancia::class, 'IdEstancia', 'IdEstanciaHospitalaria')->withDefault();
    }
 
    public function saveData($request)
    {
        $this->IdResponsable = auth()->id();
        $this->IdAtencion = $request->IdAtencion;
        $this->Diuresis = $request->Diuresis;
        $this->Deposicion = $request->Deposicion;
        $this->Vomito = $request->Vomito;
        $this->Aspiracion = $request->Aspiracion;
        $this->Drenaje = $request->Drenaje;
        $this->Otros1 = $request->Otros1;
        $this->Otros2 = $request->Otros2;
        $this->IdEstancia = $request->IdEstancia;
        $this->SecEstancia = $request->SecEstancia;
        $this->FechaRegistro = $request->FechaRegistro;
        $this->save();
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}
