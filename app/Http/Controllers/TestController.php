<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ReadImport;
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
<<<<<<< HEAD

        dd('test....');
=======
        dd('test...');
>>>>>>> 41b0e7569adf31469ad45b39e12aa1bbe509c90e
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


    public function leerObservacionesPaquetes()
    {
        // limite de memoria ilimitado
        ini_set('memory_limit', '-1');

        $folderObservados = "C:\\Users\\romel\\Desktop\\procesados";

        // leer todos los archivos tipo txt del folder
        $files = glob($folderObservados."/*.txt");

        $items = [];

        $fuas = [];

        // leer contenido de cada archivo
        foreach($files as $file)
        {
            $contents = file_get_contents($file);
            $lines = explode("\n", $contents);


            foreach($lines as $line) {

                if( trim($line) == '') continue;

                // buscar aparicion de la tercera barra
                $pos = $this->findThirdOccurrence($line, '|');
                if($pos==-1) continue;

                $codigoValue = trim(substr($line, 0, $pos));
                $message = trim(substr($line, $pos+1));

                $codigoParts = explode('|', $codigoValue);


                $ipress = (int) $codigoParts[0];
                $lote = (int) $codigoParts[1];
                $numero = (int) $codigoParts[2];

                $codigoParts = [
                    $ipress,
                    $lote,
                    $numero,
                ];

                $codigo = implode('-', $codigoParts);

                $fuas[$codigo]['ipress'] = $ipress;
                $fuas[$codigo]['lote'] = $lote;
                $fuas[$codigo]['numero'] = $numero;
                $fuas[$codigo]['messages'][] = $message;
            }


            $lines = collect($lines)->filter(function($line){
                return trim($line) != '';
            })->toArray();

            $items = array_merge($items, $lines);
        }

        $fuas = collect(array_values($fuas));


        $fuasReferencia = $fuas->filter(function($fua){
            $arrayMessages = $fua['messages'];
            $search = "atencion:ate_nrohojareferencia";

            // verificar si $search esta contenido dentro de algun mensaje
            $exist = collect($arrayMessages)->filter(function($message) use ($search){
                return strpos($message, $search) !== false;
            })->count()>0;

            return $exist;
        });

        $fuasContraref = $fuas->filter(function($fua){
            $arrayMessages = $fua['messages'];
            $search = "atencion:ate_numhojacontrarefiere";

            // verificar si $search esta contenido dentro de algun mensaje
            $exist = collect($arrayMessages)->filter(function($message) use ($search){
                return strpos($message, $search) !== false;
            })->count()>0;

            return $exist;
        });

        dd([
            'fuas' => $fuas->count(),
            'fuasReferencia' => $fuasReferencia->count(),
            'fuasContraRef' => $fuasContraref->count(),
            'fuasContraRefData' => $fuasContraref,
        ]);

        dd( count($items), $fuas[0]);

        dd($files);

      
    }

    function findThirdOccurrence($text, $character) {
        $count = 0;
        $position = -1;
        
        // Iterar sobre el texto
        for ($i = 0; $i < strlen($text); $i++) {
            // Si encontramos el carácter
            if ($text[$i] == $character) {
                $count++; // Incrementamos el contador
                // Si es la tercera aparición, almacenamos la posición y salimos del bucle
                if ($count == 3) {
                    $position = $i;
                    break;
                }
            }
        }
        return $position;
<<<<<<< HEAD
        $fua = Fua::where('IdAtencion', 723590)->first();
        dd($fua->getTrama('2024', '05'));
=======
>>>>>>> 41b0e7569adf31469ad45b39e12aa1bbe509c90e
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
