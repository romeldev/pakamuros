<?php
namespace App\Http\Controllers;

use App\Core\DBase;
use App\Core\JPKTool;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
<<<<<<< HEAD
use App\SIGH\Models\Common\Atencion;
=======
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ReadImport;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
>>>>>>> e6163d6747a8cddc096bbb95f2fe2a5f28d7b582
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Models\BalanceHidricoParametro;
use Modules\Enfermeria\Models\Egreso24;
use Modules\Enfermeria\Models\Egreso24Detalle;
use Modules\Enfermeria\Models\SignoVital;
use Modules\Enfermeria\Models\Turno;
use Modules\OpenClinic\Models\SisTrama;
use Modules\Refcon\Models\Estab;
use Modules\SISPRO\Models\Fua;
use Modules\SISPRO\Models\Paquete;

class TestController extends Controller
{
    public function index(Request $request)
    {
<<<<<<< HEAD
        // atenciones con mas de dos estancias
        // $atenciones = Atencion::query()
        //     ->with('Estancias.Servicio')
        //     ->where('IdTipoServicio', TipoServicio::EMERGENCIA)
        //     ->has('Estancias', '>', 2)
        //     ->first();
        // dd($atenciones->toArray());
        $this->generarSignosVitalesYEgresos24();
    }

    function generaSignosVitales($IdAtencion, $Fecha)
    {
        return [
            'IdAtencion' => $IdAtencion,
            'Presion' => rand(95, 131).'/'.rand(45, 85),
            'Temp' => rand(35, 41),
            'Peso' => rand(40, 80),
            'Talla' => rand(140, 190),
            'Pulso' => rand(60, 100),
            'Sato2' => rand(85, 100),
            'Fc' => rand(40, 180),
            'Fr' => rand(10, 70),
            'Fecha' => $Fecha,
            'IdUsuario' => auth()->id(),
        ];
=======
        // $this->manageDbf();

        // $this->createDbf();

        $this->generaCatPre();
>>>>>>> e6163d6747a8cddc096bbb95f2fe2a5f28d7b582
    }

    function generarEgreso24($atencion, $estancia, $Fecha)
    {
        $data = [
            'IdAtencion' => $atencion->IdAtencion,
            'IdEstancia' => $estancia->IdEstancia,
            'SecEstancia' => $estancia->Secuencia,
            'IdResponsable' => auth()->id(),
            'FechaRegistro' => $Fecha,
        ];

<<<<<<< HEAD
        $egreso = Egreso24::create($data);

        $bhParametros = BalanceHidricoParametro::where('Tipo', BalanceHidricoParametro::EGRESO)->get();
        $codigosParams = ['DIUR','DEP','VOM','ASP','DRE01','OE01','OE02'];
        $detalles = [];
        foreach($codigosParams as $codigo)
        {
            $item = $bhParametros->where('Codigo', $codigo)->first();
            $detalles[] = [
                'IdEgreso' => $egreso->IdEgreso,
                'Codigo' => $item->Codigo,
                'Descripcion' => $item->Nombre,
                'Valor' => rand(0, 100),
            ];
        }

        Egreso24Detalle::insert($detalles);
    }

