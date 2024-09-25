<?php

namespace Modules\Epidemio\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Epidemio\Models\Diabetes\ConfigTratamiento;

class DiabetesConfigTratamientosTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        ConfigTratamiento::insert($this->data());
    }

    private function data()
    {
        $metamorfina = ['04696', '04695', '04694', '21902', '18645', '34257', '34256', '03757', '03755', '03754', '03756', '38826'];
        //SULFOLINUREA
        $clorpropamida = ['02210'];
        $glibenclamida = ['03754', '03755', '03756', '03757', '03758'];
        $glimepirida = ['03774', '18375'];
        $glipizida = ['03775'];
        //INHIBIDORES DPP4
        $sitagliptina  = ['21902', '25447', '30408'];
        $linagliptina  = ['34256', '34257', '30394'];
        $vildagliptina  = ['28557'];
        //INSULINA ANALOGA
        $insu_lispro = ['34269', '04093', '04094'];
        $insu_aspartica = ['27527'];
        $insu_glargina = ['22248', '04082', '36419', '04083'];
        $insu_detemir = ['28491'];
        $insu_degludec = ['34999'];
        //GLITAZONA
        $pioglitazona = ['05440', '05441', '05442'];
        $rosiglitazona = ['18645', '05717', '05718', '05719'];
        //GLIFLOZINAS
        $dapagliflozina = ['38826', '34987'];
        //AGONISTAS
        $exenatida = ['30580', '30078'];
        $liraglutida = ['40645'];
        $liraglutida = ['40645'];
        return [
            ['Parametro' => 'Metformina', 'Codigo' => json_encode($metamorfina)],
            ['Parametro' => 'Sulfolinurea', 'Codigo' => json_encode(array_merge($clorpropamida, $glibenclamida, $glimepirida, $glipizida))],
            ['Parametro' => 'InhibidoresDPP4', 'Codigo' => json_encode(array_merge($sitagliptina, $linagliptina, $vildagliptina))],
            ['Parametro' => 'InsulinaHuman', 'Codigo' => json_encode([])],
            ['Parametro' => 'InsulinaAnalogas', 'Codigo' => json_encode(array_merge($insu_lispro, $insu_aspartica, $insu_glargina, $insu_detemir, $insu_degludec))],
            ['Parametro' => 'Glargina100', 'Codigo' => json_encode([])],
            ['Parametro' => 'Glargina300', 'Codigo' => json_encode([])],
            ['Parametro' => 'Lyspro', 'Codigo' => json_encode([])],
            ['Parametro' => 'Glusilina', 'Codigo' => json_encode([])],
            ['Parametro' => 'Aspart', 'Codigo' => json_encode([])],
            ['Parametro' => 'Deglude', 'Codigo' => json_encode([])],
            ['Parametro' => 'Glitazonas', 'Codigo' => json_encode(array_merge($pioglitazona, $rosiglitazona))],
            ['Parametro' => 'Glifozinas', 'Codigo' => json_encode($dapagliflozina)],
            ['Parametro' => 'Agonistas', 'Codigo' => json_encode(array_merge($exenatida, $liraglutida))],
        ];
    }
}
