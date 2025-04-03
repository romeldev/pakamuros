<?php
namespace App\Http\Controllers;

use App\Core\DBase;
use App\Core\JPKTool;
use App\Models\TipoServicio;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\EstanciaActual;
use App\SIGH\Models\Common\EstanciaActual2;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\RecetaFarm;
use App\SIGH\Models\Maestra\EstadoAtencion;
use App\SIGH\Models\Maestra\OrigenAtencion;
use App\SIGH\Models\Maestra\TipoServicio as MaestraTipoServicio;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Common\Models\AuditoriaReniec;
use Modules\Emergencia\Models\EvolucionActual;
use Modules\Emergencia\Models\Triaje;
use Modules\Enfermeria\Models\BalanceHidricoParametro;
use Modules\Enfermeria\Models\Egreso24;
use Modules\Enfermeria\Models\Egreso24Detalle;
use Modules\Enfermeria\Models\SignoVital;
use Modules\Enfermeria\Models\Turno;
use Modules\OpenClinic\Models\SisTrama;
use Modules\Pkcenter\Http\Services\TokenHandler;
use Modules\Pkcenter\Http\Services\TramaAtencionCentral;
use Modules\Pkcenter\Jobs\AtencionCreated;
use Modules\Refcon\Models\Estab;
use Modules\SISPRO\Models\Fua;
use Modules\SISPRO\Models\Paquete;
use Faker\Factory as Faker;
use Modules\Common\Models\Empleado;
use Modules\Firma\Models\Firma;
use Modules\Firma\Services\FirmaPeruService;
use Modules\Log\Events\NewExternalRequestApi;
use Modules\Reporte\Models\ReporteRecetaFarmacia;

use Modules\Refcon\Models\Maestro\CalificacionReferencia;
use Modules\Refcon\Models\Maestro\CatalogoDiagnostico;
use Modules\Refcon\Models\Maestro\CatalogoMedicamento;
use Modules\Refcon\Models\Maestro\CatalogoServicio;
use Modules\Refcon\Models\Maestro\Colegio;
use Modules\Refcon\Models\Maestro\CondicionPaciente;
use Modules\Refcon\Models\Maestro\Especialidad;
use Modules\Refcon\Models\Maestro\EstadoSolicitud;
use Modules\Refcon\Models\Maestro\Financiador;
use Modules\Refcon\Models\Maestro\MotivoReferencia;
use Modules\Refcon\Models\Maestro\Profesion;
use Modules\Refcon\Models\Maestro\TipoAtencion;
use Modules\Refcon\Models\Maestro\TipoDocumento;
use Modules\Refcon\Models\Maestro\TipoDx;
use Modules\Refcon\Models\Maestro\TipoEnvio;
use Modules\Refcon\Models\Maestro\TipoRegistro;
use Modules\Refcon\Models\Maestro\TipoSeguro;
use Modules\Refcon\Models\Maestro\TipoSexo;
use Modules\Refcon\Models\Maestro\TipoTransporte;
use Modules\Refcon\Models\Maestro\UnidadTiempo;
use Modules\SIS\Services\AtencionBuilder;
use Modules\SIS\Services\AtencionFrameBuilder;
use Modules\SIS\Services\DiagnosticoFrameBuilder;
use Modules\SIS\Services\MedicamentoFrameBuilder;
use Modules\SIS\Services\InsumoFrameBuilder;
use Modules\SIS\Services\PackageService;
use Modules\SIS\Services\ProcedimientoFrameBuilder;
use Modules\SIS\Services\ServicioAdicionalFrameBuilder;
use Modules\SIS\Services\SmiFrameBuilder;

class TestController extends Controller
{
    public function index(Request $request, PackageService $service)
    {
        // Consultar una fua con medicamentos y procedimientos
        $fua = Fua::query()
            ->whereHas('FuaDiagnosticos')
            ->whereHas('FuaMedicamentos')
            ->whereHas('FuaInsumos')
            ->whereHas('FuaProcedimientos')
            ->whereHas('FuaSmis')
            ->whereHas('FuaServiciosAdicionales')
            // ->whereNotNull('VincUdrAuto')
            // ->whereNotNull('VincNroFua')
            // ->whereNotNull('AfiliacionGrupoPob')
            ->orderBy('FechaAtencion', 'desc')
            ->first();

        // dd($fua); //219803

        // dd($fua->toArray());


        $tramaAtencion = (new AtencionFrameBuilder())->build($fua, true, Empleado::find(auth()->id()));
        dd($tramaAtencion);

        // $frameDiagnosticos = DiagnosticoFrameBuilder::collection($fua->FuaDiagnosticos);
        // dd($frameDiagnosticos);

        // $frameMedicamentos = MedicamentoFrameBuilder::collection($fua->FuaMedicamentos);
        // dd($frameMedicamentos);

        // $frameInsumos = InsumoFrameBuilder::collection($fua->FuaInsumos);
        // dd($frameInsumos);

        // $frameProcedimientos = ProcedimientoFrameBuilder::collection($fua->FuaProcedimientos);
        // dd($frameProcedimientos);

        // $frameSmis = SmiFrameBuilder::collection($fua->FuaSmis);
        // dd($frameSmis);

        // $frameServiciosAdicionales = ServicioAdicionalFrameBuilder::collection($fua->FuaServiciosAdicionales);
        // dd($frameServiciosAdicionales);




        $passwordDev = "PilotoFUAE123";

        // eviar un paquete
        // $path = "C:\\Users\\romel\\Documentos\SETISIS\\0000460720250490001.zip";
        // $path = "C:\\Users\\romel\\Documentos\\SETISIS\\examples\dev\\0000421020250300073.zip";
        $path = "C:\\Users\\romel\\Documentos\\SETISIS\\examples\dev\\0000421020250400002\\0000421020250400002.zip";
        $result = $service->send($path);
        dd($result);

        // consultar paquete
        // $packageId = '0000460720250490001';
        // $result = $service->check($packageId);
        // dd($result);
    }


