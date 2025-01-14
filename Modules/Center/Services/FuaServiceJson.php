<?php

namespace Modules\Center\Services;

use App\SIGH\Models\Common\Empleado;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Modules\SISPRO\Models\Fua;
use Modules\SISPRO\Models\Maestra\CategoriaEess;

class FuaServiceJson
{
    public $urlBase = 'https://desarrollo15.sis.gob.pe/api/v1';
    
    public Fua $fua;

    public function getCredenciales()
    {
        return [
            'usuario' => "setisis",
            'contrasena' => "1234",
            'ip' => "190.119.93.164"
        ];
    }

    public function getToken()
    {
        $res = Http::post($this->urlBase . '/autenticacion/login', $this->getCredenciales());
        $token = $res->json()['data']['token'] ?? null;

        if($token == null) {
            throw new \Exception('No se pudo obtener el token de autenticación');
        }

        return $token;
    }

    public function setFua(Fua $fua)
    {
        $this->fua = $fua;
    }

    public function send($payload)
    {
        $token = $this->getToken();

        return Http::withToken($token)
            ->post($this->urlBase . '/recepcion/procesa-fua', $payload);
    }

    public function checkStatus($guid)
    {
        $token = $this->getToken();

        return Http::withToken($token)
            ->post($this->urlBase . '/consulta/obtener-estado-fua', [
                'guid' => $guid
            ]);
    }

    public function build()
    {
        $trama = [];
        $trama = $this->buildAtencion();
        $trama['atDiagnosticos'] = $this->buildDiagnosticos();
        $trama['atInsumos'] = $this->buildInsumos();
        $trama['atMedicamentos'] = $this->buildMedicamentos();
        $trama['atProcedimientos'] = $this->buildProcedimientos();
        $trama['atServMatInfantiles'] = $this->buildSmis();

        // TODO: No supported yet
        // $trama['atRecienNacidos'] = [];
        // $trama['atServAdicionales'] = [];
        // $trama['atTransportes'] = [];
        // $trama['atViaticos'] = [];
        // $trama['atOtrosGastos'] = [];

        return [
            'atencion' => [$trama],
        ];
    }

    public function buildAtencion()
    {
        $puntoDigitacion = parametro(304);
        $categoriaEess = CategoriaEess::find(parametro(303));
        $appVersion = env('APP_VERSION', '1.0.0');

        $nombres = trim(implode(' ', [
            $this->fua->PrimerNombre,
            $this->fua->OtrosNombres,
        ]));

        // $digitador = Empleado::find(auth()->id());
        $digitador = Empleado::where('NroDocumento', '72918104')->first();

        return [
            "idAtencion" => $this->fua->IdFua,
            "loteFua" => $this->fua->Lote,
            "nroFua" => $this->fua->Correlativo,
            "renipress" => str_pad($this->fua->ipress->Codigo, 8, '0', STR_PAD_LEFT),
            "idCategoria" => $categoriaEess->IdCategoriaEess,
            "nivel" => $categoriaEess->Nivel,
            "idPuntoDigitacion" => $puntoDigitacion,
            "idComponente" => "1", // TODO,

            "idDisaAsegurado" => $this->fua->AfiliacionDisa,
            "idLoteAsegurado" => $this->fua->AfiliacionTipoFormato,
            "idCorrelativoAsegurado" => $this->fua->AfiliacionNroFormato,
            "idSecuenciaAsegurado" => trim($this->fua->AfiliacionNroIntegrante)===''? '0' : $this->fua->AfiliacionNroIntegrante,
            "idTablaAsegurado" => $this->fua->AfiliacionCodigo,
            "idContratoAsegurado" => $this->fua->IdSiasis,
            "idPlan" => $this->fua->AfiliacionIdPlan,

            "idGrupoPoblacional" => null,
            "idTipoDocAsegurado" => (string) $this->fua->IdTipoDocumento,
            "numDocAsegurado" => $this->fua->NumeroDocumento,
            "apePaterno" => $this->fua->ApellidoPaterno,
            "apeMaterno" => $this->fua->ApellidoMaterno,
            "nombres" => $nombres,
            // "fecNac" => $this->fua->FechaNacimiento->format('Y-m-d'),
            "fecNac" => $this->fua->FechaNacimiento->setTimezone('UTC')->format('Y-m-d\TH:i:s.v\Z'),
            "idSexo" => (string) $this->fua->IdSexo,
            "idUbigeo" => $this->fua->IdDistritoDomicilio,

            "historiaClinica" => $this->fua->NumeroHistoria,
            "idTipoAtencion" => (string) $this->fua->IdTipoAtencion,
            "idCondicionMaterna" => (string) $this->fua->IdCondicionMaterna,
            "idModalidadAtencion" => (string) $this->fua->IdModalidadAtencion,
            "nroAutorizacion" => $this->fua->CpAutorizacion,
            "montoAutorizado" => $this->fua->CpMonto,
            "fecHoraAtencion" => $this->fua->FechaAtencion->setTimezone('UTC')->format('Y-m-d\TH:i:s.v\Z'),
            "renipressReferencia" => $this->fua->OrigenRefRenaes? str_pad($this->fua->OrigenRefRenaes, '10', '0', STR_PAD_LEFT): null,
            "nroHojaReferencia" => $this->fua->OrigenRefNumero,
            "idServicio" => (string) $this->fua->CodigoPrestacion,
            "idOrigenPersonal" => (string) $this->fua->PersonalAtiende,
            "idLugarAtencion" => (string) $this->fua->IdLugarAtencion,
            "idDestinoAsegurado" => (string) $this->fua->IdDestinoAsegurado,
            "fecIngresoHospitalizacion" => null,
            "fecAltaHospitalizacion" => null,

            "renipressContraReferencia" => $this->fua->DestinoRefRenaes,
            "nroHojaContraReferencia" => $this->fua->DestinoRefNumero,
            "fecParto" => $this->fua->FechaParto? $this->fua->FechaParto->setTimezone('UTC')->format('Y-m-d\TH:i:s.v\Z'): null,
            "idGrupoRiesgo" => "00",
            "fecFallecimiento" => $this->fua->FechaFallecimiento? $this->fua->FechaFallecimiento->setTimezone('UTC')->format('Y-m-d\TH:i:s.v\Z'): null,
            "renipressOfertaFlexible" => $this->fua->CodigoOfertaFlexible,
            
            "idEtnia" => $this->fua->IdEtnia,
            "idIafas" => null,
            "idCodigoIafas" => null,
            "idUps" => $this->fua->CodigoUps,
            "fecCorteAdministrativo" => $this->fua->FechaCorteAdmin? $this->fua->FechaCorteAdmin->setTimezone('UTC')->format('Y-m-d\TH:i:s.v\Z'): null,
            "idUdr" => $this->fua->VincUdrAutoFormat,
            "loteAutorizaVinculado" => $this->fua->VincLoteAutoFormat,
            "nroAutorizaVinculado" => $this->fua->VincNroAutoFormat,
            "disaFuaVinculado" => $this->fua->VincDisaFuaFormat,
            "loteFuaVinculado" => $this->fua->VincLoteFuaFormat,
            "nroFuaVinculado" => $this->fua->VincNroFuaFormat,

            "idTipoDocRespAte" => (string) $this->fua->fuaResponsable->IdTipoDocumento,
            "numDocRespAte" => $this->fua->fuaResponsable->NumeroDocumento,
            "idTipoPersonalSalud" => $this->fua->fuaResponsable->IdTipoPersonal,
            "idEspecialidadRespAte" => $this->fua->fuaResponsable->IdEspecialidad,
            "esEgresadoRespAte" => (string) $this->fua->fuaResponsable->EsEgresado,
            "colegiaturaRespAte" => $this->fua->fuaResponsable->Colegiatura,
            "rneRespAte" => $this->fua->fuaResponsable->Rne,

            "idTipoDocDigitador" => (string) $digitador->TipoDocumento->CodigoSIS,
            "numDocDigitador" => $digitador->NroDocumento,
            "fecHoraRegistro" => $this->fua->FechaAtencion->setTimezone('UTC')->format('Y-m-d\TH:i:s.v\Z'),
            "observacion" =>  $this->fua->Observacion ===null ? null: str_replace(["\r", "\n"], " ", $this->fua->Observacion),
            "versionAplicativo" => $appVersion,

            "codigoAcreditacion" => null,
            "fecHoraIniFuaAdm" => null,
            "fecHoraFinFuaAdm" => null,
            "idMotivoIngresoCasaMaterna" => null,
            "idCasaMaterna" => null,
            "fecHoraCrea" => now()->setTimezone('UTC')->format('Y-m-d\TH:i:s.v\Z'),
            "idEstado" => null,
            "esObservado" => null,
        ];
    }

