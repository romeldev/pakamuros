<?php

namespace Modules\SISPRO\Models;

use App\Events\GenericEvent;
use App\Models\ModelSISPRO;
use App\SIGH\Models\Common\Empleado;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use Modules\SISPRO\Http\Resources\ResumenResource;
use Modules\SISPRO\Models\Maestra\EstadoPaquete;
use Modules\SISPRO\Models\Maestra\EstadoEnvio;
use Modules\SISPRO\Models\Maestra\PasoSemaforo;

use Illuminate\Support\Facades\Http;

class Paquete extends ModelSISPRO {

    protected $table = 'paquetes';

    protected $primaryKey =  'IdPaquete';

    public $timestamps = false;

    protected $fillable = [
        'Anio',
        'Mes',

        'IdEstadoEnvio',
        'Nombre',
        'Respuesta',
        'PaqueteId',

        'IdEstado',

        'PasoId',
        'PasoDescripcion',
        'PasoEstado',
        'AteCargadas',
        'AteDuplicadas',
        'AteConsolidadas',
        'AteObservadas',
        'AteProduccion',
        'Observaciones',

        'IdDigitador',
        'FechaRegistro',
        'FechaEnvio',
        'FechaConsulta'
    ];

    protected $casts = [
        'IdEstadoEnvio' => 'integer',
        'IdEstado' => 'integer',
        'IdDigitador' => 'integer',
        'Observaciones' => 'array',
        'FechaRegistro' => 'datetime',
        'FechaEnvio' => 'datetime',
        'FechaConsulta' => 'datetime',
    ];


    public function semaforo()
    {
        return $this->belongsTo(PasoSemaforo::class, 'PasoId', 'IdPaso');
    }

    public function estado()
    {
        return $this->belongsTo(EstadoPaquete::class, 'IdEstado', 'IdEstado');
    }

    public function estadoEnvio()
    {
        return $this->belongsTo(EstadoEnvio::class, 'IdEstadoEnvio', 'IdEstado');
    }

    public function resumen()
    {
        return $this->hasOne(Resumen::class, 'IdPaquete', 'IdPaquete')->withDefault();
    }

    public function fuas()
    {
        return $this->hasMany(Fua::class, 'IdPaquete', 'IdPaquete');
    }

    public function getPeriodoAttribute()
    {
        return $this->Anio.'-'.$this->Mes;
    }

    public function saveData($request)
    {
        $generadorPaquete = GeneradorPaquete::next();
        $nombrePaquete = $generadorPaquete->nombre();

        $this->Anio = $request->Anio;
        $this->Mes = $request->Mes;
        $this->Nombre = $nombrePaquete.'.zip';
        $this->IdEstado = EstadoPaquete::LOCAL;
        $this->IdEstadoEnvio = EstadoEnvio::PENDIENTE;
        $this->FechaRegistro = now();
        $this->IdDigitador = auth()->id();
        $this->save();


        // Asociar fuas al paquete y cambiar estado de fua a empaquetado
        $IdsFuas = collect($request->Fuas)->pluck('IdFua')->toArray();
        Fua::whereIn('IdFua', $IdsFuas)->update([
            'IdPaquete' => $this->IdPaquete,
            'Estado' => Fua::ESTADO_EMPAQUETADO
        ]);

        $this->saveResumen();

        $x = $this->generaZip();

        return $this;
    }

    public function saveResumen()
    {
        $emisor = Empleado::find(auth()->id());

        $fuas = $this->fuas->load([
            'FuaDiagnosticos',
            'FuaProcedimientos',
            'FuaMedicamentos',
            'FuaInsumos',
            'FuaSmis',
        ]);

        $this->Resumen->Anio = substr($this->Nombre, 8, 4);
        $this->Resumen->Mes = substr($this->Nombre, 12, 2);
        $this->Resumen->NroEnvio = substr($this->Nombre, 14, 5);
        $this->Resumen->NombrePaquete = $this->Nombre;
        $this->Resumen->VersionTrama = '0230'; // Version 2.3
        $this->Resumen->CantATE = $fuas->count();
        // $this->Resumen->CantSMI = $fuaes->pluck('FuaSmis')->flatten()->count();
        $this->Resumen->CantSMI = 0;
        $this->Resumen->CantDIA = $fuas->pluck('FuaDiagnosticos')->flatten()->count();
        $this->Resumen->CantMED = $fuas->pluck('FuaMedicamentos')->flatten()->count();
        $this->Resumen->CantINS = $fuas->pluck('FuaInsumos')->flatten()->count();
        $this->Resumen->CantPRO = $fuas->pluck('FuaProcedimientos')->flatten()->count();
        $this->Resumen->CantSER = 0;
        $this->Resumen->CantNRN = 0;
        $this->Resumen->NombreApp = env('APP_NAME', 'SISPRO');
        $this->Resumen->VersionApp = env('APP_VERSION', '1.0.1');
        $this->Resumen->VersionEnvio = '1';
        $this->Resumen->IdTipoDocEmisor = $emisor->TipoDocumento->CodigoSIS;
        $this->Resumen->NroDocEmisor = trim($emisor->DNI);
        $this->Resumen->save();
        // dd('Resumen', $this->Resumen->toArray());
        return $this->Resumen;
    }

