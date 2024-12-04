<?php

namespace Modules\Common\Models;
use App\Models\ModelSIGH;


class UpsDepartamentoHospital extends ModelSIGH
{
  protected $table = 'UpsDepartamentosHospital';
    protected $primaryKey = 'IdUpsDepartamentosHospital';
    protected $fillable = [
        'IdUps',
        'IdDepartamentosHospital',
        'Estado',
    ];

    protected $casts = [
        'IdUpsDepartamentosHospital' => 'integer',
        'IdUps' => 'integer',
        'IdDepartamentosHospital' => 'integer',
        'Estado' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        // $builder->join('Ups', 'Ups.IdUps', '=', 'UpsDepartamentosHospital.IdUps') // Realiza un JOIN con la tabla 'Ups'
        // ->orderBy('Ups.Denominacion', 'asc')->get()
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdUps,
                'text'  => $item->NombreUps,
                'IdDepartamentosHospital' => $item->IdDepartamentosHospital,
                'IdUpsDepartamentosHospital'=>$item->IdUpsDepartamentosHospital,
                'CodigoSuSalud'=>$item->CodigoSuSalud,
            ];
        });
    }

    public function DepartamentoHospital(){
        return $this->belongsTo(DepartamentoHospital::class,'IdDepartamentosHospital');
    }

    public function Ups(){
        return $this->belongsTo(Ups::class,'IdUps');
    }

    public function getNombreUpsAttribute()
    {
        return $this->Ups->Denominacion;
    }

    public function getCodigoSuSaludAttribute()
    {
        return $this->Ups->CodigoSuSalud;
    }


    public function saveData($request){

        $this->IdUps=$request->IdUps;
        $this->IdDepartamentosHospital=$request->IdDepartamentosHospital;
        $this->Estado=$request->Estado;
        $this->save();
        return $this;
    }

    public function deleteData(){
        return $this->delete();
    }



}
