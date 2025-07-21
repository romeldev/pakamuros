<?php

namespace Modules\Susalud\Services;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Modules\Susalud\Models\Acreditacion;

class AcreditacionService
{
    protected CatalogoService $catalogoService;
    protected AutorizacionService $autorizacionService;

    public function __construct(CatalogoService $catalogoService, AutorizacionService $autorizacionService)
    {
        $this->catalogoService = $catalogoService;
        $this->autorizacionService = $autorizacionService;
    }

    public function findByDocumento(string $coAseguradora, Carbon $fechaAtencion, string $tiDocumento,  string $nuDocumento, bool $autorizado = false): ?Acreditacion
    {
        return Acreditacion::where('CO_ASEGURADORA', $coAseguradora)
            ->whereDate('FECHA_ATENCION', $fechaAtencion)
            ->where('ID_TIPO_DOCUMENTO', $tiDocumento)
            ->where('NRO_DOCUMENTO', $nuDocumento)
            ->when($autorizado === true, function ($query) {
                $query->whereNotNull('NRO_AUTORIZACION');
            })
            ->first();
    }

    public function findByApellidosNombres(string $coAseguradora, Carbon $fechaAtencion, string $paterno,  string $materno, string $nombres, bool $autorizado = false): ?Acreditacion
    {
        return Acreditacion::where('CO_ASEGURADORA', $coAseguradora)
            ->whereDate('FECHA_ATENCION', $fechaAtencion)
            ->where('APELLIDO_PATERNO', $paterno)
            ->where('APELLIDO_MATERNO', $materno)
            ->where('NOMBRES', $nombres)
            ->when($autorizado === true, function ($query) {
                $query->whereNotNull('NRO_AUTORIZACION');
            })
            ->first();
    }

    public function dailyRequestAcreditacion(int $idPaciente, Carbon $fechaAtencion, string $coAseguradora): ?Acreditacion
    {
        return Acreditacion::where('ID_PACIENTE', $idPaciente)
            ->whereDate('FECHA_ATENCION', $fechaAtencion)
            ->where('CO_ASEGURADORA', $coAseguradora)
            ->first();
    }

    public function findPacientByDocumento(string $idTipoDocumento, string $nroDocumento): ?Paciente
    {
        return Paciente::where('NroDocumento', $nroDocumento)
            ->where('IdDocIdentidad', $idTipoDocumento)
            ->first();
    }


    public function registerRequestFormSol(array $data): Acreditacion
    {
        // buscar paciente por documento
        $paciente = $this->findPacientByDocumento(
            $data['tiDoPaciente'],
            $data['nuDoPaciente']
        );

        return $this->registerRequest(
            $data['idReceptor'],
            now(),
            $data['tiDoPaciente'],
            $data['nuDoPaciente'],
            $data['apPaternoPaciente'],
            $data['apMaternoPaciente'],
            $data['noPaciente'],
            $paciente->IdPaciente ?? null, // ID_PACIENTE no disponible en este contexto
            auth()->id() // ID_REGISTRADOR
        );
    }

    public function registerRequest(
        string $coAseguradora,
        Carbon $fechaAtencion,
        string $idTipoDocumento,
        string $nroDocumento,
        string $apellidoPaterno,
        string $apellidoMaterno,
        string $nombres,
        ?int $idPaciente,
        ?int $idRegistrador
    ): Acreditacion {

        $apellidosNombres = Common::buildApellidosNombres(
            $apellidoPaterno,
            $apellidoMaterno,
            $nombres
        );

        $acreditacion = new Acreditacion();
        $acreditacion->STATUS = Acreditacion::STATUS_PENDIENTE;
        $acreditacion->TYPE = Acreditacion::TYPE_API;
        $acreditacion->CO_ASEGURADORA = $coAseguradora;
        $acreditacion->FECHA_ATENCION = $fechaAtencion;
        $acreditacion->ID_TIPO_DOCUMENTO = $idTipoDocumento;
        $acreditacion->NRO_DOCUMENTO = $nroDocumento;
        $acreditacion->APELLIDO_PATERNO = $apellidoPaterno;
        $acreditacion->APELLIDO_MATERNO = $apellidoMaterno;
        $acreditacion->NOMBRES = $nombres;
        $acreditacion->ID_PACIENTE = $idPaciente;
        $acreditacion->ID_REGISTRADOR = $idRegistrador;
        $acreditacion->APELLIDOS_NOMBRES = $apellidosNombres;
        $acreditacion->save();
        return $acreditacion;
    }

