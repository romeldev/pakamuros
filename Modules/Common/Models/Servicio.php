<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Maestra\TipoServicio;
use App\SIGH\Models\Common\EspecialidadCe;


/*El servio es un alias vinculado a la tabla especialidades */
class Servicio  extends ModelSIGH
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
        'Estado',
        'Piso',
        'IdUpsHis' //nuevo campo de modelo UpsHis

    ];
    protected $casts = [
        'IdServicio' => 'integer',
        'IdDepartamento'=>'integer',
        'IdServicioCatalogo' => 'integer',
        'IdUps'=>'integer',
        'IdTipoServicio' => 'integer',
        'MedicoNoMedico' => 'integer',
        'TiempoPromedioAtencion' => 'integer',
        'Estado' => 'boolean',
        'Piso' => 'integer',
        'IdUpsHis' => 'integer', //nuevo campo de modelo UpsHis
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdServicio,
                'text'  => $item->Nombre,
                'IdUps'  => $item->IdUps,
                'IdTipoServicio'  => $item->IdTipoServicio,
                'IdDepartamento'=>$item->IdDepartamento,
            ];
        });
    }

    public function TipoServicio(){
        return $this->belongsTo(TipoServicio::class,'IdTipoServicio')->withDefault();
    }
    public function DepartamentoHospital(){
        return $this->belongsTo(DepartamentoHospital::class,'IdDepartamento')->withDefault();
    }

    public function ServicioCatalogo(){
        return $this->belongsTo(ServicioCatalogo::class,'IdServicioCatalogo')->withDefault();
    }

    public function Ups(){
        return $this->belongsTo(Ups::class,'IdUps')->withDefault();
    }
    public function upsHis()
    {
        return $this->belongsTo(UpsHis::class, 'IdUpsHis', 'Id')->withDefault();
    }

    public function especialidadCE(){
        return $this->hasOne(EspecialidadCe::class,'IdEspecialidad','IdServicio');
    }

    public function camas()
    {
        return $this->hasMany(Cama::class, 'IdServicioPropietario', 'IdServicio');
    }
    public function saveData($request){

        $this->Nombre=$request->Nombre;
        $this->IdDepartamento=$request->IdDepartamento;
        $this->TiempoPromedioAtencion=$request->TiempoPromedioAtencion;
        $this->MedicoNoMedico=$request->MedicoNoMedico;
        $this->IdServicioCatalogo=$request->IdServicioCatalogo;
        $this->IdUps=$request->IdUps;
        $this->IdTipoServicio=$request->IdTipoServicio;
        $this->Estado = $request->Estado;
        $this->Piso = $request->Piso;
        $this->IdUpsHis = $request->IdUpsHis;
        $this->save();
        if($request->EspecialidadCE){
            $especialidadCE = $this->EspecialidadCE ?? new EspecialidadCe();
            $especialidadCE->IdEspecialidad = $this->IdServicio;
            $especialidadCE->TiempoPromedioAtencion = $request->TiempoPromedioAtencion;
            $especialidadCE->IdProductoConsulta = $request->EspecialidadCE['IdProductoConsulta'];
            $especialidadCE->IdProductoInterconsulta = $request->EspecialidadCE['IdProductoInterconsulta'];
            //$this->especialidadCE()->associate($especialidadCE);
            $especialidadCE->save();
        }

        return $this;
    }

    public function deleteData(){
        if ($this->EspecialidadCE) {
            $this->EspecialidadCE->delete();
        }
        return $this->delete();
    }

}