    public function buildDiagnosticos()
    {
        return $this->fua->fuaDiagnosticos->map(function($detalle) {
            return [
                "codigo" => $detalle->CodigoDx,
                "nroDiagnostico" => (int) $detalle->NumeroDx,
                "tipoMovimiento" => $detalle->TipoIE,
                "tipoDiagnostico" => $detalle->CodigoDPR
                // "tipoDiagnostico" => $detalle->TipoDPR
            ];
        })->toArray();
    }

    public function buildInsumos()
    {
        return $this->fua->fuaInsumos->map(function($detalle) {
            return [
                "codigo" => $detalle->Codigo,
                "nroDiagnostico" => $detalle->NumeroDx,
                "cantPrescrita" => $detalle->CantidadPrescrita,
                "cantEntregada" => $detalle->CantidadEntregada,
                "lote" => '-',
                "nroSerie" => '-',
                "registroSanitario" => '-',
                "fecVencimiento" => '-',
                "contieneOtrosDatos" => '-',
            ];
        })->toArray();
    }

    public function buildMedicamentos()
    {
        return $this->fua->fuaMedicamentos->map(function($detalle) {
            return [
                'codigo' => $detalle->Codigo,
                'nroDiagnostico' => $detalle->NumeroDx,
                'cantPrescrita' => $detalle->CantidadPrescrita,
                'cantEntregada' => $detalle->CantidadEntregada,
                'fecPetitorio' => Carbon::create(2024, 1, 1)->setTimezone('UTC')->format('Y-m-d\TH:i:s.v\Z'), // TODO: fecha de prueba
                'nroDocPetitorio' => '-',
                'lote' => '-',
                'nroSerie' => '-',
                'registroSanitario' => '-',
                'fecVencimiento' => '-',
                'contieneOtrosDatos' => '-',
            ];
        })->toArray();
    }
    
    public function buildProcedimientos()
    {
        return $this->fua->fuaProcedimientos->map(function($detalle) {
            return [
                //'codigo' => $detalle->Codigo,
                'codigo' => $detalle->CodigoCPMS,
                'nroDiagnostico' => $detalle->NumeroDx,
                'cantPrescrita' => $detalle->CantidadPrescrita,
                'cantEntregada' => $detalle->CantidadEjecutada,
                'resultado' => trim($detalle->Resultado)===''? '-': $detalle->Resultado,
            ];
        })->toArray();
    }

    public function buildSmis()
    {
        return $this->fua->fuaSmis->map(function($detalle) {
            return [
                'codigo' => $detalle->Codigo,
                'resultado' => $detalle->Resultado,
            ];
        })->toArray();
    }
}