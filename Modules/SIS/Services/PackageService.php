<?php

namespace Modules\SIS\Services;

use Modules\SIS\Contracts\PackageInterface;
use Modules\SISPRO\Models\Fua;
use Modules\SISPRO\Models\Maestra\EstadoFua;
use Modules\SISPRO\Models\Maestra\EstadoPaquete;
use Modules\SISPRO\Models\Paquete;
use Modules\SISPRO\Models\PaqueteFua;
use Modules\SISPRO\Models\Periodo;

class PackageService implements PackageInterface
{
    protected string $codigoRenaes;

    protected Paquete $paquete;

    protected string $versionTrama;

    protected string $appName;

    protected string $appVersion;

    protected SetisisPackageService $apiPackageService;

    public function __construct(SetisisPackageService $apiPackageService)
    {
        $this->apiPackageService = $apiPackageService;
        $this->versionTrama = '0310';
        $this->codigoRenaes = $this->loadCodigoRenaes();
        $this->appName = config('app.name');
        $this->appVersion = config('app.version');
    }

    private function loadCodigoRenaes()
    {
        $codigo = param('DATOS_GENERALES.COD RENAES');

        if(trim($codigo) === '') {
            throw new \Exception('El codigo RENAES no esta configurado');
        }

        return str_pad($codigo, 8, '0', STR_PAD_LEFT);
    }

    public function download(int $idPackage)
    {
        $this->paquete = Paquete::find($idPackage);

        if(!$this->paquete) {
            throw new \Exception("Package with id {$idPackage} not found");
        }

        $filepath = storage_path($this->paquete->Archivo);

        if(!file_exists($filepath)) {
            throw new \Exception("File {$filepath} not found");
        }

        $content = file_get_contents($filepath);
        $contentType = mime_content_type($filepath);
        $packageName = $this->paquete->Nombre;

        return response($content, 200)
            ->header('Content-Type', $contentType)
            ->header('Content-Disposition', 'attachment; filename="'.$packageName.'"');
    }

    public function delete(int $idPackage): bool
    {
        $this->paquete = Paquete::find($idPackage);

        if(!$this->paquete) {
            throw new \Exception("Package with id {$idPackage} not found");
        }

        // ver si ya tiene un proceso de envio
        if($this->paquete->packageProcess->IdPackageProcess) {
            $estado = $this->paquete->packageProcess->SentResponse['estado'] ?? null;

            if($this->paquete->packageProcess->SentAt && $estado !== 'error') {
                throw new \Exception("Package with id {$idPackage} already sent");
            }

            $this->paquete->packageProcess->delete();
        }


        // SET STATUS CLOSED FOR ALL FUAS OF PACKAGE
        $idFuas = PaqueteFua::where('IdPaquete', $this->paquete->IdPaquete)->pluck('IdFua')->toArray();
        $this->unpackFuas($idFuas);

        // UNLINK FUAS
        $this->paquete->Fuas()->detach();

        // DELETE SUMMARY
        $this->paquete->Resumen()->delete();

        $deleted =  $this->paquete->delete();
        // DELETE COMPRESS ARCHIVE
        $this->deleteCompress();

        return $deleted;
    }


    // Configura al fua al estado anterior antes de ser empaquetado
    private function unpackFuas(array $idFuas)
    {
        $fuas = Fua::whereIn('IdFua', $idFuas)->with('Paquetes')->get();
        foreach($fuas as $fua) {
            $lastPackage = $fua->Paquetes
                ->where('IdPaquete', '<>', $this->paquete->IdPaquete)
                ->sortByDesc('IdPaquete')
                ->first();

            $fua->IdEstado = EstadoFua::CERRADO;
            $fua->EstadoEnvio = Fua::ESTADO_ENVIO_PENDIENTE;
            $fua->IdPaqueteActual = $lastPackage? $lastPackage->IdPaquete : null;
            $fua->save();
        }
    }

    public function deleteCompress()
    {
        // DELETE PATH
        $archivePath = storage_path($this->paquete->Archivo);

        if(file_exists($archivePath)) {
            unlink($archivePath);
        }else {
            // verificar si existe en la carpeta de pendietes del arfsis
            $archivePathArfsis = storage_path('app/packages'.'/'.$this->paquete->Nombre);
            if(file_exists($archivePathArfsis)) {
                unlink($archivePathArfsis);
            }
        }
    }

	public function create(object $data): Paquete
	{
        $periodo = Periodo::find($data->IdPeriodo);
        $correlativo = $this->generatePackageCorrelatie($periodo, $data->Correlativo);
        $nombre = $this->generatePackageName($periodo, $correlativo);

        $this->paquete = new Paquete();
        $this->paquete->Provider = 'SETISIS';
        $this->paquete->IdEstado = EstadoPaquete::REGISTRADO;
        $this->paquete->IdPeriodo = $periodo->IdPeriodo;
        $this->paquete->Anio = $periodo->Anio;
        $this->paquete->Mes = $periodo->Mes;
        $this->paquete->Correlativo = $correlativo;
        $this->paquete->Nombre = $nombre.'.zip';
        $this->paquete->FechaRegistro = now();
        $this->paquete->IdDigitador = auth()->id();
        $this->paquete->Nota = $data->Nota;
        $this->paquete->save();
        // dd('paquete', $this->paquete->toArray());

        $this->savePaqueteFuas($data->Fuas);

        $this->saveResumen();

        $this->saveCompress();

        return $this->paquete;
	}

