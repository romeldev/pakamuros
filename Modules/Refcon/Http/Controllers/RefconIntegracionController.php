<?php

namespace Modules\Refcon\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Routing\Controller;
use Modules\Common\Models\Empleado;
use Modules\Refcon\Http\Requests\BandejaReferidoEnviadoRequest;
use Modules\Refcon\Http\Requests\RecibirCitaRequest;
use Modules\Refcon\Services\RefconServiceImpl;

class RefconIntegracionController extends Controller
{
    public function bandejaEnviados(BandejaReferidoEnviadoRequest $request){

        $data = [
            'codUnicoOrigen' => $request->CodigoIpressOrigen,
            'upsOrigen' => $request->CodigoUpsOrigen,
            'fechaInicio' => Carbon::create($request->FechaInicio)->format('Ymd'),
            'fechaFin' => Carbon::create($request->FechaFin)->format('Ymd'),
            'limite' => $request->Limite,
            'pagina' => $request->Pagina,

        ];
        $servicio = new RefconServiceImpl();

        $res = $servicio->consultaBandejaReferidosEnviados($data);
        return response()->json($res);

    }

    public function recibirCita(RecibirCitaRequest $request){



    }

    public function tramaRecibirCita($data){
        $empleado = Empleado::find(userId());
        $profesion = $empleado->Medico->Especialidad->ProfesionRefcon;
        $trama = [
            'codUnicoDestino' => $data->CodigoIpressOrigen,
            'idReferencia' => $data->IdReferenciaOrigen,
            'datosCita' => [
                'consultorio' => $data->IdServicio,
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
    
}
