<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Medico;
use Modules\Common\Models\Empleado;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\Establecimiento;
use Carbon\Carbon;
use Modules\Refcon\Services\RefconServiceImpl;

class RecibirCita extends ModelBase {

    protected $table = 'RefRecibirCita';

    protected $primaryKey = 'IdRecibirCita';

    public $timestamps = false;

    protected $fillable = [
        'IdCuenta',
        'CodigoIpress',
        'IdReferencia',
        'NroReferencia',
        'IdServicio',
        'Fecha',
        'Hora',
        'Turno',
        'IdMedico',
        'IdEmpleado',
        'Trama',
        'FechaRegistro',
    ];

    protected $casts = [
        'IdCuenta' => 'integer',
        'Fecha' => 'date',
        'IdServicio' => 'integer',
        'IdMedico' => 'integer',
        'IdEmpleado' => 'integer',
    ];

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'IdMedico', 'IdMedico')->withDefault();
    }

    Public function saveData($request){

        $this->IdCuenta = $request->IdCuenta;
        $this->CodigoIpress = $request->CodigoIpressOrigen;
        $this->IdReferencia = $request->IdReferenciaOrigen;
        $this->NroReferencia = $request->NroReferenciaOrigen;
        $this->IdServicio = $request->IdServicio;
        $this->Fecha = $request->Fecha;
        $this->Hora = Carbon::create($request->Hora)->format('H:m');
        $this->Turno = $request->Turno;
        $this->IdEmpleadoMedico = $request->Medico['IdEmpleado'];
        $this->IdEmpleadoRegistra = userId();
        $this->Trama = json_encode($request->Trama);
        $this->FechaRegistro = now();
        $this->save();

    }

    public function enviar($request){

        $trama = $this->trama($request);
        $res = (new RefconServiceImpl())->recibirCita($trama);
        
        if(!$res['success']){
            $request->Trama = $trama;
            $this->saveData($request);
        }
        //$res['trama'] = $trama;
        
        return $res;

    }

    public function trama($data){

        $empleado = Empleado::find(userId());

        $servicio = Servicio::find($data->IdServicio);

        $profesion = $empleado->Medico->Especialidad->ProfesionRefcon;

        $trama = [
            'codUnicoDestino' => ltrim($data->CodigoIpressOrigen,'0'),
            'idReferencia' => $data->IdReferenciaOrigen,
            'datosCita' => [
                'consultorio' => $servicio->Nombre,
                'fecha' => Carbon::parse($data->Fecha)->format('Ymd'),
                'hora' =>  Carbon::parse($data->Hora)->format('H:i:s'),
                'turno' => $data->Turno
            ],
            'datosMedico' =>[
                'nombres' => $data->Medico['Nombres'],
                'apellidoMaterno' => $data->Medico['ApellidoMaterno'],
                'apellidoPaterno' => $data->Medico['ApellidoPaterno'],
                'fechaNacimiento' => Carbon::parse($data->Medico['FechaNacimiento'])->format('Ymd'),
                'nroDocumento' => $data->Medico['NroDocumento'],
                'sexo' => $data->Medico['CodigoSexo'],
                'tipoDocumento' => $data->Medico['CodigoDocumento'],
                'idcolegio' => $data->Medico['CodigoColegio'],
                'idprofesion' => $data->Medico['CodigoProfesion'],
            ],
            'personalRegistra' =>[
                'nombres' => $empleado->Nombres,
                'apellidoMaterno' => $empleado->ApellidoMaterno,
                'apellidoPaterno' => $empleado->ApellidoPaterno,
                'fechaNacimiento' => $empleado->FechaNacimiento->format('Ymd'),
                'nroDocumento' => $empleado->NroDocumento,
                'sexo' => $empleado->IdTipoSexo==1? 'M': ($empleado->IdTipoSexo==2? 'F': null),
                'tipoDocumento' => $empleado->TipoDocumento->CodigoRefcon,
                'idcolegio' => $profesion->Codigo,
                'idprofesion' => $profesion->CodigoColegio,
            ],
        ];

        return $trama;
    }

    public function build(Atencion $atencion){

        $ipressOrigen = Establecimiento::where('Codigo', param('DATOS_GENERALES.CODIGO'))->first();
        $datosAdicionales = $atencion->DatosAdicionales;
        $profesion = $atencion->MedicoIngreso->Especialidad->ProfesionRefcon;
        $empleado = $atencion->MedicoIngreso->Empleado;

        return (object)[
            'IdCuenta' => $atencion->IdCuenta,
            'NroReferenciaOrigen' => $datosAdicionales->NroReferenciaOrigen,
            'IdReferenciaOrigen' => $datosAdicionales->IdReferenciaOrigen,
            'CodigoIpressOrigen' => $ipressOrigen? $ipressOrigen->CodigoSusalud : null,
            'IdServicio' => $atencion->IdServicioIngreso,
            'Fecha' => $atencion->FechaIngreso->format('Y-m-d'),
            'Hora' => Carbon::parse($atencion->Hora)->format('H:m'),
            'Turno' => null,
            'Medico' => (object)[
                'IdEmpleado' => $empleado->IdEmpleado,
                'Nombres' => $empleado->Nombres,
                'ApellidoMaterno' => $empleado->ApellidoMaterno,
                'ApellidoPaterno' => $empleado->ApellidoPaterno,
                'FechaNacimiento' => $empleado->FechaNacimiento->format('Y-m-d'),
                'NroDocumento' => $empleado->NroDocumento,
                'CodigoSexo' => $empleado->IdTipoSexo==1? 'M': ($empleado->IdTipoSexo==2? 'F': null),
                'CodigoDocumento' => $empleado->TipoDocumento->CodigoRefcon,
                'CodigoColegio' => $profesion->CodigoColegio,
                'CodigoProfesion' => $profesion->Codigo,
            ]
        ];
        

    }
}