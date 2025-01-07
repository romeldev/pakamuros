<?php

namespace Modules\SISPRO\Console;

use App\Services\CatalogoSis;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Modules\SISPRO\Models\Maestra\Insumo;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class UpdateInsumos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sis:update-insumos';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description.';


    protected $catalogoSis = null;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
        
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        ini_set('memory_limit', '-1');
        
        $this->catalogoSis = new CatalogoSis();

        $insumos = Insumo::orderBy('IdInsumo')->whereNull('FechaActualiza')->get();

        foreach($insumos as $insumo)
        {
            $res = $this->catalogoSis->fetch("insumo/{$insumo->Codigo}");

            if($res['success']){
                $data = $res['data'];
                // dd($data);
                $insumo->Nombre = $data['nombre']?? null;
                $insumo->Presentacion = $data['presentacion']?? null;
                $insumo->Concentracion = $data['concentracion']?? null;
                $insumo->FormaFarmaceutica = $data['forma']?? null;
                $insumo->Activo = $data['estado']?? null;
                $insumo->FechaBaja = $data['fechaBaja']? Carbon::createFromFormat('d/m/Y', $data['fechaBaja']): null;
                $insumo->Actualizado = true;
                $insumo->FechaActualiza = now();
                $insumo->save();

                $this->info("{$insumo->IdInsumo}: Insumo: {$insumo->Codigo} success!");
            }else {
                $insumo->Actualizado = false;
                $insumo->FechaActualiza = now();
                $insumo->save();

                $this->error("{$insumo->IdInsumo}: Insumo: {$insumo->Codigo} fail!");
            }
        }

        $this->info("INSUMOS ACTUALIZADOS!");
    }

    /**
     * Get the console command arguments.
     *
     * @return array
     */
    protected function getArguments()
    {
        return [
            ['example', InputArgument::REQUIRED, 'An example argument.'],
        ];
    }

    /**
     * Get the console command options.
     *
     * @return array
     */
    protected function getOptions()
    {
        return [
            ['example', null, InputOption::VALUE_OPTIONAL, 'An example option.', null],
        ];
    }
}
