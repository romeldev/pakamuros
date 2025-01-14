<?php

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

use Illuminate\Support\Facades\DB;
use Modules\Common\Models\Establecimiento;
use Modules\Refcon\Models\Estab;

use Symfony\Component\Console\Output\ConsoleOutput;


class UpdateEstablecimientosWithRefEstabsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // $this->seed();

        // Schema::connection('sigh')->table('Establecimientos', function (Blueprint $table) {
        //     if( !Schema::connection('sigh')->hasColumn('Establecimientos', 'CreatedAt') ){
        //         $table->datetime('CreatedAt')->nullable();
        //     }
        //     if( !Schema::connection('sigh')->hasColumn('Establecimientos', 'UpdatedAt') ){
        //         $table->datetime('UpdatedAt')->nullable();
        //     }
        //     if( !Schema::connection('sigh')->hasColumn('Establecimientos', 'DeletedAt') ){
        //         $table->datetime('DeletedAt')->nullable();
        //     }
        // });
        // $this->seed();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::connection('sigh')->table('Establecimientos', function (Blueprint $table) {
        //     if(Schema::connection('sigh')->hasColumn('Establecimientos', 'CreatedAt') ){
        //         $table->dropColumn('CreatedAt');
        //     }
        //     if(Schema::connection('sigh')->hasColumn('Establecimientos', 'UpdatedAt') ){
        //         $table->dropColumn('UpdatedAt');
        //     }
        //     if(Schema::connection('sigh')->hasColumn('Establecimientos', 'DeletedAt') ){
        //         $table->dropColumn('DeletedAt');
        //     }
        // });
    }


    public function seed()
    {
        $output = new ConsoleOutput();
        ini_set('memory_limit', '-1');

        // Homologar tamaño del codigo de establecimiento
        DB::connection('sigh')->update("update Establecimientos set Codigo = RIGHT(Codigo, 5) where len(Codigo)>5");
        $this->homologarEstabMinsa();
        $this->homologarEstabOtros();
    }

    public function homologarEstabMinsa()
    {
        $output = new ConsoleOutput();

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
                    $estab->Tipo = 'MINSA';
                    $estab->DeletedAt = now()->format('d-m-Y H:i');
                    $estab->save();
                    $deletes++;
                }
            }

            
            $output->writeln('<info>MINSA deletes: '.$deletes.'</info>');

            // UPDATE
            $updates = 0;
            foreach($codigosToUpdate as $codigo)
            {
                $estabNow = Estab::where('CodigoUnico', $codigo)->first();
                $estabOld = Establecimiento::where('Codigo', $codigo)->first();

                if($estabOld && $estabNow){
                    $estabOld->Tipo = 'MINSA';
                    $estabOld->Nombre = $estabNow->NombreEstablecimiento;
                    $estabOld->UpdatedAt = now()->format('d-m-Y H:i');
                    $estabOld->save();
                    $updates++;
                }
            }

            $output->writeln('<info>MINSA updates: '.$updates.'</info>');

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

            $output->writeln('<info>MINSA creates: '.$creates.'</info>');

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
            $output->writeln('<comment>MINSA Success!</comment>');
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            $output->writeln('<error>'.$e->getMessage().'</error>');
        }
    }

    public function homologarEstabOtros()
    {
        $output = new ConsoleOutput();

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
                    $estab->Tipo = 'OTROS';
                    $estab->DeletedAt = now()->format('d-m-Y H:i');
                    $estab->save();
                    $deletes++;
                }
            }

            $output->writeln('<info>OTROS deletes: '.$deletes.'</info>');

            // UPDATE
            $updates = 0;
            foreach($codigosToUpdate as $codigo)
            {
                $estabNow = Estab::where('CodigoUnico', $codigo)->first();
                $estabOld = Establecimiento::where('Codigo', $codigo)->first();

                if($estabOld && $estabNow){
                    $estabOld->Tipo = 'OTROS';
                    $estabOld->Nombre = $estabNow->NombreEstablecimiento;
                    $estabOld->UpdatedAt = now()->format('d-m-Y H:i');
                    $estabOld->save();
                    $updates++;
                }
            }

            $output->writeln('<info>OTROS updates: '.$updates.'</info>');

            // CREATE
            $creates = 0;
            foreach($codigosToCreate as $codigo)
            {
                $estabNow = Estab::where('CodigoUnico', $codigo)->first();
                if($estabNow){
                    $estab = new Establecimiento();
                    $estab->IdEstablecimiento = Establecimiento::max('IdEstablecimiento') + 1;
                    $estab->Tipo = 'OTROS';
                    $estab->Codigo = $estabNow->CodigoUnico;
                    $estab->Nombre = $estabNow->NombreEstablecimiento;
                    $estab->CreatedAt = now()->format('d-m-Y H:i');
                    $estab->save();
                    $creates++;
                }
            }

            $output->writeln('<info>OTROS creates: '.$creates.'</info>');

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

            // $output->writeln('<comment>OTROS Success!</comment>');
            DB::connection('sigh')->commit();
            $output->writeln('<comment>OTROS Success!</comment>');
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            $output->writeln('<error>'.$e->getMessage().'</error>');
        }
    }
}
