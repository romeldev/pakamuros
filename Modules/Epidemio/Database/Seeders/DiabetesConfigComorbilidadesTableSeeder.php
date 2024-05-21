<?php

namespace Modules\Epidemio\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Epidemio\Models\Diabetes\ConfigComorbilidad;

class DiabetesConfigComorbilidadesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        ConfigComorbilidad::insert($this->data());
    }

    private function data()
    {
        return [
            ['Parametro' => 'HipertensionArt', 'Codigo' => "['I10.X', 'I15.1', 'I15.2', 'I15.9', 'O10.0', 'O10.4', 'O13.X', 'O16.X']"],
            ['Parametro' => 'Obesidad', 'Codigo' => "['E66.0', 'E66.1', 'E66.2', 'E66.8', 'E66.9', 'E66.91', 'E66.92', 'E66.93']"],
            ['Parametro' => 'Dislipidemia', 'Codigo' => "['E782', 'E784', 'E785']"],
            // ['Parametro' => 'Anemia', 'Codigo' => "['E782', 'E784', 'E785']"],
        ];
    }
}
