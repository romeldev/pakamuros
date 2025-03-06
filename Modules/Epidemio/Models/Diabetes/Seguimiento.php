<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\Distrito;
use App\SIGH\Models\Maestra\GradoInstruccion;
//use Composer\Cache;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Modules\Common\Models\Parametro;
use Modules\Epidemio\Events\SaveDiabetesEvent;

class Seguimiento extends ModelBase
{
    protected $table        = "DiabetesSeguimientos";
    protected $primaryKey   = "IdSeguimiento";

    protected $fillable     = [
        'EsControl',
        'EESS',
        'IdPaciente',
        'IdDistrito',
        'IdCuentaAtencion',
        'Edad',
        'TelefonoAcompanante',
        'IdGradoInstruccion',
        'Asegurado',
        'IdTipoSeguro',
        'OtroSeguro',
        'Enviado',
        'FechaEnvio',
        'HashResponse',
        'ApiResponse',
        'Alterado',
    ];

    protected $casts = [
        'EsControl' => 'boolean',
        'EESS' => 'string',
        'IdPaciente' => 'integer',
        'IdDistrito' => 'integer',
        'IdCuentaAtencion' => 'integer',
        'Edad' => 'integer',
        'IdGradoInstruccion' => 'integer',
        'Asegurado' => 'integer',
        'IdTipoSeguro' => 'integer',
        'TelefonoAcompanante' => 'string',
        'OtroSeguro' => 'string',
        'Enviado' => 'boolean',
        'FechaEnvio' => 'datetime',
        'Alterado' => 'boolean',
    ];

    public function getPuedeEnviarAttribute()
    {
        return $this->datosAdicionales->PuedeEnviar && $this->Alterado;
    }

