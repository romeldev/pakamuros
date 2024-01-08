<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\DepartamentoHospital;
use App\SIGH\Models\Maestra\TipoServicio;

/*El Servicio es un alias vinculado a la tabla especialidades */
class ServicioV  extends ModelSIGH
{
    protected $table = 'VServicios'; 

    protected $primaryKey = 'IdServicio';

    protected $fillable = [
        'Nombre',
        'IdDepartamento',
        'TiempoPromedioAtencion',
        'MedicoNoMedico',
        'IdServicioCatalogo',
        'IdUps',
        'IdTipoServicio',
    ];

    protected $casts = [
        'IdDepartamento' => 'integer',
        'TiempoPromedioAtencion' => 'integer',
        'MedicoNoMedico' => 'boolean',
        'IdServicioCatalogo' => 'integer',
        'IdUps' => 'integer',
        'IdTipoServicio' => 'integer',
    ];

    public function consultorios()
    {
        return $this->belongsTo(Consultorio::class, 'IdServicio', 'IdServicio');
    }

    public function tipoServicio(){
        return $this->belongsTo(TipoServicio::class,'IdTipoServicio')->withDefault();
    }
  
    public function departamentoHospital(){
        return $this->belongsTo(DepartamentoHospital::class, 'IdDepartamento')->withDefault();;
    }

    public function servicioCatalogo(){
        return $this->belongsTo(ServicioCatalogo::class, 'IdServicioCatalogo')->withDefault();
    }

    public function ups(){
        return $this->belongsTo(Ups::class, 'IdUps')->withDefault();
    }
    
    public function saveData($request)
    {
        $this->Nombre = $request->Nombre;
        $this->IdDepartamento = $request->IdDepartamento;
        $this->TiempoPromedioAtencion = $request->TiempoPromedioAtencion;
        $this->MedicoNoMedico = $request->MedicoNoMedico;
        $this->IdServicioCatalogo = $request->IdServicioCatalogo;
        $this->IdUps = $request->IdUps;
        $this->IdTipoServicio = $request->IdTipoServicio;
        $this->save();
        dd('servicio', $this->toArray());
        return $this;
    }
}