    public function generarSignosVitalesYEgresos24()
    {
        $IdAtencion = '409690';
        $atencion = Atencion::find($IdAtencion);
        $estancia = $atencion->Estancias->last();

        SignoVital::where('IdAtencion', $IdAtencion)->delete();
        Egreso24::where('IdAtencion', $IdAtencion)->delete();

        // TURNOS:
        // M=Mañana: 7:30 a 13:29
        // M=Mañana: 13:30 a 19:29
        // N=Noche: 19:30 a 7:29

        $dias = 17;
        $fechaInicio = $atencion->FechaIngreso;
        // dd($fechaInicio->format('Y-m-d'));

        for($dia=1; $dia <= $dias; $dia++)
        {
            $fecha = $fechaInicio->clone()->addDays($dia);

            // Generar signos vitales 3 veces al dia (uno por cada turno)
            $horaM = Turno::generarHoraAleatoria($fecha, 'M');
            $horaT = Turno::generarHoraAleatoria($fecha, 'T');
            $horaN = Turno::generarHoraAleatoria($fecha, 'N');

            $svM = $this->generaSignosVitales($atencion->IdAtencion, $horaM);
            $svT = $this->generaSignosVitales($atencion->IdAtencion, $horaT);
            $svN = $this->generaSignosVitales($atencion->IdAtencion, $horaN);

            SignoVital::create($svM);
            SignoVital::create($svT);
            SignoVital::create($svN);

            // Generar Egresos24 por cada dia
            $horaE24 = Turno::generarHoraAleatoria($fecha, 'T');
            $this->generarEgreso24($atencion, $estancia, $horaE24);

        }

        dd('Signos vitales y Egresos24 generados');
=======
    public function generaCatPre()
    {

        // leer una carpeta en red \\192.168.27.144\ArchivosDBF\anterior febrero con contraseña
        // leer una carpeta en red \\
        // $file = "Z:\\anterior febrero\\catprec20240301.dbf";
        // $files = scandir($file);


        $calculoDesde = Carbon::parse($periodoCalculo)->startOfMonth();
        $calculoHasta = Carbon::parse($periodoCalculo)->endOfMonth();

        $fechaReporte = Carbon::parse($periodoReporte)->startOfMonth();

        $filename = "C:\\Users\\romel\\Desktop\\tmp\\catprec".$fechaReporte->format('Ymd').".DBF";

        $zipname = "C:\\Users\\romel\\Desktop\\tmp\\Catprec_202405_04210_20240601.zip";

        $data = DB::connection('sigh')->select("exec usp_Select_Reportecatprec_20221006 ?, ?", [$calculoDesde->format('d/m/Y'), $calculoHasta->format('d/m/Y')]);
        // $data = DB::connection('sigh')->select("exec usp_Select_Reportecatprec_20221006 ?, ?", ['2024-06-01', '2024-06-30']); --produccion

        $struct = [
            ['CDISA', 'C', 3],
            ['CPERIODO', 'C', 6],
            ['CCODUE', 'C', 10],
            ['MEDCOD', 'C', 8],
            ['DESCR', 'C', 250],
            ['MEDTIP', 'C', 1],
            ['PREADJ', 'N', 12, 6],
            ['PREDIST', 'N', 12, 6],
            ['PREOPE', 'N', 12, 6],
            ['FECHAMOD', 'D', 8],
            ['REG_SANIT', 'C', 20],
        ];

        $dbase = new DBase($filename);
        $dbase->create($struct);

        foreach($data as $item)
        {
            // format fecha = 20261230
            $fechaMod = Carbon::createFromFormat('d/m/Y', $item->FECHAMOD)->format('Ymd');

            $dbase->addRecord([
                'CDISA' => $item->CDISA,
                'CPERIODO' => $item->CPERIODO,
                'CCODUE' => $item->CCODUE,
                'MEDCOD' => $item->MEDCOD,
                'DESCR' => $item->DESCR,
                'MEDTIP' => $item->MEDTIP,
                'PREADJ' => number_format($item->PREADJ, 6, '.', ''),
                'PREDIST' => number_format($item->PREDIST, 6, '.', ''),
                'PREOPE' => number_format($item->PREOPE, 6, '.', ''),
                'FECHAMOD' => $fechaMod,
                'REG_SANIT' => $item->REG_SANIT,
            ]);
        }
       
        $dbase->close();


        // Generar ZIP
        // Agregar el archivo generado al zip
        $zip = new \ZipArchive;
        if ($zip->open($zipname, \ZipArchive::CREATE) === TRUE) {
            $zip->addFile($filename, basename($filename));
            $zip->close();
        }else {
            throw new \Exception('Error al crear zip');
        }

        dd('dbf y zip generado');
    }

    public function createDbf()
    {
        $empleados = Empleado::all();
        $dbase = new DBase("C:\\laragon\\www\\pakamuros\\example\\EMPLOYEES.DBF");
        $dbase->create([
            ['Nombre', 'C', 100],
            ['Documento', 'N', 15, 2],
            ['Nacimiento', 'N', 8, 0],
        ]);

        foreach($empleados as $empleado)
        {
            $dbase->addRecord([
                'Nombre' => $empleado->ApellidosNombres,
                'Documento' => $empleado->NroDocumento,
                'Nacimiento' => $empleado->FechaNacimiento? $empleado->FechaNacimiento->format('Ymd'): null,
            ]);
        }

        $dbase->close();
    }

    public function manageDbf()
    {
        $dbase = new DBase("C:\\Users\\romel\\Desktop\\tmp\\catpre_real\\catprec20240501.DBF");
        $dbase->open();
        $headers = $dbase->getHeaders();
        $record = $dbase->getRecord(1224);
        $numFields = $dbase->getNumFields();
        $numRecords = $dbase->getNumRecords();
        // $deleteRecord = $dbase->deleteRecord(1225);
        // $addRecord = $dbase->addRecord([
        //     "CDISA" => "16",
        //     "CPERIODO" => "202306",
        //     "CCODUE" => " 4210",
        //     "MEDCOD" => "56",
        //     "DESCR" => "MEDICAMENTO 002",
        //     "MEDTIP" => "M",
        //     "PREADJ" => 0.7,
        //     "PREDIST" => 0.79,
        //     "PREOPE" => 0.69,
        //     "FECHAMOD" => "20250228",
        //     "REG_SANIT" => "EN00308",
        // ]);


        $dbase->close();


        dd([
            'numRecords' => $numRecords,
            'headers' => $headers,
            'record' => $record,
            // 'deleteRecord', $deleteRecord,
        ]);
>>>>>>> e6163d6747a8cddc096bbb95f2fe2a5f28d7b582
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
