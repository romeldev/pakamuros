<?php
namespace Modules\Common\Models;

use App\Models\ModelSIGH;



class DepartamentoHospital extends ModelSIGH
{
    protected $table = 'DepartamentosHospital';

    protected $primaryKey = 'IdDepartamento';

    protected $fillable = [
        'Nombre',
    ];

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

        $this->Nombre = $request->Nombre;

        $this->save();

      //  $this->savePuntoCarga($request);
        // dd('consultorio', $this->load(['PuntoCarga', 'ServiciosSis'])->toArray());
        return $this;
    }

<<<<<<< HEAD
   
=======
>>>>>>> 16d0d7238982a2e4ce9c68554dda63569b5e8008
}
