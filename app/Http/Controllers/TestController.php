<?php
namespace App\Http\Controllers;

use App\Core\JPKTool;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ReadImport;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Modules\Common\Models\Establecimiento;
use Modules\OpenClinic\Models\SisTrama;
use Modules\Refcon\Models\Estab;
use Modules\SISPRO\Models\Fua;
use Modules\SISPRO\Models\Paquete;

class TestController extends Controller
{
    public function index(Request $request)
    {
        // $atencion = Atencion::query()
        //     ->where('IdTipoServicio', 1)
        //     ->has('Diagnosticos', '>', 3)
        //     ->has('RecetasFarm', '>', 1)
        //     ->has('AtencionInterconsultas', '>', 1)
        //     ->first();


        // dd($atencion->toArray());

        // for ($i=0; $i < 3 ; $i+=2) { 
        //     echo "linea $i <br>";
        // }
        $this->crearDbf();
        
    }

    public function crearDbf()
    {

        // DBASE_TYPE_DBASE = 3;
        // DBASE_TYPE_FOXPRO = 48;

        $empleados = Empleado::limit(10)->get();

        $estructura = [
            ["Nombre", "C", 100],  // C: Character, 50: longitud
            ["Documento", "C", 15],  // N: Numeric, 10: longitud total, 2: decimales
        ];
        
        // Crear el archivo DBF
        $dbf = dbase_create('C:\laragon\www\pakamuros\example\empleados.dbf', $estructura, 48);
        
        if (!$dbf) {
            echo 'Error al crear el archivo DBF';
            exit;
        }
        
        // Añadir los datos al archivo DBF
        foreach ($empleados as $fila) {
            $registro = [];
            foreach ($estructura as $campo) {
                $registro[0] = $fila->ApellidosNombres;
                $registro[1] = $fila->NroDocumento;
            }

            dbase_add_record($dbf, $registro);
        }
        
        // Cerrar el archivo DBF
        dbase_close($dbf);

        exec('shpadd -c UTF-8 empleados.dbf');
        
        echo 'Archivo DBF creado con éxito';
    }

    public function testPdfWriteText()
    {
        $x = JPKTool::exec('pdf:write-text', [
            'input' => base_path("example\\FIRMA_GRC_SERVICIO.pdf"),
            'text' => 'Este documento esta firmado digitalmente, para verficiar su autenticidad ingrese a la siguiente direccion: https://www.gob.pe/autoridad-nacional-de-certificacion-digital',
            'fontSize' => '6',
            'posY' => '-10',
        ]);
        dd($x);
    }

    public function generaZip($path, $password)
    {
        $zip = new \ZipArchive;
        if ($zip->open($path, \ZipArchive::CREATE) === TRUE) {
            $zip->setPassword($password);

            $files = [
                'ATENCION.TXT' => 'atencion...',
                'ATENCIONDIA.TXT' => 'diagnostico...',
                'ATENCIONINS.TXT' => 'insumos...',
                'ATENCIONMED.TXT' => 'medicamentos...',
                'ATENCIONPRO.TXT' => 'procedimientos...',
                'ATENCIONRN.TXT' => 'recien nacido...',
                'ATENCIONSER.TXT' => 'servicios...',
                'ATENCIONSMI.TXT' => 'materno infantil...',
                'RESUMEN.TXT' => 'resumen...'
            ];

            foreach ($files as $filename => $content) {
                $zip->addFromString($filename, $content);
                // Cifrar el archivo con la contraseña
                $zip->setEncryptionName($filename, \ZipArchive::EM_AES_256, $password);
            }

            $zip->close();
        }

        dd('ok');
    }

    function readZip($path, $password)
    {
        $files = [];
        $zip = new \ZipArchive;
        if ($zip->open($path, \ZipArchive::RDONLY) === TRUE) {
            $zip->setPassword($password);
            for ($i = 0; $i < $zip->numFiles; $i++) {
                if($zip->getFromIndex($i)===false) {
                    throw new \Exception('Error al abrir el archivo. Verifique la contraseña');
                }

                $filename = $zip->getNameIndex($i);
                if (strtoupper(pathinfo($filename, PATHINFO_EXTENSION)) == 'TXT') {
                    $files[$filename] = $zip->getFromIndex($i);
                }
            }
            $zip->close();
        }

        return $files;
    }

    function createPaquete()
    {
        $fuas = DB::connection('sispro')->table('vw_fuas_observados_solo_refingreso')->get();

        // agrugar cada 400 fuas
        $grupos = $fuas->chunk(400);

        foreach($grupos as $grupo)
        {
            $fuas = $grupo->map(function($item){
                return [
                    'IdFua' => $item->IdFua,
                ];
            })->toArray();


            $data = (object)[
                'IdPeriodo' => 5,
                'Anio' => "2024",
                'Mes' => "03",
                'Correlativo' => null,
                'Fuas' => $fuas,
            ];

            $this->storePaquete($data);
        }

        dd('paquetes generados');
    }


