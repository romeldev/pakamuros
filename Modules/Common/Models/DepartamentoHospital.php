<?php
namespace Modules\Common\Models;

use App\Models\ModelSIGH;



class DepartamentoHospital extends ModelSIGH
{
    protected $table = 'SIGH.dbo.DepartamentosHospital';
    protected $connection = 'sigh';
    protected $primaryKey = 'IdDepartamento';

    protected $fillable = [
        'IdDepartamento',
        'Nombre'
    ];
    protected $casts = [
        'IdDepartamento' => 'integer',
        // 'Descripcion'  => 'integer',
    ];
    public $incrementing = false;
    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDepartamento,
                'text'  => $item->Nombre,
            ];
        });
    }
    public function saveData($request)
    {
       // $this->IdServicio = $request->IdServicio;
        // $this->IdTipoServicio = $this->Servicio->IdTipoServicio;
        $this->IdDepartamento = $request->IdDepartamento;
        $this->Nombre = $request->Nombre;

        $this->save();

      //  $this->savePuntoCarga($request);
        // dd('consultorio', $this->load(['PuntoCarga', 'ServiciosSis'])->toArray());
        return $this;
    }

    public function deleteData(){
        return $this->delete();
    }

}