    public function update(object $data, int $idPackage): Paquete
    {
        $this->paquete = Paquete::find($idPackage);

        if(!$this->paquete) {
            throw new \Exception("Package with id {$idPackage} not found");
        }

        $periodo = Periodo::find($data->IdPeriodo);
        $correlativo = $data->Correlativo;

        $this->paquete->IdPeriodo = $periodo->IdPeriodo;
        $this->paquete->Anio = $periodo->Anio;
        $this->paquete->Mes = $periodo->Mes;
        $this->paquete->Correlativo = $correlativo;
        $this->paquete->Nota = $data->Nota;
        $this->paquete->save();

        $this->savePaqueteFuas($data->Fuas);

        $this->saveResumen();

        $this->deleteCompress(); // elimina el zip anterior
        $this->saveCompress();

        return $this->paquete;
    }

    private function savePaqueteFuas(array $array)
    {
        $idFuas = collect($array)->pluck('id')->toArray();

        $fuas = Fua::with([
            // 'FuaAdicional',
            'FuaDiagnosticos',
            'FuaInsumos',
            'FuaMedicamentos',
            'FuaProcedimientos',
            'FuaSmis',
            'FuaServiciosAdicionales',
            'FuaResponsable'
        ])->whereIn('IdFua', $idFuas)->get();

        $details = $fuas->mapWithKeys(function ($fua) {
            return [
                $fua->IdFua => [
                    'Payload' => json_encode($fua->toArray())
                ]
            ];
        })->toArray();

        $beforeFuas = $this->paquete->Fuas()->pluck('Fuas.IdFua')->toArray();


        $this->paquete->fuas()->sync($details);
        Fua::whereIn('IdFua', $idFuas)->update([
            'IdEstado' => EstadoFua::EMPAQUETADO,
            'EstadoEnvio' => Fua::ESTADO_ENVIO_PENDIENTE,
            'IdPaqueteActual' => $this->paquete->IdPaquete
        ]);

        // desempaquetar fuas eliminados
        $deletesFuas = array_diff($beforeFuas, $idFuas);
        if(count($deletesFuas) > 0) {
            $this->unpackFuas($deletesFuas);
        }
    }

    private function saveResumen()
    {
        $emisor = $this->paquete->Digitador;

        $this->paquete->load([
            'Fuas.FuaDiagnosticos',
            'Fuas.FuaProcedimientos',
            'Fuas.FuaMedicamentos',
            'Fuas.FuaInsumos',
            'Fuas.FuaSmis',
            'Fuas.FuaServiciosAdicionales'
        ]);

        $fuas = $this->paquete->Fuas;

        $this->paquete->Resumen->VersionTrama = $this->versionTrama;
        $this->paquete->Resumen->NombreApp = $this->appName;
        $this->paquete->Resumen->VersionApp = $this->appVersion;
        $this->paquete->Resumen->VersionEnvio = '1';

        $this->paquete->Resumen->Anio = $this->paquete->Anio;
        $this->paquete->Resumen->Mes = $this->paquete->Mes;
        $this->paquete->Resumen->NroEnvio = $this->paquete->Correlativo;
        $this->paquete->Resumen->NombrePaquete = $this->paquete->Nombre;
        $this->paquete->Resumen->CantATE = $fuas->count();
        $this->paquete->Resumen->CantSMI = $fuas->pluck('FuaSmis')->flatten()->count();
        $this->paquete->Resumen->CantDIA = $fuas->pluck('FuaDiagnosticos')->flatten()->count();
        $this->paquete->Resumen->CantMED = $fuas->pluck('FuaMedicamentos')->flatten()->count();
        $this->paquete->Resumen->CantINS = $fuas->pluck('FuaInsumos')->flatten()->count();
        $this->paquete->Resumen->CantPRO = $fuas->pluck('FuaProcedimientos')->flatten()->count();
        $this->paquete->Resumen->CantSER = $fuas->pluck('FuaServiciosAdicionales')->flatten()->count();
        $this->paquete->Resumen->CantNRN = 0; // RECIEN NACIDOS (S)
        $this->paquete->Resumen->CantTRA = 0; // TRANSPORTE (N)
        $this->paquete->Resumen->CantVIA = 0; // VIATICOS (N)
        $this->paquete->Resumen->CantOTRG = 0; // RENDICION DE GATOS TRANSPORTE (N)
        $this->paquete->Resumen->IdTipoDocEmisor = $emisor->TipoDocumento->CodigoSIS;
        $this->paquete->Resumen->NroDocEmisor = $emisor->NroDocumento;
        $this->paquete->Resumen->save();
        // dd('Resumen', $this->paquete->Resumen->toArray());
    }

