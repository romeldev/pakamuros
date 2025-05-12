<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use App\Services\OpenClinic;
use App\Services\ServicioSoasis;
use Modules\Common\Models\Empleado;
use Modules\SISPRO\Models\Maestra\EstadoPaquete;
use Modules\SISPRO\Models\Maestra\EstadoEnvio;
use Modules\SISPRO\Models\Maestra\PasoSemaforo;
use Modules\OpenClinic\Models\SisTrama;
use Modules\SIS\Models\PackageProcess;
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

    const FOLDER_PAQUETES = 'paquetes_generados';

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
        'Nota',
        'Archivo', // new

        'Provider', // new -  ejm: SOASIS, ARFSISWEB, SETISIS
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
        'Archivo' => 'string',
    ];

    public function getPathAttribute()
    {
        $folder = storage_path('app/'.self::FOLDER_PAQUETES);
        if(!file_exists($folder)) mkdir($folder, 0777, true);
        // return $folder.'/example.zip';
        return $folder.'/'.$this->Nombre;
    }

    public function getFilePath(): ?string
    {
        if($this->Archivo) {
            $path = storage_path($this->Archivo);
            if(file_exists($path)) {
                return realpath($path);
            }
        }

        return null;
    }

    public function getNameWithoutExtension(): ?string
    {
        return explode('.', $this->Nombre)[0] ?? null;
    }

    public function sisTrama()
    {
        return $this->hasOne(SisTrama::class, 'SIS_NOMBRE_PAQUETE', 'Nombre')->withDefault();
    }

    public function getAnioMesAttribute()
    {
        return $this->Anio.'-'.$this->Mes;
    }

    public function packageProcess()
    {
        return $this->hasOne(PackageProcess::class, 'IdPackage', 'IdPaquete')->withDefault();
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

    public function digitador()
    {
        return $this->belongsTo(Empleado::class, 'IdDigitador', 'IdEmpleado');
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
        $this->Nota = $request->Nota;
        $this->save();

        if($request->PaqueteAuto){
            $IdsFuas = collect($request->Fuas)->pluck('IdFua')->toArray();
            $this->savePaqueteFuas($IdsFuas);
        }else {
            $IdsFuas = $this->generaArrayFuas($request->FuasManuales);
            // dd($IdsFuas);
            $this->savePaqueteFuas($IdsFuas);
        }

        $this->saveResumen();
        // $this->buildZip();
        $this->generaZip();

        return $this;
    }

    public function generaArrayFuas($text)
    {
        $lines = collect(explode("\n", $text))->filter(function($line) {
            $value = trim($line);
            return $value !== '' && ctype_digit($value);
        })->unique()->toArray();

        $fuas = Fua::whereIn('IdFua', $lines)->get();

        $IdFuas = $fuas->pluck('IdFua')->toArray();

        return $IdFuas;
    }

    public function savePaqueteFuas($IdsFuas)
    {
        // Asociar fuas al paquete y cambiar estado de fua a empaquetado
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
            'FuaServiciosAdicionales'
        ]);

        $this->Resumen->Anio = substr($this->Nombre, 8, 4);
        $this->Resumen->Mes = substr($this->Nombre, 12, 2);
        $this->Resumen->NroEnvio = substr($this->Nombre, 14, 5);
        $this->Resumen->NombrePaquete = $this->Nombre;
        $this->Resumen->VersionTrama = '0230'; // Version 2.3
        $this->Resumen->CantATE = $fuas->count();
        // $this->Resumen->CantSMI = 0;
        $this->Resumen->CantSMI = $fuas->pluck('FuaSmis')->flatten()->count();
        $this->Resumen->CantDIA = $fuas->pluck('FuaDiagnosticos')->flatten()->count();
        $this->Resumen->CantMED = $fuas->pluck('FuaMedicamentos')->flatten()->count();
        $this->Resumen->CantINS = $fuas->pluck('FuaInsumos')->flatten()->count();
        $this->Resumen->CantPRO = $fuas->pluck('FuaProcedimientos')->flatten()->count();
        $this->Resumen->CantSER = $fuas->pluck('FuaServiciosAdicionales')->flatten()->count();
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

    public function buildZip()
    {
        $fuas = $this->Fuas->load([
            'FuaDiagnosticos',
            'FuaProcedimientos',
            'FuaMedicamentos',
            'FuaInsumos',
            'FuaSmis',
            'FuaServiciosAdicionales'
        ]);

        // Actualiza el resumen
        $this->Resumen->CantATE = $fuas->count();
        $this->Resumen->CantSMI = $fuas->pluck('FuaSmis')->flatten()->count();
        $this->Resumen->CantDIA = $fuas->pluck('FuaDiagnosticos')->flatten()->count();
        $this->Resumen->CantMED = $fuas->pluck('FuaMedicamentos')->flatten()->count();
        $this->Resumen->CantINS = $fuas->pluck('FuaInsumos')->flatten()->count();
        $this->Resumen->CantPRO = $fuas->pluck('FuaProcedimientos')->flatten()->count();
        $this->Resumen->CantSER = $fuas->pluck('FuaServiciosAdicionales')->flatten()->count();
        $this->Resumen->CantNRN = 0;
        $this->Resumen->save();

        $tramas = [
            'Atenciones' => [],
            'Diagnosticos' => [],
            'Insumos' => [],
            'Medicamentos' => [],
            'Procedimientos' => [],
            'Smis' => [],
            'Rns' => [],
            'Servicios' => [],
            'Resumen' => [],
        ];

        foreach($fuas as $fua){
            $tramas['Atenciones'][] = $fua->getTrama($this->Periodo->Anio, $this->Periodo->Mes);
            foreach($fua->FuaDiagnosticos as $fuaDiagnostico) $tramas['Diagnosticos'][] = $fuaDiagnostico->getTrama();
            foreach($fua->FuaMedicamentos as $fuaMedicamento) $tramas['Medicamentos'][] = $fuaMedicamento->getTrama();
            foreach($fua->FuaInsumos as $fuaInsumo) $tramas['Insumos'][] = $fuaInsumo->getTrama();
            foreach($fua->FuaProcedimientos as $fuaProcedimiento) $tramas['Procedimientos'][] = $fuaProcedimiento->getTrama();
            foreach($fua->FuaSmis as $fuaSmi) $tramas['Smis'][] = $fuaSmi->getTrama();
            foreach($fua->FuaServiciosAdicionales as $servicios) $tramas['Servicios'][] = $servicios->getTrama();
        }

        $tramas['Resumen'][] = $this->Resumen->getTrama();

        $password = param('SOASIS.PASSWORD_ZIP', 'PilotoFUAE123');

        $path = $this->path;

        $zip = new \ZipArchive;
        if ($zip->open($path, \ZipArchive::CREATE) === TRUE) {
            $zip->setPassword($password);

            $files = [
                'ATENCION.TXT' => implode("\n", $tramas['Atenciones']),
                'ATENCIONDIA.TXT' => implode("\n", $tramas['Diagnosticos']),
                'ATENCIONINS.TXT' => implode("\n", $tramas['Insumos']),
                'ATENCIONMED.TXT' => implode("\n", $tramas['Medicamentos']),
                'ATENCIONPRO.TXT' => implode("\n", $tramas['Procedimientos']),
                'ATENCIONSMI.TXT' => implode("\n", $tramas['Smis']),
                'ATENCIONRN.TXT' => implode("\n", $tramas['Rns']),
                'ATENCIONSER.TXT' => implode("\n", $tramas['Servicios']),
                'RESUMEN.TXT' => implode("\n", $tramas['Resumen'])
            ];

            foreach ($files as $filename => $content) {
                $zip->addFromString($filename, $content);
                $zip->setEncryptionName($filename, \ZipArchive::EM_AES_256, $password);
            }

            $zip->close();
        }else {
            dd('Error al crear zip');
        }

        return $this->path;
    }

    public function generaZip()
    {
        $fuas = $this->Fuas->load([
            'FuaDiagnosticos',
            'FuaProcedimientos',
            'FuaMedicamentos',
            'FuaInsumos',
            'FuaSmis',
            'FuaServiciosAdicionales',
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

            foreach($fua->FuaSmis as $fuaSmi){
                $tramas['Smis'][] = $fuaSmi->trama;
            }

            foreach($fua->FuaServiciosAdicionales as $servicios){
                $tramas['Servicios'][] = $servicios->trama;
            }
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

        $folderPaquetes = storage_path('app/paquetes');
        $folderPaquetesGenerados = storage_path('app/paquetes_generados');
        $folderPaquetesTmp = storage_path('app/paquetes_tmp');

        if(!file_exists($folderPaquetes)) {
            mkdir($folderPaquetes, 0777, true);
        }

        if(!file_exists($folderPaquetesGenerados)){
            mkdir($folderPaquetesGenerados, 0777, true);
        }

        if(!file_exists($folderPaquetesTmp)){
            mkdir($folderPaquetesTmp, 0777, true);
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
        ], $folderPaquetesTmp);

        $password = param('SOASIS.PASSWORD_ZIP');

        // $res = zipped($tmpFolder, $this->filepath, $password);

        $res = zipped($tmpFolder, $this->filepathGenerados, $password);

        $this->eliminarCarpeta($tmpFolder);

        $res = (array) $res;
        $succes = $res['success']?? false;

        if($succes) {
            return true;
        }else {
            throw new \Exception($res['message']?? 'Error (res=null) al generar el zip', 1);
        }
    }

    public function createFuaTmpFolder($data, $folderTmp)
    {
        // generar un nombre de carpeta unico
        $tmpFolder = $folderTmp.'/'.uniqid();

        // crear si la carpeta no existe y crearla
        if(!file_exists($tmpFolder)){
            mkdir($tmpFolder);
        }

        file_put_contents($tmpFolder.'/'.'ATENCION.TXT', $data['Atenciones']);
        file_put_contents($tmpFolder.'/'.'ATENCIONDIA.TXT', $data['Diagnosticos']);
        file_put_contents($tmpFolder.'/'.'ATENCIONMED.TXT', $data['Medicamentos']);
        file_put_contents($tmpFolder.'/'.'ATENCIONINS.TXT', $data['Insumos']);
        file_put_contents($tmpFolder.'/'.'ATENCIONPRO.TXT', $data['Procedimientos']);
        file_put_contents($tmpFolder.'/'.'ATENCIONRN.TXT', $data['Rns']);
        file_put_contents($tmpFolder.'/'.'ATENCIONSER.TXT', $data['Servicios']);
        file_put_contents($tmpFolder.'/'.'ATENCIONSMI.TXT', $data['Smis']);
        file_put_contents($tmpFolder.'/'.'RESUMEN.TXT', $data['Resumen']);

        return $tmpFolder;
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
            unlink($this->filepath);
        }

        if(file_exists($this->filepathGenerados)){
            unlink($this->filepathGenerados);
        }

        // if(file_exists($this->path)){
        //     unlink($this->path);
        // }

        return true;
    }

    public function getFilepathAttribute()
    {
        return storage_path("app/paquetes/{$this->Nombre}");
    }

    public function getFilepathGeneradosAttribute()
    {
        return storage_path("app/paquetes_generados/{$this->Nombre}");
    }


    public function getContentsAttribute()
    {
        $packPath = storage_path("app/paquetes/{$this->Nombre}");
        $fileContents = base64_encode(file_get_contents($packPath));
        return $fileContents;
    }

    public function enviar()
    {
        $openClinic = new OpenClinic();
        // $res = $openClinic->enviarPaquete($this->filepath);
        $res = $openClinic->enviarPaquete($this->filepathGenerados);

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
