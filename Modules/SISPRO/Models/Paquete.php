<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use App\Services\Arfsis;
use App\Services\ServicioSoasis;
use App\SIGH\Models\Common\Empleado;
use Modules\SISPRO\Models\Maestra\EstadoPaquete;
use Modules\SISPRO\Models\Maestra\EstadoEnvio;
use Modules\SISPRO\Models\Maestra\PasoSemaforo;
use Modules\OpenClinic\Models\SisTrama;
use Modules\SISPRO\Models\Maestra\EstadoFua;

class Paquete extends ModelSISPRO {

    protected $table = 'paquetes';

    protected $primaryKey =  'IdPaquete';

    public $timestamps = false;

    const ESTADO_REGISTRADO = 0; // localmente
    const ESTADO_ENVIADO = 1;
    const ESTADO_PROCESANDO = 2;
    const ESTADO_FINALIZADO = 3;
    const ESTADO_ERROR = 4;

    protected $fillable = [
        'Anio',
        'Mes',
        'Correlativo', // (new)
        'IdPeriodo',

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
        'FechaConsulta',

        'RespuestaEnvio',
        'RespuestaConsulta',
    ];

    protected $casts = [
        'IdPeriodo' => 'integer',
        'IdEstadoEnvio' => 'integer',
        'IdEstado' => 'integer',
        'IdDigitador' => 'integer',
        'Observaciones' => 'array',
        'FechaRegistro' => 'datetime',
        'FechaEnvio' => 'datetime',
        'FechaConsulta' => 'datetime',

        'RespuestaEnvio' => 'array',
        'RespuestaConsulta' => 'array',
    ];

    public function sisTrama()
    {
        return $this->hasOne(SisTrama::class, 'SIS_NOMBRE_PAQUETE', 'Nombre')->withDefault();
    }

    public function getAnioMesAttribute()
    {
        return $this->Anio.'-'.$this->Mes;
    }

    public function periodo()
    {
        return $this->belongsTo(Periodo::class, 'IdPeriodo', 'IdPeriodo');
    }

    public function semaforo()
    {
        return $this->belongsTo(PasoSemaforo::class, 'PasoId', 'IdPaso');
    }

    public function paso()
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

    // tiene muchos fuas a travez de la tabla paquetes_fuas
    public function fuas()
    {
        return $this->belongsToMany(Fua::class, 'paquetes_fuas', 'IdPaquete', 'IdFua');
    }

    public static function codigoRenaes()
    {
        $codigo = parametro(280); //'COD RENAES'
        $codigo = str_pad($codigo, 8, '0', STR_PAD_LEFT);
        return $codigo;
    }

    public static function generaNombre($anio, $mes, $correlativo=null)
    {
        if($correlativo==null){

            $paquete = Periodo::query()
            ->where('Anio', $anio)
            ->where('Mes', $mes)
            ->first();
            $correlativo = $paquete->nextCorrelativo();
        }else {
            $correlativo = str_pad($correlativo, 5, '0', STR_PAD_LEFT);
        }

        $nombre = implode('', [
            self::codigoRenaes(),
            $anio,
            $mes,
            $correlativo
        ]);
        return $nombre;
    }

    public function saveData($request)
    {
        $this->IdEstado = EstadoPaquete::REGISTRADO;
        $this->IdPeriodo = $request->IdPeriodo;
        $this->Anio = $request->Anio;
        $this->Mes = $request->Mes;
        $this->Correlativo = $request->Correlativo;
        $this->Nombre = static::generaNombre($this->Anio, $this->Mes, $this->Correlativo).'.zip';
        // $this->Nombre = $this->Periodo->generaNombrePaquete().'.zip';
        // $this->IdEstado = EstadoPaquete::LOCAL;
        // $this->IdEstadoEnvio = EstadoEnvio::PENDIENTE;
        $this->FechaRegistro = now();
        $this->IdDigitador = auth()->id();
        $this->save();
        // dd('Paquete', $this->toArray());

        $this->savePaqueteFuas($request->Fuas);

        $this->saveResumen();

        $this->generaZip();

        return $this;
    }

