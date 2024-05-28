<?php

namespace Modules\Common\Models;

use Carbon\Carbon;
use App\Models\ModelBase;
use App\Models\ModelSIGH;
use App\Models\ModelSISJAEN;
use Awobaz\Compoships\Compoships;
use Illuminate\Support\Facades\DB;
use Modules\Common\Models\Testigo;
use Modules\Common\Models\Acompañante;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Paciente;
use Illuminate\Support\Facades\Auth;

class Consentimiento extends ModelBase
{
    use Compoships;
    protected $table        = "sm_Consentimientos";
    protected $primaryKey   = "id";
    public $incrementing    = false;
    public $timestamps = false;  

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
        'testigo_id',
        'idCuentaAtencion',
        'NombresAcompanante',
        'IdTipoAcompanante'
    ];

    protected $casts = [
        'id' => 'integer',
        'estado' => 'integer',
        'paciente_id' => 'integer',
        'empleado_id' => 'integer',
        'testigo_id' => 'string',
        'idCuentaAtencion' => 'integer',
        'IdTipoAcompanante' => 'integer'

    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id', 'IdPaciente');
    }
    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'idCuentaAtencion', 'IdAtencion');
    }
    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'empleado_id', 'IdEmpleado');
    }
    public function acompañante()
    {
        return $this->belongsTo(Acompañante::class, 'IdTipoAcompanante', 'IdTipoAcompanante');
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
            if ($testigo) { //si exite registro con ese dni
                //Obtengo su id
                $idtestigo = $testigo->id;
            } else {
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
        $consentimiento->observaciones = $request->observaciones;
        $consentimiento->estado = $request->estado;
        $consentimiento->img_huellaPaciente = $request->img_huellaPaciente;
        $consentimiento->img_huellaEmpleado = $request->img_huellaEmpleado;
        $consentimiento->img_huellaTestigo = $request->img_huellaTestigo;
        $consentimiento->NombresAcompanante = $request->NombresAcompanante;
        $consentimiento->fecha_registro =  Carbon::now()->format('Y-m-d H:i:s');
        $consentimiento->paciente_id = $request->paciente_id;
        $consentimiento->IdTipoAcompanante = $request->IdTipoAcompanante;
        $consentimiento->idCuentaAtencion = $request->IdAtencion;
        $consentimiento->testigo_id = json_encode($idTestigosArray);
        $consentimiento->empleado_id = auth()->id();
        $consentimiento->save();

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
            if ($testigo) { //si exite registro con ese dni
                //obtengo su id
                $idtestigo = $testigo->id;
            } else {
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
            'img_huellaPaciente' => $request->img_huellaPaciente ?? null,
            'img_huellaEmpleado' => $request->img_huellaEmpleado ?? null,
            'img_huellaTestigo' => $request->img_huellaTestigo ?? null,
            'NombresAcompanante' =>$request-> NombresAcompanante,
            'fecha_registro' => $request->fecha_registro = Carbon::now(),
            'testigo_id' => json_encode($idTestigosArray)
        ]);

        return 'ok';
    }

    public function saveAlmacen($data)
    {
        $data = collect($data);

        $data = $data->mapWithKeys(function ($row) {
            return [
                $row['idAlmacen'] => [
                    'descripcion' => $this->descripcion,
                ]
            ];
        })->toArray();

        $this->Almacen()->sync($data);
    }
    public function deleteData()
    {
        return $this->delete();
    }
}
