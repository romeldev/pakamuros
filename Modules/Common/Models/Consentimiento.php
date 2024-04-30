<?php

namespace Modules\Common\Models;

use Carbon\Carbon;
use App\Models\ModelSIGH;
use App\Models\ModelSISJAEN;
use Awobaz\Compoships\Compoships;



use Illuminate\Support\Facades\DB;

use Modules\Common\Models\Testigo;
use App\SIGH\Models\Common\Paciente;
use Illuminate\Support\Facades\Auth;



class Consentimiento extends ModelSISJAEN
{
    use Compoships;
    protected $table        = "sm_Consentimientos";
    protected $primaryKey   = "id";
    public $incrementing    = false;

    protected $fillable = [
        'id',
        'observaciones',
        'estado',
        'img_huellaPaciente',
        'img_huellaEmpleado',
        'img_huellaTestigo',
        'fecha_registro',
        'paciente_id',
        'empleado_id',
        'testigo_id'
    ];

    protected $casts = [
        'id' => 'integer',
        'estado' => 'integer',
        'paciente_id' => 'integer',
        'empleado_id' => 'integer',
        'testigo_id' => 'integer',
       
       
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id', 'IdPaciente');
    }

    public function testigo()
    {
        return $this->belongsTo(Testigo::class, 'testigo_id', 'id');
    }


    // public static function store($request)
    // {
    //     // Crear una nueva instancia de Consentimiento
    //     $consentimiento = new Consentimiento();
    
    //     // Asignar valores de $request a las propiedades del consentimiento
    //     $consentimiento->observaciones = $request->observaciones;
    //     $consentimiento->estado = $request->estado;
    //     $consentimiento->img_huellaPaciente = $request->img_huellaPaciente;
    //     $consentimiento->img_huellaEmpleado = $request->img_huellaEmpleado;
    //     $consentimiento->img_huellaTestigo = $request->img_huellaTestigo;
    //     $consentimiento->fecha_registro = $request->fecha_registro;
        
    //     // Aquí necesitas obtener el id del paciente de alguna manera
    
    //     // Asignar el id del paciente
    //     $consentimiento->paciente_id = $request->paciente_id;

    //     //obtengo mis datos logueados
    //     $user = Auth::user();
    //     $id = $user->id;
    //     $consentimiento->empleado_id =  $id;

    
    //     // Guardar el consentimiento en la base de datos
    //     $consentimiento->save();
    
    //     // Devolver el consentimiento creado
    //     return $consentimiento;
    // }


        public static function store($request)
        {
            // Crear una nueva instancia de Consentimiento
            $consentimiento = new Consentimiento();
        
            // Asignar valores de $request a las propiedades del consentimiento
            $consentimiento->observaciones = $request->observaciones;
            $consentimiento->estado = $request->estado;
            $consentimiento->img_huellaPaciente = $request->img_huellaPaciente;
            $consentimiento->img_huellaEmpleado = $request->img_huellaEmpleado;
            $consentimiento->img_huellaTestigo = $request->img_huellaTestigo;
            $consentimiento->fecha_registro = $request->fecha_registro;

                        // Asignar el id del paciente
            $consentimiento->paciente_id = $request->paciente_id;
        
            // Buscar el testigo por DNI
            $dni = $request->DNI;
            $testigo = Testigo::where('DNI', $dni)->first();
        
            // Si no se encuentra el testigo, registrar uno nuevo
            if (!$testigo) {
                // Crear una nueva instancia de Testigo
                $testigo = new Testigo();
        
                // Asignar valores del request al nuevo testigo
                $testigo->dni = $dni;
                $testigo->ApellidoPaterno = $request->ApellidoPaterno;
                $testigo->ApellidoMaterno = $request->ApellidoMaterno;
                $testigo->Nombres = $request->Nombres;
        
                // Guardar el nuevo testigo en la base de datos
                $testigo->save();
            }
        
            // Asignar el id del testigo al consentimiento
            $consentimiento->testigo_id = $testigo->id;
        
            // Obtener los datos del usuario logueado
            $user = Auth::user();
            $id = $user->id;
            $consentimiento->empleado_id = $id;
        
            // Guardar el consentimiento en la base de datos
            $consentimiento->save();
        
            // Devolver el consentimiento creado
            return $consentimiento;
        }
     
     
            public function saveData($request)
            {

                Testigo::where('id', $request->testigo_id)->update([
                                                                    'ApellidoPaterno' => $request->ApellidoPaterno,
                                                                    'ApellidoMaterno' => $request->ApellidoMaterno,
                                                                    'Nombres' => $request->Nombres,
                                                                    'DNI' => $request->DNI
                                                                ]);

                Consentimiento::where('id', $request->id)->update([
                                                                    'observaciones' => $request->observaciones,
                                                                    'estado' => $request->estado,
                                                                    'img_huellaPaciente' => $request->img_huellaPaciente?? null,
                                                                    'img_huellaEmpleado' => $request->img_huellaEmpleado?? null,
                                                                    'img_huellaTestigo' => $request->img_huellaTestigo?? null,
                                                                    'fecha_registro' => $request->fecha_registro
                                                                ]);


               // $this->IdServicio = $request->IdServicio;
                // $this->IdTipoServicio = $this->Servicio->IdTipoServicio;
        
                // $this->save();
        
              //  $this->savePuntoCarga($request);
                // dd('consultorio', $this->load(['PuntoCarga', 'ServiciosSis'])->toArray());
                return 'ok';
            }

            public function saveAlmacen($data)
            {
                $data = collect($data);

                $data = $data->mapWithKeys(function($row){
                    return [
                        $row['idAlmacen'] => [
                            'descripcion' => $this->descripcion,
                        ]
                    ];
                })->toArray();

                $this->Almacen()->sync($data);
            }
            public function deleteData(){
                return $this->delete();
            } 
}
