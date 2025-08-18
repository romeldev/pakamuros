<?php

namespace Modules\Susalud\Services;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\TipoServicio;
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

    public function dailyRequestAcreditacion(string $coAseguradora, Carbon $fechaAtencion, int $idPaciente): ?Acreditacion
    {
        return Acreditacion::query()
            ->where('CO_ASEGURADORA', $coAseguradora)
            ->whereDate('FECHA_ATENCION', $fechaAtencion)
            ->where('ID_PACIENTE', $idPaciente)
            ->first();
    }

    public function findPacientByDocumento(string $idTipoDocumento, string $nroDocumento): ?Paciente
    {
        return Paciente::where('NroDocumento', $nroDocumento)
            ->whereHas('DocIdentidad', function ($query) use ($idTipoDocumento) {
                $query->where('CodigoSuSalud', $idTipoDocumento);
            })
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
        $fechaAtencion,
        string $idTipoDocumento,
        string $nroDocumento,
        string $apellidoPaterno,
        string $apellidoMaterno,
        string $nombres,
        ?int $idPaciente = null,
        ?int $idRegistrador = null,
        ?int $prioridad = null
    ): Acreditacion {
        
        $apellidosNombres = Common::buildApellidosNombres(
            $apellidoPaterno,
            $apellidoMaterno,
            $nombres
        );


        if (!$prioridad) {
            $prioridad = 1;
        }

        if (!$idRegistrador) {
            if (auth()->check()) {
                $idRegistrador = auth()->id();
            }
        }

        if (!$idPaciente) {
            $paciente = $this->findPacientByDocumento($idTipoDocumento, $nroDocumento);
            if ($paciente) {
                $idPaciente = $paciente->IdPaciente;
            }
        }

        // verificar si fechaAtencion es una instancia de carbon
        if (!$fechaAtencion instanceof Carbon) {
            $fechaAtencion = Carbon::parse($fechaAtencion);
        }

        $acreditacion = new Acreditacion();
        $acreditacion->PRIORIDAD = $prioridad;
        $acreditacion->ESTADO = Acreditacion::ESTADO_PENDIENTE;
        $acreditacion->TIPO = Acreditacion::TIPO_API;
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

        $error = $this->catalogoService->getErrorSolicitudByTipoAndCodigo(
            $response['coError'] ?? null,
            $response['inCoErrorEncontrado'] ?? null
        );

        if ($error['CO_ERRORTIPO'] == 'A') {
            $feAutorizacion = Carbon::createFromFormat('YmdHis', $response['feTransaccion'] . $response['hoTransaccion']);
            $acreditacion->ESTADO = Acreditacion::ESTADO_AUTORIZADA;
            $acreditacion->ESTADO_MENSAJE = $error['DE_ERRORACRE'];
            $acreditacion->NRO_AUTORIZACION = $response['nuAutorizacion'];
            $acreditacion->FECHA_AUTORIZACION = $feAutorizacion->format('Y-m-d');
            $acreditacion->HORA_AUTORIZACION = $feAutorizacion->format('h:i:s');
            $acreditacion->CO_AFILIACION = $request['coAfPaciente'];
        } else {
            $this->registerError(
                $acreditacion,
                $error['DE_ERRORACRE'] ?? 'Error desconocido'
            );
        }

        $acreditacion->ID_TRANSACCION = (int) $response['idCorrelativo'];
        $acreditacion->REQ_SOL = $request;
        $acreditacion->save();

        return $acreditacion;
    }

    public function registerError(
        $acreditacion,
        string $mensaje
    ): Acreditacion {

        if (!$acreditacion instanceof Acreditacion) {
            $acreditacion = Acreditacion::find($acreditacion);
            if (!$acreditacion) {
                throw new \Exception("Acreditacion no encontrada con ID: {$acreditacion}");
            }
        }

        $acreditacion->ESTADO = Acreditacion::ESTADO_ERROR;
        $acreditacion->ESTADO_MENSAJE = $mensaje;
        $acreditacion->save();

        return $acreditacion;
    }

    public function registerFromPaciente(string $coAseguradora, $fechaAtencion, int $idPaciente, ?int $idRegistrador = null, ?int $prioridad = null): ?Acreditacion {
        $paciente = Paciente::where('IdPaciente', $idPaciente)->first();

        if ($paciente === null) {
            throw new \Exception("Paciente no encontrado con ID: {$idPaciente}");
        }

        if(!$paciente->DocIdentidad->CodigoSuSalud) {
            Log::channel('dev')->error("El DocIdentidad ({$paciente->IdDocIdentidad}) del Paciente ({$paciente->IdPaciente}) no tiene configurado el TipoDocumento SUSALUD");
            return null;
        // throw new \Exception("El IdDocIdentidad ({$paciente->IdDocIdentidad}) del paciente no tiene un código válido en SUSALUD");
        }

        // verificar si ya existe una "solicitud de acreditacion" en la ASEGURADORA para el PACIENTE en la FECHA DE ATENCION
        $exists = $this->dailyRequestAcreditacion($coAseguradora, $fechaAtencion, $idPaciente);
        if ($exists) {
            Log::channel('dev')->info("Ya existe una acreditación para el paciente ID: {$idPaciente} en la fecha {$fechaAtencion->toDateString()} con aseguradora {$coAseguradora}");
            return $exists;
        }

        return $this->registerRequest(
            $coAseguradora,
            $fechaAtencion,
            // $paciente->IdDocIdentidad,
            $paciente->DocIdentidad->CodigoSuSalud,
            $paciente->NroDocumento,
            $paciente->ApellidoPaterno,
            $paciente->ApellidoMaterno,
            $paciente->Nombres,
            $paciente->IdPaciente,
            $idRegistrador,
            $prioridad
        );
    }

    public function registerFromAtencion($atencion, $fechaAtencion = null, ?int $idRegistrador = null, ?int $prioridad = null): ?Acreditacion
    {
        if (!$atencion instanceof Atencion) {
            $atencion = Atencion::find($atencion);
            if (!$atencion) {
                throw new \Exception("Atencion no encontrada con ID: {$atencion}");
            }
        }


        // no se puede una solicitud de acreditacion para fechas pasadas
        $now = Carbon::now();

        if(!$fechaAtencion) {
            if( $atencion->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA) {
                $fechaAtencion = $atencion->FechaIngreso;
            }else {
                $fechaAtencion = now();
            }
        }else {
            if(!$fechaAtencion instanceof Carbon) {
                $fechaAtencion = Carbon::createFromFormat('Y-m-d', $fechaAtencion);
            }else {
                $fechaAtencion = $fechaAtencion->copy();
            }
        }

        if ($fechaAtencion->toDateString() < $now->toDateString()) {
            Log::channel('dev')->warning("No se puede registrar una solicitud de acreditación para la fecha ({$fechaAtencion->toDateString()}) de atención ({$atencion->IdAtencion}) que es anterior a hoy ({$now->toDateString()})");
            return null;
        }

        $coAseguradora = $atencion->TipoFinanciamiento->CodigoIafas ?? null;
        if (!$coAseguradora) {
            Log::channel('dev')->warning("El TipoFinanciamiento ({$atencion->IdTipoFinanciamiento}) de la Atencion ({$atencion->IdAtencion}) no registra acreditacion");
            return null;
        }

        if(!$prioridad) {
            // obtener la prioridad por el tipo de servicio de la atencion
            $tipoServicio = $atencion->IdTipoServicio;
            switch($tipoServicio) {
                case 1: // consulta externa
                    $prioridad = 3;
                    break;
                case 2: // emergencia
                    $prioridad = 1;
                    break;
                case 3: // hospitalizacion
                    $prioridad = 2;
                    break;
                default:
                    $prioridad = null;
                    break;
            }
        }

        $acreditacion = $this->registerFromPaciente(
            $coAseguradora,
            $fechaAtencion,
            $atencion->IdPaciente,
            $idRegistrador,
            $prioridad
        );

        return $acreditacion;
    }

    public function registerResponseAutorization(Acreditacion $acreditacion, array $response, ?array $meta = []): Acreditacion
    {
        $idCorrelativo = (int) $response['idCorrelativo'];

        $acreditacion->ESTADO = Acreditacion::ESTADO_AUTORIZADA;
        $acreditacion->ID_TRANSACCION = $idCorrelativo;
        $acreditacion->NRO_AUTORIZACION = $response['nuAutorizacion'] ?? '';
        $acreditacion->FECHA_AUTORIZACION = Carbon::createFromFormat('YmdHis', $response['feTransaccion'] . $response['hoTransaccion']);
        $acreditacion->CO_AFILIACION = $response['coAfTitular'] ?? '';
        $acreditacion->REQ_META = $meta;
        $acreditacion->save();
        return $acreditacion;
    }

    public function delete(Acreditacion $acreditacion): void
    {
        if ($acreditacion->NRO_AUTORIZACION) {
            throw new Exception('No se puede eliminar una acreditación con autorización registrada.');
        }

        // $acreditacion->ESTADO = Acreditacion::ESTADO_CANCELADO;
        // $acreditacion->save();

        $acreditacion->delete();
    }

    public function generateAutorizacion($acreditacion): Acreditacion
    {
        if (!$acreditacion instanceof Acreditacion) {
            $acreditacion = Acreditacion::find($acreditacion);
            if (!$acreditacion) {
                throw new \Exception("Acreditación no encontrada con ID: {$acreditacion}");
            }
        }

        // Verificar si la fecha de atención es igual a hoy
        $now = Carbon::now();
        // $now = Carbon::createFromFormat('Y-m-d', '2025-07-31'); // TODO: testing purpose
        $fechaAtencion = $acreditacion->FECHA_ATENCION;
        if (!$fechaAtencion->isSameDay($now)) {
            Log::channel('dev')->info("La fecha de atención ({$fechaAtencion->toDateString()}) de la Acreditación ({$acreditacion->ID}) no es igual a hoy ({$now->toDateString()}).");
            return $acreditacion;
        }

        // Verificar si la acreditacion no tiene codigo de autorización
        if ($acreditacion->NRO_AUTORIZACION) {
            Log::channel('dev')->info("La acreditación ({$acreditacion->ID}) ya tiene código de autorización: {$acreditacion->NRO_AUTORIZACION}");
            return $acreditacion;
        }


        $startTime = microtime(true); // ⏱️ Inicio

        $data = $this->autorizacionService->generate(
            $acreditacion->CO_ASEGURADORA,
            $acreditacion->ID_TIPO_DOCUMENTO,
            $acreditacion->NRO_DOCUMENTO
        );

        

        if ($data['status']) {
            $acreditacion = $this->registerResponse(
                $acreditacion,
                $data['resAuth'],
                $data['reqSol']
            );
        } else {
            $acreditacion = $this->registerError(
                $acreditacion,
                $data['error']
            );
        }



        $endTime = microtime(true); // ⏱️ Fin
        $duration = round($endTime - $startTime, 3); //

        Log::channel('dev')->info('⏱️ Tiempo Autorizacion', [
            'id' => $acreditacion->ID,
            'duration' => $duration, // ⏱️ Tiempo total
            'estado' => $acreditacion->ESTADO ?? null,
            'mensaje' => $acreditacion->ESTADO_MENSAJE ?? null,
        ]);

        return $acreditacion;
    }
}
