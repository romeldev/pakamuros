<?php

namespace Modules\Epidemio\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Epidemio\Models\Diabetes\ConfigLab;

class DiabetesConfigLabTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        ConfigLab::insert($this->data());
    }

    private function data()
    {
        return [
            ['Parametro' => 'Glicemia', 'Codigo' => '82947'],
            ['Parametro' => 'GlicemiaPostPrandial', 'Codigo' => ''],
            ['Parametro' => 'TTG', 'Codigo' => ''],
            ['Parametro' => 'HemoGlicolisada', 'Codigo' => '83036'],
            ['Parametro' => 'Microalbuminuria', 'Codigo' => '82043'],
            ['Parametro' => 'Proteinuria', 'Codigo' => '84180'],
            ['Parametro' => 'ColesterolLDL', 'Codigo' => '83721'],
            ['Parametro' => 'ColesterolHDL', 'Codigo' => '83718'],
            ['Parametro' => 'ColesterolTotal', 'Codigo' => '82465'],
            ['Parametro' => 'Trigliceridos', 'Codigo' => '84478'],
            ['Parametro' => 'CreatininaSerica', 'Codigo' => '82565'],
        ];
    }
}
