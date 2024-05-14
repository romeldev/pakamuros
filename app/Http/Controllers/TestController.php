<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ReadImport;
use Illuminate\Support\Facades\DB;
use Modules\Common\Models\Establecimiento;
use Modules\OpenClinic\Models\SisTrama;
use Modules\Refcon\Models\Estab;
use Modules\SISPRO\Models\Fua;
use Modules\SISPRO\Models\Paquete;

class TestController extends Controller
{
    public function index(Request $request)
    {
        $fua = Fua::where('IdAtencion', 723590)->first();
        dd($fua->getTrama('2024', '05'));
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