    public function registerResponse(
        $acreditacion,
        array $response,
        array $request
    ): Acreditacion {

        if (!$acreditacion instanceof Acreditacion) {
            $acreditacion = Acreditacion::find($acreditacion);
            if (!$acreditacion) {
                throw new \Exception("Acreditacion not found with ID: {$acreditacion}");
            }
        }

        $coError = $response['coError'] ?? null;
        if ($coError === 'A') {
            $feAutorizacion = Carbon::createFromFormat('YmdHis', $response['feTransaccion'] . $response['hoTransaccion']);
            $acreditacion->STATUS = Acreditacion::STATUS_AUTORIZADA;
            $acreditacion->NRO_AUTORIZACION = $response['nuAutorizacion'];
            $acreditacion->FECHA_AUTORIZACION = $feAutorizacion->format('Y-m-d');
            $acreditacion->HORA_AUTORIZACION = $feAutorizacion->format('h:i:s');
            $acreditacion->CO_AFILIACION = $request['coAfPaciente'];
        } else {
            $acreditacion->STATUS = Acreditacion::STATUS_ERROR;
            $acreditacion->STATUS_MESSAGE = $resAuth['coError'] ?? 'Error desconocido';
        }

        $acreditacion->ID_TRANSACTION = (int) $response['idCorrelativo'];
        $acreditacion->REQ_SOL = $request;
        $acreditacion->save();

        return $acreditacion;
    }

    public function registerFromPaciente(int $idPaciente, Carbon $fechaAtencion, string $coAseguradora, int $idRegistrador): ?Acreditacion
    {
        $paciente = Paciente::where('IdPaciente', $idPaciente)->first();

        if ($paciente === null) {
            throw new \Exception("Paciente not found with ID: {$idPaciente}");
        }

        // verificar si ya existe una "solicitud de acreditacion" en la ASEGURADORA para el PACIENTE en la FECHA DE ATENCION
        // $exists = $this->dailyRequestAcreditacion($idPaciente, $fechaAtencion, $coAseguradora,);
        // if ($exists) return null;

        return $this->registerRequest(
            $coAseguradora,
            $fechaAtencion,
            $paciente->IdDocIdentidad,
            $paciente->NroDocumento,
            $paciente->ApellidoPaterno,
            $paciente->ApellidoMaterno,
            $paciente->Nombres,
            $paciente->IdPaciente,
            $idRegistrador // ID_REGISTRADOR
        );
    }

    public function registerFromAtencion(int $idAtencion, int $idRegistrador): ?Acreditacion
    {
        $atencion = Atencion::where('IdAtencion', $idAtencion)->first();

        if ($atencion === null) {
            throw new \Exception("Atencion not found with ID: {$idAtencion}");
        }

        $coAseguradora = $atencion->tipoFinanciamiento->CodigoIafas ?? null;
        if (!$coAseguradora) {
            Log::warning("No se registro la acreditacion para la atencion {$idAtencion}, porque no se pudo determinar el coIafas");
        }

        $acreditacion = $this->registerFromPaciente(
            $atencion->IdPaciente,
            $atencion->FechaIngreso,
            $coAseguradora,
            $idRegistrador
        );

        if($atencion->FechaIngreso->isToday()) {
            $result = $this->autorizacionService->generate(
                $acreditacion->CO_ASEGURADORA,
                $acreditacion->ID_TIPO_DOCUMENTO,
                $acreditacion->NRO_DOCUMENTO
            );

            if ($result['status']) {
                $acreditacion = $this->registerResponse(
                    $acreditacion,
                    $result['resAuth'],
                    $result['reqSol']
                );
            } else {
                $acreditacion->STATUS = Acreditacion::STATUS_ERROR;
                $acreditacion->STATUS_MESSAGE = $result['error'];
                $acreditacion->save();
            }
        }

        return $acreditacion;
    }

    public function registerResponseAutorization(Acreditacion $acreditacion, array $response, ?array $meta = []): Acreditacion
    {
        $idCorrelativo = (int) $response['idCorrelativo'];

        $acreditacion->STATUS = Acreditacion::STATUS_AUTORIZADA;
        $acreditacion->ID_TRANSACTION = $idCorrelativo;
        $acreditacion->NRO_AUTORIZACION = $response['nuAutorizacion'] ?? '';
        $acreditacion->FECHA_AUTORIZACION = Carbon::createFromFormat('YmdHis', $response['feTransaccion'] . $response['hoTransaccion']);
        $acreditacion->CO_AFILIACION = $response['coAfTitular'] ?? '';
        $acreditacion->REQ_META = $meta;
        $acreditacion->save();
        return $acreditacion;
    }

    public function delete(Acreditacion $acreditacion): Acreditacion
    {
        if ($acreditacion->NRO_AUTORIZACION) {
            throw new Exception('No se puede eliminar una acreditación con autorización registrada.');
        }

        $acreditacion->STATUS = Acreditacion::STATUS_CANCELADO;
        $acreditacion->save();
        return $acreditacion;
    }
}