    public function generaZip()
    {
        $fuas = $this->Fuas->load([
            'FuaDiagnosticos',
            'FuaProcedimientos',
            'FuaMedicamentos',
            'FuaInsumos',
            'FuaSmis',
        ]);

        $tramas = [
            'Atenciones' => [],
            'Diagnosticos' => [],
            'Medicamentos' => [],
            'Insumos' => [],
            'Procedimientos' => [],
            'Smis' => [],
            'Rns' => [],
            'Servicios' => [],
            'Resumen' => [],
        ];

        foreach($fuas as $fua){
            $tramas['Atenciones'][] = $fua->trama;

            foreach($fua->FuaDiagnosticos as $fuaDiagnostico){
                $tramas['Diagnosticos'][] = $fuaDiagnostico->trama;
            }

            foreach($fua->FuaMedicamentos as $fuaMedicamento){
                $tramas['Medicamentos'][] = $fuaMedicamento->trama;
            }

            foreach($fua->FuaInsumos as $fuaInsumo){
                $tramas['Insumos'][] = $fuaInsumo->trama;
            }

            foreach($fua->FuaProcedimientos as $fuaProcedimiento){
                $tramas['Procedimientos'][] = $fuaProcedimiento->trama;
            }

            // foreach($fua->FuaSmis as $fuaSmi){
            //     $tramas['Smis'][] = $fuaSmi->trama;
            // }
        }
        $tramas['Resumen'][] = $this->Resumen->Trama;

        $textAtenciones = implode("\n", $tramas['Atenciones']);
        $textDiagnosticos = implode("\n", $tramas['Diagnosticos']);
        $textMedicamentos = implode("\n", $tramas['Medicamentos']);
        $textInsumos = implode("\n", $tramas['Insumos']);
        $textProcedimientos = implode("\n", $tramas['Procedimientos']);
        $textSmis = implode("\n", $tramas['Smis']);
        $textRns = implode("\n", $tramas['Rns']);
        $textServicios = implode("\n", $tramas['Servicios']);
        $textResumen = implode("\n", $tramas['Resumen']);

        // dd([
        //     $textAtenciones,
        //     $textDiagnosticos,
        //     $textMedicamentos,
        //     $textInsumos,
        //     $textProcedimientos,
        //     $textSmis,
        //     $textRns,
        //     $textServicios,
        //     $textResumen,
        // ]);

        $tempDir = sys_get_temp_dir(); // Obtiene el directorio temporal del sistema
        $prefix = 'resumen_'; // Prefijo para el nombre único de la carpeta
        $tempFolder = tempnam($tempDir, $prefix); // Crea un archivo temporal con un nombre único
        unlink($tempFolder); // Elimina el archivo temporal
        mkdir($tempFolder); // Crea la carpeta con el nombre único


        file_put_contents($tempFolder.'\\'.'ATENCION.TXT', $textAtenciones);
        file_put_contents($tempFolder.'\\'.'ATENCIONDIA.TXT', $textDiagnosticos);
        file_put_contents($tempFolder.'\\'.'ATENCIONMED.TXT', $textMedicamentos);
        file_put_contents($tempFolder.'\\'.'ATENCIONINS.TXT', $textInsumos);
        file_put_contents($tempFolder.'\\'.'ATENCIONPRO.TXT', $textProcedimientos);
        file_put_contents($tempFolder.'\\'.'ATENCIONRN.TXT', $textRns);
        file_put_contents($tempFolder.'\\'.'ATENCIONSER.TXT', $textServicios);
        file_put_contents($tempFolder.'\\'.'ATENCIONSMI.TXT', $textSmis);
        file_put_contents($tempFolder.'\\'.'RESUMEN.TXT', $textResumen);


        $password = env('SIS_ZIP_CRYPKEY', '123456');
        $output = storage_path("app/fua/$this->Nombre");
        $res = zipped($tempFolder, $output, $password);
        return $res->success;
    }