    public function savePaqueteFuas($data)
    {
        // Asociar fuas al paquete y cambiar estado de fua a empaquetado
        $IdsFuas = collect($data)->pluck('IdFua')->toArray();
        $this->fuas()->sync($IdsFuas);
        Fua::whereIn('IdFua', $IdsFuas)->update([
            'IdEstado' => EstadoFua::EMPAQUETADO
        ]);
    }

    public function deleteData()
    {
        //elimnar detalles fuas
        $this->fuas()->update(['IdEstado' => EstadoFua::CERRADO]);
        $this->fuas()->detach();

        //elimnar resumen
        $this->Resumen()->delete();
        //elimnar zip
        $this->deleteZip();

        return $this->delete();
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
            $tramas['Atenciones'][] = $fua->getTrama($this->Periodo->Anio, $this->Periodo->Mes);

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

        $paquetePath = storage_path('app/paquetes');
        $paquetePathRespaldo = storage_path('app/paquetes_respaldo');

        //ver si la carpeta no existe y crearla
        if(!file_exists($paquetePath)){
            mkdir($paquetePath);
        }

        if(!file_exists($paquetePathRespaldo)){
            mkdir($paquetePathRespaldo);
        }


        if(!file_exists($paquetePath.'/tmp')){
            mkdir($paquetePath.'/tmp');
        }

        $tmpFolder = $this->createFuaTmpFolder([
            'Atenciones' => $textAtenciones,
            'Diagnosticos' => $textDiagnosticos,
            'Medicamentos' => $textMedicamentos,
            'Insumos' => $textInsumos,
            'Procedimientos' => $textProcedimientos,
            'Rns' => $textRns,
            'Servicios' => $textServicios,
            'Smis' => $textSmis,
            'Resumen' => $textResumen,
        ], $paquetePath);

        $password = param('SOASIS.PASSWORD_ZIP');
        $output = $this->filepath;

        $outputRespaldo = $this->filepathRespaldo;

        $res = zipped($tmpFolder, $output, $password);
        
        $res = zipped($tmpFolder, $outputRespaldo, $password);

        $this->eliminarCarpeta($tmpFolder);
        // dd($output, $res, $tmpFolder);

        $res = (array) $res;
        $succes = $res['success']?? false;

        if($succes) {
            return true;
        }else {
            throw new \Exception($res['message']?? 'Error (res=null) al generar el zip', 1);
        }
    }

    public function createFuaTmpFolder($data, $paquetePath)
    {
        // generar un nombre de carpeta unico
        $tempFolder = $paquetePath.'/tmp/'.uniqid();

        // crear si la carpeta no existe y crearla
        if(!file_exists($tempFolder)){
            mkdir($tempFolder);
        }

        file_put_contents($tempFolder.'/'.'ATENCION.TXT', $data['Atenciones']);
        file_put_contents($tempFolder.'/'.'ATENCIONDIA.TXT', $data['Diagnosticos']);
        file_put_contents($tempFolder.'/'.'ATENCIONMED.TXT', $data['Medicamentos']);
        file_put_contents($tempFolder.'/'.'ATENCIONINS.TXT', $data['Insumos']);
        file_put_contents($tempFolder.'/'.'ATENCIONPRO.TXT', $data['Procedimientos']);
        file_put_contents($tempFolder.'/'.'ATENCIONRN.TXT', $data['Rns']);
        file_put_contents($tempFolder.'/'.'ATENCIONSER.TXT', $data['Servicios']);
        file_put_contents($tempFolder.'/'.'ATENCIONSMI.TXT', $data['Smis']);
        file_put_contents($tempFolder.'/'.'RESUMEN.TXT', $data['Resumen']);

        return $tempFolder;
    }

