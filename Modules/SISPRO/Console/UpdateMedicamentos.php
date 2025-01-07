<?php

namespace Modules\SISPRO\Console;

use App\Services\CatalogoSis;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Modules\SISPRO\Models\Maestra\Medicamento;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class UpdateMedicamentos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sis:update-medicamentos';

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
        
        $medicamentos = Medicamento::orderBy('IdMedicamento')->whereNull('FechaActualiza')->get();

        foreach ($medicamentos as $medicamento) {
            $res = $this->catalogoSis->fetch("medicamento/{$medicamento->Codigo}");

            if($res['success']){
                $data = $res['data'];
                // dd($data);
                $medicamento->Nombre = $data['nombre']?? null;
                $medicamento->Presentacion = $data['presentacion']?? null;
                $medicamento->Concentracion = $data['concentracion']?? null;
                $medicamento->FormaFarmaceutica = $data['forma']?? null;
                $medicamento->Activo = $data['estado']?? null;
                $medicamento->Petitorio = $data['petitorio']?? null;
                $medicamento->Unidad = $data['unidad']?? null;
                $medicamento->FechaBaja = $data['fechaBaja']? Carbon::createFromFormat('d/m/Y', $data['fechaBaja']): null;
                $medicamento->Actualizado = true;
                $medicamento->FechaActualiza = now();
                $medicamento->save();

                $this->info("{$medicamento->IdMedicamento}: Medicamento: {$medicamento->Codigo} success!");
            }else {
                $medicamento->Actualizado = false;
                $medicamento->FechaActualiza = now();
                $medicamento->save();

                $this->error("{$medicamento->IdMedicamento}: Medicamento: {$medicamento->Codigo} fail!");
            }
        }

        $this->info("MEDICAMENTOS ACTUALIZADOS!");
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
