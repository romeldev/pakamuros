<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Medico;
use Modules\Common\Models\Empleado;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\Establecimiento;
use Carbon\Carbon;

class RecibirCita extends ModelBase {

    protected $table = 'RefRecibirCita';

    protected $primaryKey = 'IdRecibirCita';

    public $timestamps = false;

    protected $fillable = [
        'CodigoIpress',
        'IdReferencia',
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
        'Fecha' => 'date',
        'IdServicio' => 'integer',
        'IdMedico' => 'integer',
        'IdEmpleado' => 'integer',
    ];

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'IdMedico', 'IdMedico')->withDefault();
    }

    public function trama($data){

        $empleado = Empleado::find(userId());

        $servicio = Servicio::find($data->IdSercicio);

        $profesion = $empleado->Medico->Especialidad->ProfesionRefcon;

        $trama = [
            'codUnicoDestino' => $data->CodigoIpressOrigen,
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
                'fechaNacimiento' => $data->Medico['FechaNacimiento'],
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
                'fechaNacimiento' => $empleado->FechaNacimiento,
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

        return [
            'IdCuenta' => $atencion->IdCuenta,
            'NroReferenciaOrigen' => null,
            'IdReferenciaOrigen' => null,
            'CodigoIpressOrigen' => $ipressOrigen? $ipressOrigen->CodigoSusalud : null,
            'IdServicio' => null,
            'Fecha' => null,
            'Hora' => null,
            'Turno' => null,
            'Medico' => [
                'Nombres' => null,
                'ApellidoMaterno' => null,
                'ApellidoPaterno' => null,
                'FechaNacimiento' => null,
                'NroDocumento' => null,
                'CodigoSexo' => null,
                'CodigoDocumento' => null,
                'CodigoColegio' => null,
                'CodigoProfesion' => null,
            ]
            ];
        

    }
}