    function eliminarCarpeta($carpeta) {
        if (is_dir($carpeta)) {
            $archivos = scandir($carpeta);
            foreach ($archivos as $archivo) {
                if ($archivo != "." && $archivo != "..") {
                    $ruta = $carpeta . '/' . $archivo;
                    if (is_dir($ruta)) {
                        $this->eliminarCarpeta($ruta); // Recursivamente elimina subdirectorios
                    } else {
                        unlink($ruta); // Elimina archivos en la carpeta
                    }
                }
            }
            rmdir($carpeta); // Elimina la carpeta una vez que está vacía
            // echo "Carpeta eliminada con éxito.";
        } else {
            // echo "La carpeta no existe.";
        }
    }

    public function deleteZip()
    {
        if(file_exists($this->filepath)){
            return unlink($this->filepath);
        }
        return false;
    }

    public function getFilepathAttribute()
    {
        return storage_path("app/paquetes/{$this->Nombre}");
    }

    public function getFilepathRespaldoAttribute()
    {
        return storage_path("app/paquetes_respaldo/{$this->Nombre}");
    }


    public function getContentsAttribute()
    {
        $packPath = storage_path("app/paquetes/{$this->Nombre}");
        $fileContents = base64_encode(file_get_contents($packPath));
        return $fileContents;
    }

    public function enviar()
    {
        $arfsis = new Arfsis();
        $res = $arfsis->enviarPaquete($this->filepath);

        if($res['success']) {
            $this->RespuestaEnvio = $res['data'];
            $this->IdEstado = EstadoPaquete::ENVIADO;
            $this->FechaEnvio = now();
            $this->save();

            $this->Fuas()->update(['IdEstado' => EstadoFua::ENVIADO]);
        }

        return $res;
    }

    public function enviarOld()
    {
        $servicioSoasis = new ServicioSoasis();
        $res = $servicioSoasis->registraPaquete($this->Nombre, $this->Contents);
        if($res['status']) $this->guardarRespuestaEnvio($res['data']);
        return $res;
    }

    public function consultar()
    {
        $servicioSoasis = new ServicioSoasis();
        $res = $servicioSoasis->consultaPaquete(explode('.', $this->Nombre)[0]);
        // dd($res);
        if($res['success']) $this->guardarRespuestaConsulta($res['data']);
        return $res;
    }

    public function consultarOld()
    {
        $servicioSoasis = new ServicioSoasis();
        $res = $servicioSoasis->consultaPaqueteOld(explode('.', $this->Nombre)[0]);

        if($res['status']) $this->guardarRespuestaConsultaOld($res['data']);
        return $res;
    }

    public function guardarRespuestaConsulta($data)
    {
        $carga = $data['carga'];
        $pasoId = $data['proceso']['codigo'];
        $pasoDescripcion = $data['proceso']['descripcion'];
        $pasoEstado = $data['proceso']['estado'];
        $paqueteEstado = $data['estado'];
        // "recepcionada" => 163
        // "consolidada" => 163
        // "produccion" => 158
        // "observada" => 5
        // "duplicada" => 0
        // "observadaDup" => 0
        // "observadaRc" => 5
        // "observadaCat" => 0

        $this->PasoId = $pasoId;
        $this->PasoDescripcion = $pasoDescripcion;
        $this->PasoEstado = $pasoEstado;
        $this->AteCargadas = $carga['recepcionada']?? null;
        $this->AteDuplicadas = $carga['duplicada']?? null;
        $this->AteConsolidadas = $carga['consolidada']?? null;
        $this->AteObservadas = $carga['observada']?? null;
        $this->AteProduccion = $carga['produccion']?? null;
        $this->Observaciones = $data['observaciones'];

        $this->RespuestaConsulta = $data;
        $this->FechaConsulta = now();

        switch($paqueteEstado){
            case 'No encontrado':
                $this->IdEstado = EstadoPaquete::NO_ENCONTRADO;
                break;
            case 'Procesando':
                $this->IdEstado = EstadoPaquete::PROCESANDO;
                break;
            case 'Error':
                $this->IdEstado = EstadoPaquete::ERROR;
                break;
            case 'Finalizado':
                $this->IdEstado = EstadoPaquete::FINALIZADO;
                break;
        }
        $this->save();
        // dd('array', $this->toArray());
        // 5-Aplicación de Regla de Validación: en este paso finaliza el proceso

        $this->actualizaEstadoFuasObservados();
    }
    