    private function saveCompress()
    {
        $fuas = $this->paquete->Fuas;

        // ATENCION.TXT             (*S)
        // ATENCIONDIA.TXT          (*S)
        // ATENCIONINS.TXT          (*S)
        // ATENCIONNOAFI.TXT        (*N)
        // ATENCIONMED.TXT          (*S)
        // ATENCIONPRO.TXT          (*S)
        // ATENCIONRN.TXT           (*S)
        // ATENCIONSER.TXT          (*S)
        // ATENCIONSMI.TXT          (*S)
        // ATENCIONTRA.TXT          (*N)
        // ATENCIONVIA.TXT          (*N)
        // ATENCIONOTRG.TXT         (*N)
        // RESUMEN.TXT              (*S)

        $frames = [
            'ATENCION' => null,
            'ATENCIONDIA' => null,
            'ATENCIONINS' => null,
            'ATENCIONMED' => null,
            'ATENCIONPRO' => null,
            'ATENCIONRN' => null,
            'ATENCIONSER' => null,
            'ATENCIONSMI' => null,
            'RESUMEN' => null,
        ];

        foreach($frames as $key => $value) {
            switch($key) {
                case 'ATENCION':
                    $lines = AtencionFrameBuilder::collection($fuas, $this->paquete->Digitador);
                    $frames[$key] = implode("\n", $lines);
                    break;
                case 'ATENCIONDIA':
                    $lines = DiagnosticoFrameBuilder::collection($fuas->pluck('FuaDiagnosticos')->flatten());
                    $frames[$key] = implode("\n", $lines);
                    break;
                case 'ATENCIONINS':
                    $lines = InsumoFrameBuilder::collection($fuas->pluck('FuaInsumos')->flatten());
                    $frames[$key] = implode("\n", $lines);
                    break;
                case 'ATENCIONMED':
                    $lines = MedicamentoFrameBuilder::collection($fuas->pluck('FuaMedicamentos')->flatten());
                    $frames[$key] = implode("\n", $lines);
                    break;
                case 'ATENCIONRN':
                    // TODO: NOT IMPLEMENTED
                    $frames[$key] = "";
                    break;
                case 'ATENCIONPRO':
                    $lines = ProcedimientoFrameBuilder::collection($fuas->pluck('FuaProcedimientos')->flatten());
                    $frames[$key] = implode("\n", $lines);
                    break;
                case 'ATENCIONSER':
                    $lines = ServicioAdicionalFrameBuilder::collection($fuas->pluck('FuaServiciosAdicionales')->flatten());
                    $frames[$key] = implode("\n", $lines);
                    break;
                case 'ATENCIONSMI':
                    $lines = SmiFrameBuilder::collection($fuas->pluck('FuaSmis')->flatten());
                    $frames[$key] = implode("\n", $lines);
                    break;
                case 'RESUMEN':
                    $lines = (new ResumenFrameBuilder())->build($this->paquete->Resumen, false);
                    $frames[$key] = implode("\n", $lines);
                    break;
            }
        }

        // GENERATE COMPRESS ARCHIVE
        $password = param('SOASIS.PASSWORD_ZIP');
        $packageFolder = storage_path('app/packages');
        $packageFolderTmp = storage_path('app/packages/tmp');
        if(!file_exists($packageFolder)) mkdir($packageFolder, 0777, true);
        if(!file_exists($packageFolderTmp)) mkdir($packageFolderTmp, 0777, true);

        // GENERATE PACKAGE FOLDER
        $tmpFolder = $this->generatePackageFolder($packageFolderTmp, $frames);

        // COMPRESS PACKAGE FOLDER
        $filePath = $packageFolder.'/'.$this->paquete->Nombre;
        $res = zipped($tmpFolder, $filePath, $password);
        $this->deleteFolder($tmpFolder);

        $res = (array) $res;
        $succes = $res['success']?? false;

        if(!$succes) {
            throw new \Exception($res['message']?? 'Error (res=null) al generar el zip', 1);
        }

        $this->paquete->Archivo = 'app/packages/'.$this->paquete->Nombre;
        $this->paquete->save();

        return true;
    }


    public function generatePackageFolder(string $baseFolder, array $frames)
    {
        $packageFolder = $baseFolder.'/'.uniqid();
        if(!file_exists($packageFolder)) mkdir($packageFolder);

        foreach($frames as $key => $value) {
            file_put_contents($packageFolder.'/'.$key.'.TXT', $value);
        }

        return $packageFolder;
    }

    private function generatePackageCorrelatie(Periodo $periodo, ?string $correlativoManual)
    {
        $correlativo = null;

        if(!$correlativoManual) {
            $numero = intval($periodo->Correlativo) + 1;
            $correlativo = str_pad($numero, 5, '0', STR_PAD_LEFT);
            $periodo->Correlativo = $correlativo;
            $periodo->save();
        }else {
            $correlativo = str_pad($correlativoManual, 5, '0', STR_PAD_LEFT);
        }

        return $correlativo;
    }

    private function generatePackageName(Periodo $periodo, string $correlativo)
    {
        return implode('', [
            $this->codigoRenaes,
            $periodo->Anio,
            $periodo->Mes,
            $correlativo
        ]);
    }

    function deleteFolder($carpeta) {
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

}
