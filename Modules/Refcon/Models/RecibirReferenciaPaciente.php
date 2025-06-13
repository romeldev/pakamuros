<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use Modules\Common\Models\Empleado;
use Carbon\Carbon;
use Modules\Refcon\Services\RefconServiceImpl;

class RecibirReferenciaPaciente extends ModelBase {

    protected $table = 'RefRecibirReferenciaPaciente';

    protected $primaryKey = 'IdRecibirReferenciaPaciente';

    public $timestamps = false;


    const SI = 'S';
    const NO = 'N';

    protected $fillable = [
        'IdAtencion',
        'CodigoRenipressDestino',
        'CondicionPaciente',
        'FechaCita',
        'Hora',
        'LlegoPaciente',
        'IdReferencia',
        'NroReferencia',
        'FechaRegistro',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'FechaCita' => 'date',
        'FechaRegistro' => 'datetime',
        'IdReferencia' => 'integer',
        
    ];

    public static function opcionesLlegoPaciente()
    {
        return collect([
            (object)['value' => self::SI, 'text' => 'Si'],
            (object)['value' => self::NO, 'text' => 'No'],
        ]);
    }

    public function getCondicionPacienteALEstabAttribute()
    {
        $value = self::opcionesLlegoPaciente()->firstWhere('value', $this->LlegoPaciente);
        return $value;
    }


    public function responsableRegistro(){
        return $this->hasOne(ServicioResponsable::class, 'IdServicio', 'IdRecibirReferenciaPaciente')
                    ->where('Servicio', ServicioResponsable::SERVICIO_RECIBIR_REFERENCIA_PACIENTE)
                    ->where('Tipo', ServicioResponsable::TIPO_REGISTRO)
                    ->withDefault(['Servicio' => ServicioResponsable::SERVICIO_RECIBIR_REFERENCIA_PACIENTE, 'Tipo' =>ServicioResponsable::TIPO_REGISTRO ]);
    }

    public function saveData($request){

        $this->IdAtencion = $request->IdAtencion;
        $this->CodigoRenipressDestino = $request->CodigoRenipressDestino;
        $this->CondicionPaciente = $request->Condicion;
        $this->IdReferencia = $request->IdReferencia;
        $this->NroReferencia = $request->NroReferencia;
        $this->FechaCita = $request->FechaCita;
        $this->Hora = Carbon::create($request->Hora)->format('H:m');
        $this->LlegoPaciente = $request->LlegoPaciente;
        $this->Trama = json_encode($request->Trama);
        $this->FechaRegistro = now();
        
        $this->save();
        $this->saveResponsableRegistro();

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
        $res = (new RefconServiceImpl())->recibirReferenciaPaciente($trama);
        
        if(!$res['success']){
            $request->Trama = $trama;
            $this->saveData($request);
        }
        return $res;

    }

    public function trama($data){

        $empleado = Empleado::find(userId());

        $trama = [
            'codigoRenipressDestino' => $data->CodigoRenipressDestino,
            'condicionPaciente' => $data->Condicion,
            'fechaCita' => Carbon::parse($data->FechaCita)->format('Y-m-d'),
            'horaCita' =>  Carbon::parse($data->Hora)->format('H:i'),
            'idReferencia' => $data->IdReferencia,
            'llegoPaciente' => $data->LlegoPaciente,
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