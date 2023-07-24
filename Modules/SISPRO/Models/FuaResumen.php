<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use App\SIGH\Models\Common\Empleado;

class FuaResumen extends ModelSISPRO {

    protected $table = 'fua_resumenes';

    protected $primaryKey =  'IdResumen';

    protected $fillable = [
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
        'NombreApp',
        'VersionApp',
        'VersionEnvio',
        'IdTipoDocEmisor',
        'NroDocEmisor',
    ];

    protected $casts = [
        'CantATE' => 'integer',
        'CantSMI' => 'integer',
        'CantDIA' => 'integer',
        'CantMED' => 'integer',
        'CantINS' => 'integer',
        'CantPRO' => 'integer',
        'CantSER' => 'integer',
        'CantNRN' => 'integer',
        'IdTipoDocEmisor' => 'integer',
    ];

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

        return implode('|', $parts);
    }

    public static function calCodigoRenaes()
    {
        $codigo = parametro(280); //'COD RENAES'
        $codigo = str_pad($codigo, 8, '0', STR_PAD_LEFT);
        return $codigo;
    }


    public static function calNroEnvio($anio, $mes)
    {
        $ultimoResumen = FuaResumen::where('Anio', $anio)
            ->where('Mes', $mes)
            ->orderBy('NroEnvio', 'desc')
            ->first();

        return $ultimoResumen==null? '00001': str_pad($ultimoResumen->NroEnvio+1, 5, '0', STR_PAD_LEFT);
    }

    public static function generate($anio, $mes, $IdFuaAtenciones=[])
    {
        $nroEnvio = self::calNroEnvio($anio, $mes);

        $nombrePaquete = implode('', [self::calCodigoRenaes(), $anio, $mes, $nroEnvio]);

        $emisor = Empleado::find(auth()->id());

        $fuaAtenciones = FuaAtencion::whereIn('IdFuaAtencion', $IdFuaAtenciones)->with([
            'FuaAtencionDiagnosticos',
            'FuaAtencionProcedimientos',
            'FuaAtencionMedicamentos',
            'FuaAtencionInsumos',
        ])->get();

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

            foreach($fuaAtencion->FuaAtencionSmis as $fuaAtencionSmi){
                $tramas['Smis'][] = $fuaAtencionSmi->trama;
            }
        }

        $resumen = new FuaResumen();
        $resumen->Anio = $anio;
        $resumen->Mes = $mes;
        $resumen->NroEnvio = $nroEnvio;
        $resumen->NombrePaquete = $nombrePaquete.'.zip';
        $resumen->VersionTrama = '0230'; // Version 2.3
        $resumen->CantATE = count($tramas['Atenciones']);
        $resumen->CantSMI = count($tramas['Smis']);
        $resumen->CantDIA = count($tramas['Diagnosticos']);
        $resumen->CantMED = count($tramas['Medicamentos']);
        $resumen->CantINS = count($tramas['Insumos']);
        $resumen->CantPRO = count($tramas['Procedimientos']);
        $resumen->CantSER = 0;
        $resumen->CantNRN = 0;
        $resumen->NombreApp = env('APP_NAME', 'SISPRO');
        $resumen->VersionApp = env('APP_VERSION', '1.0.1');
        $resumen->VersionEnvio = '1';
        $resumen->IdTipoDocEmisor = $emisor->TipoDocumento->CodigoSIS;
        $resumen->NroDocEmisor = trim($emisor->DNI);
        $resumen->save();
        $tramas['Resumen'][] = $resumen->trama;
        // dd('resumen', $resumen->toArray());

        // Vincular el resumen a cada FuaAtencion
        foreach($fuaAtenciones as $fuaAtencion){
            $fuaAtencion->update(['IdResumen' => $resumen->IdResumen]);
        }

        $password = env('SIS_ZIP_CRYPKEY', '123456');
        $output = storage_path("app/fua/$nombrePaquete.zip");
        self::generaZip($tramas, $output, $password);

        return $resumen;
    }

    public static function generaZip($data, $output, $password)
    {
        $textAtenciones = implode("\n", $data['Atenciones']);
        $textDiagnosticos = implode("\n", $data['Diagnosticos']);
        $textMedicamentos = implode("\n", $data['Medicamentos']);
        $textInsumos = implode("\n", $data['Insumos']);
        $textProcedimientos = implode("\n", $data['Procedimientos']);
        $textSmis = implode("\n", $data['Smis']);
        $textRns = implode("\n", $data['Rns']);
        $textServicios = implode("\n", $data['Servicios']);
        $textResumen = implode("\n", $data['Resumen']);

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

        $res = zipped($tempFolder, $output, $password);
        return $res->success;
    }
}