    public function guardarRespuestaConsultaOld($data)
    {
        $pasoId = $data['pasoDescripcion']? explode('.', $data['pasoDescripcion'])[0]?? null: null;
        $this->PasoId = $pasoId;
        $this->PasoDescripcion = $data['pasoDescripcion']?? null;
        $this->PasoEstado = $data['pasoEstado']?? null;
        $this->AteCargadas = $data['ateCargadas']?? null;
        $this->AteDuplicadas = $data['ateDuplicadas']?? null;
        $this->AteConsolidadas = $data['ateConsolidadas']?? null;
        $this->AteObservadas = $data['ateObservadas']?? null;
        $this->AteProduccion = $data['ateProduccion']?? null;
        $this->Observaciones = $data['observaciones']?? null;

        $this->RespuestaConsulta = $data;
        $this->FechaConsulta = now();

        switch($data['paqueteEstado']){
            case 'No encontrado':
                $this->IdEstado = EstadoPaquete::NO_ENCONTRADO;
                break;
            case 'Procesando':
                $this->IdEstado = EstadoPaquete::PROCESANDO;
                break;
            case 'Error':
                $this->IdEstado = EstadoPaquete::ERROR;
                break;
            case 'Finalizado':
                $this->IdEstado = EstadoPaquete::FINALIZADO;
                break;
        }

        $this->save();
        // 5-Aplicación de Regla de Validación: en este paso finaliza el proceso

        // $this->actualizaEstadoFuasObservadosOld();
    }

    public function guardarRespuestaEnvio($data)
    {
        if($data['codigo']==0){
            $this->RespuestaEnvio = $data;
            $this->IdEstado = EstadoPaquete::ENVIADO;
            $this->FechaEnvio = now();
            $this->save();

            $this->Fuas()->update(['IdEstado' => EstadoFua::ENVIADO]);
        }
    }

    public function actualizaEstadoFuasObservados()
    {
        foreach($this->Observaciones as $observacion){

            $parts = explode('-', $observacion['fua']);
            $ipress = substr($parts[0], -5);
            $lote = $parts[1];
            $correlativo = $parts[2];

            $fua = Fua::where([
                'IpressRenaes' => $ipress,
                'Lote' => $lote,
                'Correlativo' => $correlativo
            ])->first();

            if($fua){
                $fua->IdEstado = EstadoFua::OBSERVADO;
                $fua->EstadoObservaciones = $observacion['errores'];
                $fua->save();
            }
        }
    }

    public function actualizaEstadoFuasObservadosOld()
    {
        $observacionesFua = [];

        foreach($this->Observaciones as $observacion){
            $key = $observacion['fua']?? null;
            if(!$key) continue;
            $observacionesFua[$observacion['fua']][] = $observacion['mensaje'];
        }

        foreach($observacionesFua as $nroFua => $observacionFua)
        {
            $parts = explode('-', $nroFua);
            $ipress = substr($parts[0], -5);
            $lote = $parts[1];
            $correlativo = $parts[2];

            $fua = Fua::where([
                'IpressRenaes' => $ipress,
                'Lote' => $lote,
                'Correlativo' => $correlativo
            ])->first();

            if($fua){
                $fua->IdEstado = EstadoFua::OBSERVADO;
                $fua->EstadoObservaciones = $observacionFua;
                $fua->save();
            }
        }
    }
}