    public function atencionesParaContrareferencias()
    {
        $atenciones = Atencion::query()
            ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->where('IdTipoServicio', MaestraTipoServicio::CONSULTA_EXTERNA)
            ->whereHas('OrigenAtencion', function($q) {
                $q->where('Codigo', 'R');
            })
            // ->whereHas('DestinoAtencion', function($q) {
            //     $q->where('Codigo', 'C');
            // })
            ->whereNotNull('FechaEgreso')
            ->whereYear('FechaIngreso', 2024)


            // ->where('IdServicioIngreso', 160)
            // ->where('IdMedicoEgreso', 140) // ID medico oliva
            // ->get();
            ->count();
        ;

        dd($atenciones);


        dd($atenciones->pluck('IdAtencion')->toArray());
    }

    public function devAtencionCeFull()
    {
        $solLab = [2, 3];
        $solImg = [4, 20, 21, 22, 23];
        $solOtros = [2, 3, 4, 20, 21, 22, 23];


        $data = Atencion::query()
            ->has('AtencionDiagnosticos')
            // ->has('SolicitudesEspecialidades')
            // ->has('SolicitudesProcedimientos', '>', 2)
            // ->whereHas('RecetasServ', function($query)  use ($solLab) {
            //     $query->whereNotIn('IdPuntoCarga', [2, 3, 4, 20, 21, 22, 23]);
            // })

            ->has('RecetasFarm')
            // ->whereHas('RecetasServ', function($query)  use ($solLab) {
            //     $query->whereIn('IdPuntoCarga', $solLab);
            // })
            // ->whereHas('RecetasServ', function($query)  use ($solImg) {
            //     $query->whereIn('IdPuntoCarga', $solImg);
            // })
            // ->whereHas('RecetasServ', function($query)  use ($solOtros) {
            //     $query->whereIn('IdPuntoCarga', $solOtros);
            // })
            ->limit(5);

        dd($data->pluck('IdAtencion')->toArray());
    }

    public function recetaUnicaMedicamentos()
    {
        $data = RecetaFarm::whereHas('Atencion', function($query) {
            $query->where('IdTipoServicio', 1)
                ->has('AtencionDiagnosticos', '>', 2);
        })
        ->has('Detalles', '>', 20)
        ->orderBy('IdReceta', 'desc')
        ->limit(5)
        ->get();


        dd($data->toArray());
    }


    public function generateFakePatients($count = 10)
    {
        $faker = Faker::create();
        $patients = [];
        $uniqueDocuments = [];

        for ($i = 0; $i < $count; $i++) {
            // Generar un número de documento único

            $doc_type = ['DNI', 'CE', 'DNI'][rand(0, 2)];
            $digits = $doc_type == 'DNI' ? '########' : '##########';


            do {
                $document = $faker->unique()->numerify($digits); // Genera 10 dígitos únicos
            } while (in_array($document, $uniqueDocuments));

            $uniqueDocuments[] = $document;

            $gender = ['M', 'F'][rand(0, 1)];

            if($gender === 'M') {
                $given1 = $faker->firstNameMale;

                if(rand(0, 1) === 1) {
                    $given2 = $faker->firstNameMale;
                }else {
                    $given2 = '';
                }
            }else {
                $given1 = $faker->firstNameFemale;

                if(rand(0, 1) === 1) {
                    $given2 = $faker->firstNameFemale;
                }else {
                    $given2 = '';
                }
            }

            // generar fechas de nacimientos entre 1 y 99 años
            $birthdate = Carbon::now()->subYears(rand(1, 80))->subMonths(rand(0, 11))->subDays(rand(0, 30))->format('Y-m-d');

            $patients[] = [
                'doc_type' => $doc_type,
                'doc_number' => $document,
                'gender' => $gender,
                'given1' => strtoupper($given1),
                'given2' => strtoupper($given2),
                'family1' => strtoupper($faker->lastName),
                'family2' => strtoupper($faker->lastName),
                'birthdate' => $birthdate,
                'address' => $faker->address,
            ];
        }

        return response()->json($patients);
    }

    public function testSem()
    {
        $path = "C:\\sem_vfp\\romel\\emergencias.DBF";

        $dbase = new DBase($path);
        $dbase->open();
        $headers = $dbase->getHeaders('');
        $dbase->close();
        dd($headers);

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