    public function enviar()
    {
        if($this->IdEstadoEnvio!=EstadoEnvio::PENDIENTE){
            throw new \Exception("Error: el paquete ya registro envio previamente", 1);
        }

        $packPath = storage_path("app/fua/{$this->FuaResumen->NombrePaquete}");
        $fileContents = base64_encode(file_get_contents($packPath));

        $body = view('sispro::soap.registro_fua_batch', [
            'canal' => env('SIS_CANAL'),
            'usuario' => env('SIS_USUARIO'),
            'autorizacion' => env('SIS_AUTORIZACION'),
            'nombreZip' => $this->FuaResumen->NombrePaquete,
            'dataZip' => $fileContents,
        ])->render();

        $url = env('SIS_WEBSERVICE', 'http://pruebaws01.sis.gob.pe/cxf/esb/negocio/registroFuaBatch/v2/');

        $response = Http::withHeaders([
            'content-type' => 'text/xml; charset=utf-8',
        ])->withBody(
            $body, 'text/xml'
        )->post($url);

        if($response->status()==200){
            $xmlResponse = str_replace('soap:', '', $response->body());

            $xmlObject = simplexml_load_string($xmlResponse);
            $json = json_encode($xmlObject);
            $response = json_decode($json, true);
            $data = $response['Body']['registrarFuaResponse']?? null;


            $this->IdEstadoEnvio = $data['codigo'];
            $this->Nombre = $data['paqueteNombre']?? null;
            $this->Respuesta = $data['respuesta']?? null;
            $this->PaqueteId = $data['paqueteId']?? null;
            $this->FechaEnvio = now();
            $this->save();

            $data = new ResumenResource($this->fuaResumen);
            GenericEvent::dispatch('auth', 'paquete-consultado', $data);
        }
    }

    public function consultar()
    {
        $body = view('sispro::soap.consulta_paquete', [
            'canal' => env('SIS_CANAL'),
            'usuario' => env('SIS_USUARIO'),
            'autorizacion' => env('SIS_AUTORIZACION'),
            'nombrePaquete' => $this->Nombre,
        ])->render();

        $url = env('SIS_WEBSERVICE', 'http://pruebaws01.sis.gob.pe/cxf/esb/negocio/registroFuaBatch/v2/');

        $response = Http::withHeaders([
            'content-type' => 'text/xml; charset=utf-8',
        ])->withBody(
            $body, 'text/xml'
        )->post($url);

        if($response->status()==200){
            $xmlResponse = str_replace('soap:', '', $response->body());
            $xmlObject = simplexml_load_string($xmlResponse);
            $json = json_encode($xmlObject);
            $response = json_decode($json, true);
            $data = $response['Body']['consultarPaqueteResponse']?? null;

            $estadoPaquete = EstadoPaquete::firstWhere('Descripcion', $data['paqueteEstado']);

            $pasoId = $data['pasoDescripcion']? explode('.', $data['pasoDescripcion'])[0]?? null: null;

            $this->IdEstado = $estadoPaquete->IdEstado;

            $this->PasoId = $pasoId;
            $this->PasoDescripcion = $data['pasoDescripcion']?? null;
            $this->PasoEstado = $data['pasoEstado']?? null;
            $this->AteCargadas = $data['ateCargadas']?? null;
            $this->AteDuplicadas = $data['ateDuplicadas']?? null;
            $this->AteConsolidadas = $data['ateConsolidadas']?? null;
            $this->AteObservadas = $data['ateObservadas']?? null;
            $this->AteProduccion = $data['ateProduccion']?? null;
            $this->Observaciones = $data['observaciones']?? null;
            $this->FechaConsulta = now();
            $this->save();

            $data = new ResumenResource($this->fuaResumen);
            GenericEvent::dispatch('auth', 'paquete-consultado', $data);
        }
    }
}
