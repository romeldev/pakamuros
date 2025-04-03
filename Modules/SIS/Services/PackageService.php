<?php

namespace Modules\SIS\Services;

use Modules\SIS\Contracts\PackageInterface;
use Modules\SISPRO\Models\Fua;
use Modules\SISPRO\Models\Maestra\EstadoFua;
use Modules\SISPRO\Models\Maestra\EstadoPaquete;
use Modules\SISPRO\Models\Paquete;
use Modules\SISPRO\Models\Periodo;

class PackageService implements PackageInterface
{
    protected string $codigoRenaes;

    protected Paquete $paquete;

    protected string $versionTrama;

    protected string $appName;

    protected string $appVersion;

    public function __construct()
    {
        $this->versionTrama = '0310';
        $this->codigoRenaes = $this->loadCodigoRenaes();
        $this->appName = config('app.name');
        $this->appVersion = config('app.version');
    }

    public function loadCodigoRenaes()
    {
        $codigo = param('DATOS_GENERALES.COD RENAES');

        if(trim($codigo) === '') {
            throw new \Exception('El codigo RENAES no esta configurado');
        }

        return str_pad($codigo, 8, '0', STR_PAD_LEFT);
    }

    public function destroy(int $id)
	{
		// Implement the destroy logic here
	}

	public function compress()
	{
		// Implement the compress logic here
	}

	public function create(object $data): Paquete
	{
        $periodo = Periodo::find($data->IdPeriodo);
        $correlativo = $this->generatePackageCorrelatie($periodo, $data->Correlativo);
        $nombre = $this->generatePackageName($periodo, $correlativo);

        $this->paquete = new Paquete();
        $this->paquete->IdEstado = EstadoPaquete::REGISTRADO;
        $this->paquete->IdPeriodo = $data->IdPeriodo;
        $this->paquete->Anio = $data->Anio;
        $this->paquete->Mes = $data->Mes;
        $this->paquete->Correlativo = $correlativo;
        $this->paquete->Nombre = $nombre.'.zip';
        $this->paquete->FechaRegistro = now();
        $this->paquete->IdDigitador = auth()->id();
        $this->paquete->Nota = $data->Nota;
        $this->paquete->save();
        // dd('paquete', $this->paquete->toArray());

        $this->savePaqueteFuas($this->getIdFuas($data));

        $this->saveResumen();

        $this->saveCompress();

        return $package;
	}

    private function savePaqueteFuas(array $idFuas)
    {
        $this->paquete->fuas()->sync($idFuas);
        Fua::whereIn('IdFua', $idFuas)->update([
            'IdEstado' => EstadoFua::EMPAQUETADO
        ]);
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
        $packageFolderTmp = storage_path('app/packages_tmp');
        // $packageFolder = "C:\\Users\\romel\\Desktop\\pk_store\\packages";
        // $packageFolderTmp = "C:\\Users\\romel\\Desktop\\pk_store\\packages_tmp";
        if(!file_exists($packageFolder)) mkdir($packageFolder, 0777, true);
        if(!file_exists($packageFolderTmp)) mkdir($packageFolderTmp, 0777, true);

        // GENERATE PACKAGE FOLDER
        $packageFolder = $this->generatePackageFolder($packageFolderTmp, $frames);

        // COMPRESS PACKAGE FOLDER
        $res = zipped($packageFolder, $packageFolder, $password);

        dd($res);



        $res = zipped($tmpFolder, $this->filepathGenerados, $password);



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

    private function getIdFuas(object $data) : array
    {
        $ids = [];
        if($data->PaqueteAuto){
            $ids = collect($data->Fuas)->pluck('IdFua')->toArray();
        }else {
            $ids = $this->parseTextIdsToFuaIds($data->FuasManuales);
        }

        return $ids;
    }

    private function parseTextIdsToFuaIds($text) : array
    {
        $lines = collect(explode("\n", $text))->filter(function($line) {
            $value = trim($line);
            return $value !== '' && ctype_digit($value);
        })->unique()->toArray();

        $fuas = Fua::whereIn('IdFua', $lines)->get();

        $IdFuas = $fuas->pluck('IdFua')->toArray();

        return $IdFuas;
    }

}
