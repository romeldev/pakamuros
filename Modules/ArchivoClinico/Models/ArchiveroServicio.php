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
        $servicios = Consultorio::where('idEstado',1) // traigo los servicios de acuerdo al tipo de servicio seleccionado
                                    ->when($request->IdTipoServicio, function($q, $value){
                                        $q->where('IdTipoServicio',$value);
                                    })
                                    ->select('IdServicio','Nombre')->get();

        $idsServicios = $servicios->pluck('IdServicio')->toArray();
        $serviciosAsignados = ArchiveroServicio::where('IdEmpleado',$request->IdEmpleado) // busco si tiene servicios ya asignados
                                                ->whereIn('IdServicio',$idsServicios)->get();
        foreach ($servicios as $servicio) {
            if (!$serviciosAsignados->contains('IdServicio', $servicio->IdServicio)) { // si no está en los servicios asignados los registro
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
        }
        return $result;
    }

}
