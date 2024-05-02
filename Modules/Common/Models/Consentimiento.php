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
        'testigo_id' => 'string',
       
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id', 'IdPaciente');
    }

        public static function store($request)
        {
            //Recorremos por todos los testigos agregados
            $testigosall = $request->testigos;
            $idTestigosArray = [];

            foreach ($testigosall as $key => $item) {
                //Obtengo sus dni
                $dni = $item['dni'];
                $testigo = Testigo::where('DNI', $dni)->first();
                if($testigo){ //si exite registro con ese dni
                    //Obtengo su id
                    $idtestigo = $testigo->id;
                }else{
                    //Registro para obtener el id
                    $testigo = new Testigo();
                    $testigo->dni = $item['dni'];
                    $testigo->ApellidoPaterno = $item['apellidosmaterno'];
                    $testigo->ApellidoMaterno = $item['apellidospaterno'];
                    $testigo->Nombres = $item['nombre'];
                    $testigo->save();
                    //Obtengo el id       
                    $idtestigo = $testigo->id;
                }                     
                $idTestigosArray[] = $idtestigo;
            }
            //Registramos consentimiento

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

            // Asignar el id del testigo al consentimiento
            $consentimiento->testigo_id = json_encode($idTestigosArray);
        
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
                    
                $testigosall = $request->testigos;
                $idTestigosArray = [];

                foreach ($testigosall as $key => $item) {
                    //Obtengo sus dni
                    $dni = $item['dni'];
                    $testigo = Testigo::where('DNI', $dni)->first();
                    if($testigo){ //si exite registro con ese dni
                        //obtengo su id
                        $idtestigo = $testigo->id;
                    }else{
                        //registro para obtener el id
                        $testigo = new Testigo();
                        $testigo->dni = $item['dni'];
                        $testigo->ApellidoPaterno = $item['apellidosmaterno'];
                        $testigo->ApellidoMaterno = $item['apellidospaterno'];
                        $testigo->Nombres = $item['nombre'];
                        $testigo->save();
                        //obtengo el id       
                        $idtestigo = $testigo->id;
                    }
                                
                    $idTestigosArray[] = $idtestigo;
    
                }

                // Testigo::where('id', $request->testigo_id)->update([
                //                                                     'ApellidoPaterno' => $request->ApellidoPaterno,
                //                                                     'ApellidoMaterno' => $request->ApellidoMaterno,
                //                                                     'Nombres' => $request->Nombres,
                //                                                     'DNI' => $request->DNI
                //                                                 ]);

                Consentimiento::where('id', $request->id)->update([
                                                                    'observaciones' => $request->observaciones,
                                                                    'estado' => $request->estado,
                                                                    'img_huellaPaciente' => $request->img_huellaPaciente?? null,
                                                                    'img_huellaEmpleado' => $request->img_huellaEmpleado?? null,
                                                                    'img_huellaTestigo' => $request->img_huellaTestigo?? null,
                                                                    'fecha_registro' => $request->fecha_registro,
                                                                    'testigo_id' => json_encode($idTestigosArray)
                                                                ]);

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
