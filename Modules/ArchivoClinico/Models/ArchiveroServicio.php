<?php

namespace Modules\ArchivoClinico\Models;

use App\Models\ModelSIGH;
use App\User;
use Modules\Programacion\Models\Consultorio;

class ArchiveroServicio extends ModelSIGH
{
    protected $table = 'ArchiveroServicio';
    protected $primaryKey   = "IdArchivero";
    public $timestamps      = false;

    protected $fillable = [
        "IdEmpleado",
        "IdServicio",
    ];

    public $casts = [
        'IdEmpleado' => 'integer'
    ];

    public function empleado(){ //all
        return $this->belongsTo(User::class,'IdEmpleado');
    }

    public function servicio(){
        return $this->belongsTo(Consultorio::class, 'IdServicio');
    }

    public function saveData($request){
        $result = array();
        if ($request->check) {
            $result = $this->insertAllServices($request);
        }else {
            foreach($request->IdServicio as $servicio){
                $data = ArchiveroServicio::create([
                    'IdEmpleado'    => $request->IdEmpleado,
                    'IdServicio'    => $servicio
                ]);
                $nombreServicio = Consultorio::find($servicio)->Nombre;
                $result[] = [
                    'IdArchivero' => $data->IdArchivero,
                    'IdEmpleado' => $data->IdEmpleado,
                    'IdServicio' => $servicio,
                    'servicioNombre' => $nombreServicio,
                ];
            }
        }

        return $result;
    }

    public function insertAllServices($request){
        $result = array();
        $serviciosAsignados = ArchiveroServicio::where('IdEmpleado',$request->IdEmpleado)
                                                ->when($request->IdTipoServicio, function($q,  $value){
                                                    $q->with(['servicio' => function($q) use($value){
                                                        $q->where('IdTipoServicio',$value);
                                                    }]);
                                                })
                                                ->pluck('IdServicio');

        $servicios = Consultorio::where('idEstado',1)
                                    ->when($request->IdTipoServicio, function($q, $value){
                                        $q->where('IdTipoServicio',$value);
                                    })
                                    ->whereNotIn('IdServicio',$serviciosAsignados)
                                    ->select('IdServicio','Nombre')->get();

        foreach ($servicios as $servicio) {

            $data = ArchiveroServicio::create([
                'IdEmpleado'    => $request->IdEmpleado,
                'IdServicio'    => $servicio->IdServicio
            ]);
            $result[] = [
                'IdArchivero' => $data->IdArchivero,
                'IdEmpleado' => $data->IdEmpleado,
                'IdServicio' => $data->IdServicio,
                'servicioNombre' => $servicio->Nombre,
            ];
        }
        return $result;
    }

}