    function storePaquete($request)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $paquete = (new Paquete())->saveData($request);
            // $a = Auditoria::Agregar( auth()->id(), Auditoria::AGREGAR, $paquete->IdPaquete, $paquete->getTable(), deviceName(), '' );
            // dd('generado!');
            DB::connection('sispro')->commit();
            // dd('generado!');
            return true;
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            dd('exeption', $e->getMessage());
        }
    }



    public function seed()
    {
        // memoria sin limite
        ini_set('memory_limit', '-1');
        $this->homologarEstabMinsa();
        $this->homologarEstabOtros();
    }

    public function homologarEstabMinsa()
    {
        $sectoresMinsa = [1,7,8,9];

        $estabsNow = Estab::whereIn('CodigoSector', $sectoresMinsa)->get();

        $estabsOld= Establecimiento::get();

        $codigosToDelete = $estabsOld->pluck('Codigo')->diff($estabsNow->pluck('CodigoUnico'));

        $codigosToCreate = $estabsNow->pluck('CodigoUnico')->diff($estabsOld->pluck('Codigo'));

        $codigosToUpdate = $estabsOld->pluck('Codigo')->intersect($estabsNow->pluck('CodigoUnico'));

        // dd([
        //     'codigosToDelete' => $codigosToDelete->count(),
        //     'codigosToCreate' => $codigosToCreate->count(),
        //     'codigosToUpdate' => $codigosToUpdate->count(),
        //     'totalOld' => $estabsOld->count(),
        //     'totalNow' => $estabsNow->count(),
        // ]);


        DB::connection('sigh')->beginTransaction();
        try {
            // DELETE
            $deletes = 0;
            foreach($codigosToDelete as $codigo)
            {
                $estab = Establecimiento::where('Codigo', $codigo)->first();
                if($estab){
                    $estab->DeletedAt = now()->format('d-m-Y H:i');
                    $estab->save();
                    $deletes++;
                }
            }

            // UPDATE
            $updates = 0;
            foreach($codigosToUpdate as $codigo)
            {
                $estabNow = Estab::where('CodigoUnico', $codigo)->first();
                $estabOld = Establecimiento::where('Codigo', $codigo)->first();

                if($estabOld && $estabNow){
                    $estabOld->Nombre = $estabNow->NombreEstablecimiento;
                    $estabOld->UpdatedAt = now()->format('d-m-Y H:i');
                    $estabOld->save();
                    $updates++;
                }
            }

            // CREATE
            $creates = 0;
            foreach($codigosToCreate as $codigo)
            {
                $estabNow = Estab::where('CodigoUnico', $codigo)->first();
                if($estabNow){
                    $estab = new Establecimiento();
                    $estab->IdEstablecimiento = Establecimiento::max('IdEstablecimiento') + 1;
                    $estab->Codigo = $estabNow->CodigoUnico;
                    $estab->Nombre = $estabNow->NombreEstablecimiento;
                    $estab->Tipo = 'MINSA';
                    $estabOld->CreatedAt = now()->format('d-m-Y H:i');
                    $estab->save();
                    $creates++;
                }
            }

            // dd([
            //     'deletes' => $deletes,
            //     'updated' => $updates,
            //     'creates' => $creates,
            //     'codigosToDelete' => $codigosToDelete->count(),
            //     'codigosToCreate' => $codigosToCreate->count(),
            //     'codigosToUpdate' => $codigosToUpdate->count(),
            //     'totalOld' => $estabsOld->count(),
            //     'totalNow' => $estabsNow->count(),
            // ]);

            DB::connection('sigh')->commit();
            dd('Success Minsa');
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            dd('Exception: '.$e->getMessage());
        }
    }

    public function homologarEstabOtros()
    {
        $sectoresMinsa = [1,7,8,9];

        $estabsNow = Estab::whereNotIn('CodigoSector', $sectoresMinsa)->get();

        $estabsOld= Establecimiento::where('Tipo', '<>', 'MINSA')->get();

        $codigosToDelete = $estabsOld->pluck('Codigo')->diff($estabsNow->pluck('CodigoUnico'));

        $codigosToCreate = $estabsNow->pluck('CodigoUnico')->diff($estabsOld->pluck('Codigo'));

        $codigosToUpdate = $estabsOld->pluck('Codigo')->intersect($estabsNow->pluck('CodigoUnico'));

        DB::connection('sigh')->beginTransaction();
        try {
            // DELETE
            $deletes = 0;
            foreach($codigosToDelete as $codigo)
            {
                $estab = Establecimiento::where('Codigo', $codigo)->first();
                if($estab){
                    $estab->DeletedAt = now()->format('d-m-Y H:i');
                    $estab->save();
                    $deletes++;
                }
            }

            // UPDATE
            $updates = 0;
            foreach($codigosToUpdate as $codigo)
            {
                $estabNow = Estab::where('CodigoUnico', $codigo)->first();
                $estabOld = Establecimiento::where('Codigo', $codigo)->first();

                if($estabOld && $estabNow){
                    $estabOld->Nombre = $estabNow->NombreEstablecimiento;
                    $estabOld->UpdatedAt = now()->format('d-m-Y H:i');
                    $estabOld->save();
                    $updates++;
                }
            }

            // CREATE
            $creates = 0;
            foreach($codigosToCreate as $codigo)
            {
                $estabNow = Estab::where('CodigoUnico', $codigo)->first();
                if($estabNow){
                    $estab = new Establecimiento();
                    $estab->IdEstablecimiento = Establecimiento::max('IdEstablecimiento') + 1;
                    $estab->Codigo = $estabNow->CodigoUnico;
                    $estab->Nombre = $estabNow->NombreEstablecimiento;
                    $estab->Tipo = 'OTROS';
                    $estab->CreatedAt = now()->format('d-m-Y H:i');
                    $estab->save();
                    $creates++;
                }
            }

            // dd([
            //     'deletes' => $deletes,
            //     'updated' => $updates,
            //     'creates' => $creates,
            //     'codigosToDelete' => $codigosToDelete->count(),
            //     'codigosToCreate' => $codigosToCreate->count(),
            //     'codigosToUpdate' => $codigosToUpdate->count(),
            //     'totalOld' => $estabsOld->count(),
            //     'totalNow' => $estabsNow->count(),
            // ]);

            DB::connection('sigh')->commit();
            dd('Success Otros');
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            dd('Exception: '.$e->getMessage());
        }
    }
}
