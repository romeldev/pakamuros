<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use App\SIGH\Models\Common\Empleado;
use Modules\SISPRO\Jobs\EnviarPaquete;
use Modules\SISPRO\Models\Maestra\EstadoEnvio;
use Modules\SISPRO\Models\Maestra\EstadoPaquete;

class Resumen extends ModelSISPRO {

    protected $table = 'resumenes';

    protected $primaryKey =  'IdResumen';

    protected $fillable = [
        'IdPaquete',
        'Anio',
        'Mes',
        'NroEnvio',
        'NombrePaquete',
        'VersionTrama',
        'CantATE',
        'CantSMI',
        'CantDIA',
        'CantMED',
        'CantINS',
        'CantPRO',
        'CantSER',
        'CantNRN',

        'CantTRA',  //new
        'CantVIA',  //new
        'CantOTRG', //new

        'NombreApp',
        'VersionApp',
        'VersionEnvio',
        'IdTipoDocEmisor',
        'NroDocEmisor',
    ];

    protected $casts = [
        'IdPaquete' => 'integer',
        'CantATE' => 'integer',
        'CantSMI' => 'integer',
        'CantDIA' => 'integer',
        'CantMED' => 'integer',
        'CantINS' => 'integer',
        'CantPRO' => 'integer',
        'CantSER' => 'integer',
        'CantNRN' => 'integer',
        'CantTRA' => 'integer',
        'CantVIA' => 'integer',
        'CantOTRG' => 'integer',
        'IdTipoDocEmisor' => 'integer',
    ];

    public function fuaAtenciones()
    {
        return $this->hasMany(Fua::class, 'IdResumen', 'IdResumen');
    }

    public function paquete()
    {
        return $this->hasOne(Paquete::class, 'IdResumen', 'IdResumen')->withDefault();
    }

    public function getTramaAttribute()
    {
        $trama = new GeneradorTrama('Resumen');

        // 1. Año (4 dígitos)
        $trama->setValue(1, $this->Anio);

        // 2. Mes (2 dígitos) p.ej. "01" es “Enero”.
        $trama->setValue(2, $this->Mes);

        // 3. Numero de Envío (5 dígitos) p.ej. “00001”
        $trama->setValue(3, $this->NroEnvio);

        // 4. Nombre del Paquete (incluyendo la extensión .zip)
        $trama->setValue(4, $this->NombrePaquete);

        // 5. Versión de la Trama
        $trama->setValue(5, $this->VersionTrama);

        // 6. Cantidad de registros del archivo ATENCION.txt
        $trama->setValue(6, $this->CantATE);

        // 7. Cantidad de registros del archivo ATENCIONSMI.txt
        $trama->setValue(7, $this->CantSMI);

        // 8. Cantidad de registros del archivo ATENCIONDIA.txt
        $trama->setValue(8, $this->CantDIA);

        // 9. Cantidad de registros del archivo ATENCIONMED.txt
        $trama->setValue(9, $this->CantMED);

        // 10. Cantidad de registros del archivo ATENCIONINS.txt
        $trama->setValue(10, $this->CantINS);

        // 11. Cantidad de registros del archivo ATENCIONPRO.txt
        $trama->setValue(11, $this->CantPRO);

        // 12. Cantidad de registros del archivo ATENCIONSER.txt
        $trama->setValue(12, $this->CantSER);

        // 13. Cantidad de registros del archivo ATENCIONRN.txt
        $trama->setValue(13, $this->CantNRN);

        // 14. Nombre del Aplicativo
        $trama->setValue(14, $this->NombreApp);

        // 15. Versión de la Trama
        $trama->setValue(15, $this->VersionApp);

        // 16. Versión de envío
        $trama->setValue(16, $this->VersionEnvio);

        // 17. Tipo de documento del responsable de envío (1=DNI, 3=CE)
        $trama->setValue(17, $this->IdTipoDocEmisor);

        // 18. Número de documento del responsable de envío
        $trama->setValue(18, $this->NroDocEmisor);

        $parts = $trama->getParts();

        return implode("\n", $parts);
    }