    public function captacion()
    {
        return $this->hasOne(Captacion::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function gradoInstruccion()
    {
        return $this->belongsTo(GradoInstruccion::class, 'IdGradoInstruccion')->withDefault();
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente')->withDefault();
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdCuentaAtencion', 'IdCuentaAtencion')->withDefault();
    }

    public function laboratorio()
    {
        return $this->hasOne(Laboratorio::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function comorbilidad()
    {
        return $this->hasOne(Comorbilidad::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function complicacion()
    {
        return $this->hasOne(Complicacion::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function tratamiento()
    {
        return $this->hasOne(Tratamiento::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function datosAdicionales()
    {
        return $this->hasOne(DatoAdicional::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function seguimientos()
    {
        return $this->hasMany(Seguimiento::class, 'IdPaciente', 'IdPaciente')->where('IdSeguimiento', '!=', $this->IdSeguimiento);
    }

    public function tipoSeguro(){
        return $this->belongsTo(TipoSeguro::class, 'IdTipoSeguro')->withDefault();
    }

    public function distrito()
    {
        return $this->belongsTo(Distrito::class, 'IdDistrito')->withDefault();
    }


    public function saveData($request): Seguimiento
    {
        $this->IdPaciente = $request->IdPaciente;
        $this->IdDistrito = $request->IdDistrito;
        $this->IdCuentaAtencion = $request->IdCuentaAtencion;
        $this->EESS = $request->EESS;
        $this->Edad = $request->Edad;
        $this->TelefonoAcompanante = $request->TelefonoAcompanante;
        $this->IdGradoInstruccion = $request->IdGradoInstruccion;
        $this->Asegurado = $request->Asegurado;
        $this->IdTipoSeguro = $request->IdTipoSeguro;
        $this->OtroSeguro = $request->OtroSeguro;
        $this->EsControl = $request->EsControl;
        $this->Alterado = true;
        $this->save();
        $this->Paciente->Telefono = $request->Telefono;
        $this->Paciente->IdGradoInstruccion = $request->IdGradoInstruccion;
        $this->Paciente->save();
        return $this;
    }

    public function alterado(){
        $this->Alterado = true;
        $this->save();
        return $this;
    }

    public function send()
    {
        if ($this->EsControl) {
            $this->sendSeguimientoEvent();
        } else {
            $this->sendCaptacionEvent();
        }
        $this->Enviado = true;
        $this->Alterado = false;
        $this->FechaEnvio = now();
        $this->save();
        return $this;
    }

    public function getToken()
    {
              
        return Cache::remember('cdc_diabetes_token', now()->addSeconds(Cache::get('cdc_diabetes_token_ttl', 0) - 60), function (){

            $body = [
                "client_id" => Parametro::findKey('CDC_DIABETES.ClientId'),
                "client_secret" => Parametro::findKey('CDC_DIABETES.ClientSecret'),
                "grant_type" => Parametro::findKey('CDC_DIABETES.GrantType'),
            ];
            $url = Parametro::findKey('CDC_DIABETES.UrlAuth');
            $resp = Http::post($url, $body);
            
            if ($resp->failed()) {
                throw new \Exception((string) $resp->json());
            }

            /*if (!$resp['token_type'] || !$resp['access_token']) {
                throw new \Exception((string) $resp->json());
            }*/
            if (!isset($resp['token_type'], $resp['access_token'], $resp['expires_in'])) {
                throw new \Exception("Respuesta de la API inválida: " . json_encode($resp->json()));
            }
            //Guardar el tiempo de expiración en caché -- expresado en segundos
            Cache::put('cdc_diabetes_token_ttl', $resp['expires_in'], now()->addSeconds($resp['expires_in']));

            return $resp->json();

        }); 
    }

    public function sendCaptacionEvent($event = 'registrar')
    {
        $body = [
            "eess" => (string)$this->EESS,
            "histcli" => (string)$this->Paciente->NroDocumento,
            "apepat" => (string)$this->Paciente->ApellidoPaterno,
            "apemat" => (string)$this->Paciente->ApellidoMaterno,
            "nombres" => (string)$this->Paciente->Nombres,
            "sexo" => (string)$this->Paciente->IdTipoSexo,
            "fecha_nac" => (string)optional($this->Paciente->FechaNacimiento)->format('Y-m-d'),
            "edad" => (string)$this->Paciente->Edad,
            "instruccion" => (string)$this->GradoInstruccion->CodigoDiabetes,
            "tipodoc" => (string)$this->Paciente->DocIdentidad->CodigoDiabetes,
            "dni" => (string)$this->Paciente->NroDocumento,
            "ubigeo_res" => (string)$this->Paciente->DistritoDomicilio->CodigoDiabetes,
            "direccion" => (string)$this->Paciente->DireccionDomicilio,
            "telefono" => (string)$this->Paciente->Telefono,
            "celular" => (string)($this->TelefonoAcompanante ?? $this->Paciente->Telefono),
            "asegurado" => (string)$this->Asegurado,
            "tseguro" => (string)$this->IdTipoSeguro,
            "otroseguro" => (string)$this->OtroSeguro,
            "fecha_cap" => (string)optional($this->Captacion->FechaCaptacion)->format('Y-m-d'),
            "tcaso" => (string)$this->Captacion->IdTipoCaso,
            "tmpenf1" => (string)$this->Captacion->TiempoEnfAnios,
            "tmpenf2" => (string)$this->Captacion->TiempoEnfMeses,
            "tdiabetes" => (string)$this->Captacion->IdTipoDiabetes,
            "otrodiab" => (string)$this->Captacion->OtroTipoDiabetes,
            "peso" => (string)$this->Captacion->Peso,
            "talla" => (string)$this->Captacion->TallaMetros,
            "imc" => (string)$this->Captacion->IMC,
            "pcint" => (string)$this->Captacion->PerimetroCintura,
            "sistolica" => (string)$this->Captacion->PresionSistolica,
            "diastolica" => (string)$this->Captacion->PresionDiastolica,
            "consultas" => (string)$this->Captacion->NroConsultas,
            "hospitalizaciones" => (string)$this->Captacion->NroHospi,
            //Laboratorio
            "glicemia" => (string)$this->Laboratorio->Glicemia,
            "postpandrial" => (string)$this->Laboratorio->GlicemiaPostPrandial,
            "tolerancia" => (string)$this->Laboratorio->TTG,
            "hemoglic" => (string)$this->Laboratorio->HemoGlicolisada,
            "microalbu" => (string)$this->Laboratorio->Microalbuminuria,
            "ldl" => (string)$this->Laboratorio->ColesterolLDL,
            "creatinina" => (string)$this->Laboratorio->CreatininaSerica,
            "proteinuria" => (string)$this->Laboratorio->Proteinuria,
            "col_total" => (string)$this->Laboratorio->ColesterolTotal,
            "trigliceridos" => (string)$this->Laboratorio->Trigliceridos,
            "hdl" => (string)$this->Laboratorio->ColesterolHDL,
            "status" => (string)$this->Laboratorio->IdEstadoCaso,
            //Complicacion
            "evaluado" => (string)$this->Complicacion->Evaluado,
            "neuropatia" => (string)$this->Complicacion->Neuropatia,
            "noproliferativa" => (string)$this->Complicacion->NoProliferativa,
            "proliferativa" => (string)$this->Complicacion->Proliferativa,
            "sinamputacion" => (string)$this->Complicacion->SinAmputacion,
            "conamputacion" => (string)$this->Complicacion->ConAmputacion,
            "enfisquemica" => (string)$this->Complicacion->EnfIsquemica,
            "enfcerebrovascular" => (string)$this->Complicacion->EnfCerebroVascular,
            "enfarterial" => (string)$this->Complicacion->EnfArterial,
            "hipoglicemia" => (string)$this->Complicacion->Hipoglicemia,
            "nefropatia" => (string)$this->Complicacion->Nefropatia,
            //COMORBILIDAD
            "hta" => (string)$this->Comorbilidad->HipertensionArt,
            "obesidad" => (string)$this->Comorbilidad->Obesidad,
            "displidemia" => (string)$this->Comorbilidad->Dislipidemia,
            "anemia" => (string)$this->Comorbilidad->Anemia,
            "higado" => (string)$this->Comorbilidad->HigadoGraso,
            "etiroidea" => (string)$this->Comorbilidad->EnfTiroidea,
            "cancer" => (string)$this->Comorbilidad->Cancer,
            "otrocancer" => (string)$this->Comorbilidad->OtroCancer,
            "tabaquismo" => (string)$this->Comorbilidad->Tabaquismo,
            "tbc" => (string)$this->Comorbilidad->Tuberculosis,
            "otros" => (string)$this->Comorbilidad->Otros,
            "otracomorbilidad" => (string)$this->Comorbilidad->OtraComorbilidad,
            //TRATAMIENTO
            "tiempo" => (string)$this->Tratamiento->TiempoAnios,
            "tiempo2" => (string)$this->Tratamiento->TiempoMeses,
            "tratamiento" => (string)$this->Tratamiento->TratamientoNoMed,
            "metformina" => (string)$this->Tratamiento->Metforminav,
            "sulfolinurea" => (string)$this->Tratamiento->Sulfolinurea,
            "inhibidores" => (string)$this->Tratamiento->InhibidoresDPP4,
            "insulinanph" => (string)$this->Tratamiento->InsulinaHuman,
            "insulinaa" => (string)$this->Tratamiento->InsulinaAnalogas,
            "glitazonas" => (string)$this->Tratamiento->Glitazonas,
            "glifozinas" => (string)$this->Tratamiento->Glifozinas,
            "agonistas" => (string)$this->Tratamiento->Agonistas,
            "otrotratamiento" => (string)$this->Tratamiento->OtroTratamiento,
            "cumplimiento" => (string)$this->Tratamiento->IdIndicador,
            "educacion" => (string)$this->Tratamiento->Educacion,
            "lyspro" => (string)$this->Tratamiento->Lyspro,
            "glulisina" => (string)$this->Tratamiento->Glusilina,
            "deglude" => (string)$this->Tratamiento->Deglude,
            "aspart" => (string)$this->Tratamiento->Aspart,
            "glargina100" => (string)$this->Tratamiento->Glargina100,
            "glargina300" => (string)$this->Tratamiento->Glargina300,
            //DATOS ADICIONALES
            "medico" => (string)$this->DatosAdicionales->Medico->Empleado->ApellidosNombres,
            "cmp" =>  (string)$this->DatosAdicionales->Medico->Colegiatura,
            "edad_diagno" => (string)$this->Paciente->Edad,
        ];
        $event = 'registrar';
        if (isset($this->HashResponse)) {
            $body['hash'] = $this->HashResponse;
            $event = 'actualizar';
        }
        $auth = $this->getToken();   
        
        $url = Parametro::findKey('CDC_DIABETES.UrlService') . "/$event";
        $data = ["data" => [$body]];
      
        $resp = Http::withHeaders([
            'Authorization' => $auth['token_type'] . ' ' . $auth['access_token'],
        ])->post($url, $data);
        
        $dataResp = $resp->json();
        if (!isset($dataResp)) {
            $this->ApiResponse = json_encode("Error en la respuesta del servidor CDC");
            $this->save();
            event(new SaveDiabetesEvent($this, 'U'));
            throw new \Exception("Error en la respuesta del servicio");
        }
        if ($resp->failed()) {
            $this->ApiResponse = json_encode($dataResp);
            $this->save();
            event(new SaveDiabetesEvent($this, 'U'));
            if (is_array($dataResp['mensaje'])) {
                $this->processValidator($dataResp['mensaje']);
            } else {
                throw new \Exception($dataResp['mensaje']);
            }
        }

        if (isset($dataResp['status']) && $dataResp['status']) {
            $this->ApiResponse = null;
            $this->HashResponse = $dataResp['codigo_respuesta'] ?? $dataResp['hash_actualizado'];
            $this->save();
        }

        return $this;
    }

    public function sendSeguimientoEvent()
    {
        // dd($this->Captacion->toArray());
        $body = [
            "eess" => (string)$this->EESS,
            "edad" => (string)$this->Paciente->Edad,
            "tipodoc" => (string)$this->Paciente->DocIdentidad->CodigoDiabetes,
            "dni" => (string)$this->Paciente->NroDocumento,
            "direccion" => (string)$this->Paciente->DireccionDomicilio,
            "telefono" => (string)$this->Paciente->Telefono,
            "celular" => (string)($this->TelefonoAcompanante ?? $this->Paciente->Telefono),
            "asegurado" => (string)$this->Asegurado,
            "tseguro" => (string)$this->IdTipoSeguro,
            "otroseguro" => (string)$this->OtroSeguro,
            "fecha_con" => (string)optional($this->Captacion->FechaCaptacion)->format('Y-m-d'),
            "tenf1" => (string)$this->Captacion->TiempoEnfAnios,
            "tenf2" => (string)$this->Captacion->TiempoEnfMeses,
            "peso" => (string)$this->Captacion->Peso,
            "talla" => (string)$this->Captacion->TallaMetros,
            "imc" => (string)$this->Captacion->IMC,
            "pcint" => (string)$this->Captacion->PerimetroCintura,
            "sistolica" => (string)$this->Captacion->PresionSistolica,
            "diastolica" => (string)$this->Captacion->PresionDiastolica,
            "consultas" => (string)$this->Captacion->NroConsultas,
            "hospitalizaciones" => (string)$this->Captacion->NroHospi,
            //Laboratorio
            "glicemia" => (string)$this->Laboratorio->Glicemia,
            "postpandrial" => (string)$this->Laboratorio->GlicemiaPostPrandial,
            "tolerancia" => (string)$this->Laboratorio->TTG,
            "hemoglic" => (string)$this->Laboratorio->HemoGlicolisada,
            "microalbu" => (string)$this->Laboratorio->Microalbuminuria,
            "ldl" => (string)$this->Laboratorio->ColesterolLDL,
            "creatinina" => (string)$this->Laboratorio->CreatininaSerica,
            "proteinuria" => (string)$this->Laboratorio->Proteinuria,
            "col_total" => (string)$this->Laboratorio->ColesterolTotal,
            "trigliceridos" => (string)$this->Laboratorio->Trigliceridos,
            "hdl" => (string)$this->Laboratorio->ColesterolHDL,
            "status" => (string)$this->Laboratorio->IdEstadoCaso,
            //Complicacion
            "evaluado" => (string)$this->Complicacion->Evaluado,
            "neuropatia" => (string)$this->Complicacion->Neuropatia,
            "noproliferativa" => (string)$this->Complicacion->NoProliferativa,
            "proliferativa" => (string)$this->Complicacion->Proliferativa,
            "sinamputacion" => (string)$this->Complicacion->SinAmputacion,
            "conamputacion" => (string)$this->Complicacion->ConAmputacion,
            "enfisquemica" => (string)$this->Complicacion->EnfIsquemica,
            "enfcerebrovascular" => (string)$this->Complicacion->EnfCerebroVascular,
            "enfarterial" => (string)$this->Complicacion->EnfArterial,
            "hipoglicemia" => (string)$this->Complicacion->Hipoglicemia,
            "nefropatia" => (string)$this->Complicacion->Nefropatia,
            //COMORBILIDAD
            "hta" => (string)$this->Comorbilidad->HipertensionArt,
            "obesidad" => (string)$this->Comorbilidad->Obesidad,
            "displidemia" => (string)$this->Comorbilidad->Dislipidemia,
            "anemia" => (string)$this->Comorbilidad->Anemia,
            "higado" => (string)$this->Comorbilidad->HigadoGraso,
            "etiroidea" => (string)$this->Comorbilidad->EnfTiroidea,
            "cancer" => (string)$this->Comorbilidad->Cancer,
            "otrocancer" => (string)$this->Comorbilidad->OtroCancer,
            "tabaquismo" => (string)$this->Comorbilidad->Tabaquismo,
            "tbc" => (string)$this->Comorbilidad->Tuberculosis,
            "otros" => (string)$this->Comorbilidad->Otros,
            "otracomorbilidad" => (string)$this->Comorbilidad->OtraComorbilidad,
            //TRATAMIENTO
            "tiempo" => (string)$this->Tratamiento->TiempoAnios,
            "tiempo2" => (string)$this->Tratamiento->TiempoMeses,
            "tratamiento" => (string)$this->Tratamiento->TratamientoNoMed,
            "metformina" => (string)$this->Tratamiento->Metforminav,
            "sulfolinurea" => (string)$this->Tratamiento->Sulfolinurea,
            "inhibidores" => (string)$this->Tratamiento->InhibidoresDPP4,
            "insulinanph" => (string)$this->Tratamiento->InsulinaHuman,
            "insulinaa" => (string)$this->Tratamiento->InsulinaAnalogas,
            "glitazonas" => (string)$this->Tratamiento->Glitazonas,
            "glifozinas" => (string)$this->Tratamiento->Glifozinas,
            "agonistas" => (string)$this->Tratamiento->Agonistas,
            "otrotratamiento" => (string)$this->Tratamiento->OtroTratamiento,
            "cumplimiento" => (string)$this->Tratamiento->IdIndicador,
            "educacion" => (string)$this->Tratamiento->Educacion,
            //DATOS ADICIONALES
            "medico" => (string)$this->DatosAdicionales->Medico->Empleado->ApellidosNombres,
            "cmp" =>  (string)$this->DatosAdicionales->Medico->Colegiatura,
        ];
        $event = 'regseguimiento';
        if (isset($this->HashResponse)) {
            $body['hash'] = $this->HashResponse;
            $event = 'updseguimiento';
        }
        $auth = $this->getToken();
        $url = Parametro::findKey('CDC_DIABETES.UrlService') . "/$event";
        $data = ["data" => [$body]];
        $resp = Http::withHeaders([
            'Authorization' => $auth['token_type'] . ' ' . $auth['access_token'],
        ])->post($url, $data);

        $dataResp = $resp->json();
        if (!isset($dataResp)) {
            $this->ApiResponse = json_encode("Error en la respuesta del servidor CDC");
            $this->save();
            event(new SaveDiabetesEvent($this, 'U'));
            throw new \Exception("Error en la respuesta del servicio");
        }
        if ($resp->failed()) {
            $this->ApiResponse = json_encode($dataResp);
            $this->save();
            event(new SaveDiabetesEvent($this, 'U'));
            if (is_array($dataResp['mensaje'])) {
                $this->processValidator($dataResp['mensaje']);
            } else {
                throw new \Exception($dataResp['mensaje']);
            }
        }

        if (isset($dataResp['status']) && $dataResp['status']) {
            $this->ApiResponse = null;
            $this->HashResponse = $dataResp['codigo_respuesta'] ?? $dataResp['hash_actualizado'];
            $this->save();
        }

        return $this;
    }

    public function processValidator(array $errors)
    {
        $attributes = [
            'evaluado' => 'Complicacion.Evaluado',
        ];
        $newErrors = [];
        foreach ($errors as $key => $value) {
            $newKey = $attributes[$key] ?? capitalize($key);
            $newErrors[$newKey] = $value;
        }
        throw \Illuminate\Validation\ValidationException::withMessages($newErrors);
    }
}
