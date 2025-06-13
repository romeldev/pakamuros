<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use Modules\Common\Models\Empleado;
use App\SIGH\Models\Common\Servicio;
use Carbon\Carbon;
use Modules\Refcon\Services\RefconServiceImpl;

class RecibirCita extends ModelBase {

    protected $table = 'RefRecibirCita';

    protected $primaryKey = 'IdRecibirCita';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'CodigoIpress',
        'IdReferencia',
        'NroReferencia',
        'IdServicio',
        'Fecha',
        'Hora',
        'Turno',
        'Trama',
        'FechaRegistro',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'Fecha' => 'date',
        'IdServicio' => 'integer',
        'FechaRegistro' => 'datetime',
        'IdReferencia' => 'integer',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function responsableMedico(){
        return $this->hasOne(ServicioResponsable::class, 'IdServicio', 'IdRecibirCita')
                    ->where('Servicio', ServicioResponsable::SERVICIO_RECIBIR_CITA)
                    ->where('Tipo', ServicioResponsable::TIPO_MEDICO)
                    ->withDefault(['Servicio' => ServicioResponsable::SERVICIO_RECIBIR_CITA, 'Tipo' =>ServicioResponsable::TIPO_MEDICO ]);
    }

    public function responsableRegistro(){
        return $this->hasOne(ServicioResponsable::class, 'IdServicio', 'IdRecibirCita')
                    ->where('Servicio', ServicioResponsable::SERVICIO_RECIBIR_CITA)
                    ->where('Tipo', ServicioResponsable::TIPO_REGISTRO)
                    ->withDefault(['Servicio' => ServicioResponsable::SERVICIO_RECIBIR_CITA, 'Tipo' =>ServicioResponsable::TIPO_REGISTRO ]);
    }

    public function saveData($request){

        $this->IdAtencion = $request->IdAtencion;
        $this->CodigoIpress = $request->CodigoIpressOrigen;
        $this->IdReferencia = $request->IdReferenciaOrigen;
        $this->NroReferencia = $request->NroReferenciaOrigen;
        $this->IdServicio = $request->IdServicio;
        $this->Fecha = $request->Fecha;
        $this->Hora = Carbon::create($request->Hora)->format('H:m');
        $this->Turno = $request->Turno;
        $this->Trama = json_encode($request->Trama);
        $this->FechaRegistro = now();
        
        $this->save();

        $this->saveMedico($request);
        $this->saveResponsableRegistro();

    }

    public function saveMedico($request){

        $this->ResponsableMedico->IdEmpleado = $request->Medico['IdEmpleado'];
        $this->ResponsableMedico->CodigoDocumento = $request->Medico['CodigoDocumento'];
        $this->ResponsableMedico->NroDocumento = $request->Medico['NroDocumento'];
        $this->ResponsableMedico->ApellidoPaterno = $request->Medico['ApellidoPaterno'];
        $this->ResponsableMedico->ApellidoMaterno = $request->Medico['ApellidoMaterno'];
        $this->ResponsableMedico->Nombres = $request->Medico['Nombres'];
        $this->ResponsableMedico->CodigoProfesion = $request->Medico['CodigoProfesion'];
        $this->ResponsableMedico->CodigoColegio = $request->Medico['CodigoColegio'];
        $this->ResponsableMedico->CodigoSexo = $request->Medico['CodigoSexo'];
        $this->ResponsableMedico->FechaNacimiento = $request->Medico['FechaNacimiento'];
        $this->ResponsableMedico->save();


    }

    public function saveResponsableRegistro(){

        $empleado = Empleado::find(userId());
        $this->ResponsableRegistro->IdEmpleado = $empleado->IdEmpleado;
        $this->ResponsableRegistro->CodigoDocumento = $empleado->TipoDocumento->CodigoRefcon;
        $this->ResponsableRegistro->NroDocumento = $empleado->NroDocumento;
        $this->ResponsableRegistro->ApellidoPaterno = $empleado->ApellidoPaterno;
        $this->ResponsableRegistro->ApellidoMaterno = $empleado->ApellidoMaterno;
        $this->ResponsableRegistro->Nombres = $empleado->Nombres;
        $this->ResponsableRegistro->CodigoProfesion = $empleado->TipoEmpleado->ProfesionRefcon->Codigo;
        $this->ResponsableRegistro->CodigoColegio = $empleado->TipoEmpleado->ProfesionRefcon->CodigoColegio;
        $this->ResponsableRegistro->CodigoSexo = $empleado->IdTipoSexo==1? 'M': ($empleado->IdTipoSexo==2? 'F': null);
        $this->ResponsableRegistro->FechaNacimiento = $empleado->FechaNacimiento;
        $this->ResponsableRegistro->save();

    }


    public function enviar($request){

        $trama = $this->trama($request);
        $res = (new RefconServiceImpl())->recibirCita($trama);
        
        if($res['success']){
            $request->Trama = $trama;
            $this->saveData($request);
        }
        return $res;

    }

    public function enviarByAtencion(Atencion $atencion){ // se usa desde la admision tambien

        $res = (new RefconServiceImpl())->recibirCita($atencion->buildTramaRecibirCita());
        
        if(!$res['success']){
            $this->saveData(self::formatForm($atencion));
        }
        return $res;

    }

    public static function formatForm(Atencion $atencion){
        
        $trama = $atencion->buildTramaRecibirCita();
        $medicoEmpleado = $atencion->MedicoIngreso->Empleado;

        return (Object)[
            'IdAtencion' => $atencion->IdAtencion,
            'CodigoIpressOrigen' => $trama['codUnicoDestino'],
            'IdReferenciaOrigen' => $trama['idReferencia'] ?? 12345678,
            'NroReferenciaOrigen' => $atencion->DatosAdicionales->NroReferenciaOrigen,
            'IdServicio' => $atencion->IdServicioIngreso,
            'Fecha' => $atencion->FechaIngreso,
            'Hora' => $atencion->HoraIngreso,
            'Turno' => $trama['datosCita']['turno'],
            'Trama' => $trama,
            'Medico' => [
                'IdEmpleado' => $medicoEmpleado->IdEmpleado,
                'CodigoDocumento' => $medicoEmpleado->TipoDocumento->CodigoRefcon,
                'NroDocumento' => $medicoEmpleado->NroDocumento,
                'ApellidoPaterno' => $medicoEmpleado->ApellidoPaterno,
                'ApellidoMaterno' => $medicoEmpleado->ApellidoMaterno,
                'Nombres' => $medicoEmpleado->Nombres,
                'CodigoProfesion' => $medicoEmpleado->TipoEmpleado->ProfesionRefcon->Codigo,
                'CodigoColegio' => $medicoEmpleado->TipoEmpleado->ProfesionRefcon->CodigoColegio,
                'CodigoSexo' => $medicoEmpleado->IdTipoSexo==1? 'M': ($medicoEmpleado->IdTipoSexo==2? 'F': null),
                'FechaNacimiento' => $medicoEmpleado->FechaNacimiento,
            ]

        ];

    }

    public function trama($data){

        $empleado = Empleado::find(userId());

        $servicio = Servicio::find($data->IdServicio);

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
                'idcolegio' => $empleado->TipoEmpleado->ProfesionRefcon->CodigoColegio,
                'idprofesion' => $empleado->TipoEmpleado->ProfesionRefcon->Codigo,
            ],
        ];

        return $trama;
    }

}