    public function getTrama()
    {
        // 1. Año (4 dígitos)
        $parts[] = $this->Anio;
        // 2. Mes (2 dígitos) p.ej. "01" es “Enero”.
        $parts[] = $this->Mes;
        // 3. Numero de Envío (5 dígitos) p.ej. “00001”
        $parts[] = $this->NroEnvio;
        // 4. Nombre del Paquete (incluyendo la extensión .zip)
        $parts[] = $this->NombrePaquete;
        // 5. Versión de la Trama
        $parts[] = $this->VersionTrama;
        // 6. Cantidad de registros del archivo ATENCION.txt
        $parts[] = $this->CantATE;
        // 7. Cantidad de registros del archivo ATENCIONSMI.txt
        $parts[] = $this->CantSMI;
        // 8. Cantidad de registros del archivo ATENCIONDIA.txt
        $parts[] = $this->CantDIA;
        // 9. Cantidad de registros del archivo ATENCIONMED.txt
        $parts[] = $this->CantMED;
        // 10. Cantidad de registros del archivo ATENCIONINS.txt
        $parts[] = $this->CantINS;
        // 11. Cantidad de registros del archivo ATENCIONPRO.txt
        $parts[] = $this->CantPRO;
        // 12. Cantidad de registros del archivo ATENCIONSER.txt
        $parts[] = $this->CantSER;
        // 13. Cantidad de registros del archivo ATENCIONRN.txt
        $parts[] = $this->CantNRN;
        // 14. Nombre del Aplicativo
        $parts[] = $this->NombreApp;
        // 15. Versión de la Trama
        $parts[] = $this->VersionApp;
        // 16. Versión de envío
        $parts[] = $this->VersionEnvio;
        // 17. Tipo de documento del responsable de envío (1=DNI, 3=CE)
        $parts[] = $this->IdTipoDocEmisor;
        // 18. Número de documento del responsable de envío
        $parts[] = $this->NroDocEmisor;

        return implode("\n", $parts);
    }

    public function deleteData()
    {
        foreach($this->fuaAtenciones as $fuaAtencion) {
            // Librerar atenciones SIGH enlazadas
            foreach($fuaAtencion->Atenciones as $atencion) {
                $atencion->update(['IdFuaAtencion' => null]);
            }

            $fuaAtencion->adicional()->delete();
            $fuaAtencion->fuaResponsable()->delete();

            $fuaAtencion->fuaAtencionSmis()->delete();
            $fuaAtencion->fuaAtencionDiagnosticos()->delete();
            $fuaAtencion->fuaAtencionMedicamentos()->delete();
            $fuaAtencion->fuaAtencionInsumos()->delete();
            $fuaAtencion->fuaAtencionProcedimientos()->delete();
            $fuaAtencion->delete();

            FuaTmp::add($fuaAtencion->FuaDisa, $fuaAtencion->FuaLote, $fuaAtencion->FuaNumero); // conservar numero para reusarlo
        }

        $this->deleteZip();
        $this->paquete()->delete();
        $this->delete();
        return true;
    }

    public static function generate($anio, $mes, $IdFuaAtenciones=[])
    {
        $generadorPaquete = GeneradorPaquete::next();

        $nombrePaquete = $generadorPaquete->nombre();

        $emisor = Empleado::find(auth()->id());

        $fuaAtenciones = FuaAtencion::whereIn('IdFuaAtencion', $IdFuaAtenciones)->with([
            'FuaAtencionDiagnosticos',
            'FuaAtencionProcedimientos',
            'FuaAtencionMedicamentos',
            'FuaAtencionInsumos',
            'FuaAtencionSmis',
            'FuaServiciosAdicionales',
        ])->get();

        $resumen = new FuaResumen();
        $resumen->Anio = $generadorPaquete->Anio;
        $resumen->Mes = $generadorPaquete->Mes;
        $resumen->NroEnvio = $generadorPaquete->Numero;
        $resumen->NombrePaquete = $nombrePaquete.'.zip';
        $resumen->VersionTrama = '0230'; // Version 2.3
        $resumen->CantATE = $fuaAtenciones->count();
        // $resumen->CantSMI = $fuaAtenciones->pluck('FuaAtencionSmis')->flatten()->count();
        $resumen->CantSMI = 0;
        $resumen->CantDIA = $fuaAtenciones->pluck('FuaAtencionDiagnosticos')->flatten()->count();
        $resumen->CantMED = $fuaAtenciones->pluck('FuaAtencionMedicamentos')->flatten()->count();
        $resumen->CantINS = $fuaAtenciones->pluck('FuaAtencionInsumos')->flatten()->count();
        $resumen->CantPRO = $fuaAtenciones->pluck('FuaAtencionProcedimientos')->flatten()->count();
        $resumen->CantSER = $fuaAtenciones->pluck('FuaServiciosAdicionales')->flatten()->count();
        $resumen->CantNRN = 0;
        $resumen->NombreApp = env('APP_NAME', 'SISPRO');
        $resumen->VersionApp = env('APP_VERSION', '1.0.1');
        $resumen->VersionEnvio = '1';
        $resumen->IdTipoDocEmisor = $emisor->TipoDocumento->CodigoSIS;
        $resumen->NroDocEmisor = trim($emisor->DNI);
        $resumen->save();
        // Vincular el resumen a cada FuaAtencion
        foreach($fuaAtenciones as $fuaAtencion){
            $fuaAtencion->update(['IdResumen' => $resumen->IdResumen]);
        }

        $sizGenerado = $resumen->generaZip();

        $resumen->Paquete->IdEstadoEnvio = EstadoEnvio::PENDIENTE;
        $resumen->Paquete->IdEstado = EstadoPaquete::LOCAL;
        $resumen->Paquete->save();

        EnviarPaquete::dispatch($resumen->IdResumen)->onQueue('EnviarPaquete');

        return $resumen;
    }

    public function generaZip()
    {
        $fuaAtenciones = $this->FuaAtenciones->load([
            'FuaAtencionDiagnosticos',
            'FuaAtencionProcedimientos',
            'FuaAtencionMedicamentos',
            'FuaAtencionInsumos',
            'FuaAtencionSmis',
        ]);
        // dd('fuaAtenciones', $fuaAtenciones->toArray());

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

        foreach($fuaAtenciones as $fuaAtencion){
            $tramas['Atenciones'][] = $fuaAtencion->trama;

            foreach($fuaAtencion->FuaAtencionDiagnosticos as $fuaAtencionDiagnostico){
                $tramas['Diagnosticos'][] = $fuaAtencionDiagnostico->trama;
            }

            foreach($fuaAtencion->FuaAtencionMedicamentos as $fuaAtencionMedicamento){
                $tramas['Medicamentos'][] = $fuaAtencionMedicamento->trama;
            }

            foreach($fuaAtencion->FuaAtencionInsumos as $fuaAtencionInsumo){
                $tramas['Insumos'][] = $fuaAtencionInsumo->trama;
            }

            foreach($fuaAtencion->FuaAtencionProcedimientos as $fuaAtencionProcedimiento){
                $tramas['Procedimientos'][] = $fuaAtencionProcedimiento->trama;
            }

            // foreach($fuaAtencion->FuaAtencionSmis as $fuaAtencionSmi){
            //     $tramas['Smis'][] = $fuaAtencionSmi->trama;
            // }
        }

        $tramas['Resumen'][] = $this->trama;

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
        $output = storage_path("app/fua/$this->NombrePaquete");
        $res = zipped($tempFolder, $output, $password);
        return $res->success;
    }

    public function deleteZip(){
        $path = storage_path("app/fua/$this->NombrePaquete");
        if(file_exists($path)){
            unlink($path);
        }
    }
}
