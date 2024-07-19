<?php

namespace Modules\Epidemio\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Epidemio\Models\Diabetes\ConfigComplicacion;

class DiabetesConfigComplicacionesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        ConfigComplicacion::insert($this->data());
    }

    private function data()
    {
        return [
            ['Parametro' => 'Neuropatia', 'Codigo' => json_encode([])],
            ['Parametro' => 'NoProliferativa', 'Codigo' => json_encode([])],
            ['Parametro' => 'Proliferativa', 'Codigo' => json_encode([])],
            ['Parametro' => 'SinAmputacion', 'Codigo' => json_encode([])],
            ['Parametro' => 'ConAmputacion', 'Codigo' => json_encode([])],
            ['Parametro' => 'Hipoglicemia', 'Codigo' => json_encode([])],
            ['Parametro' => 'Nefropatia', 'Codigo' => json_encode(['N070', 'N071', 'N072', 'N073', 'N074', 'N075', 'N076', 'N078', 'N079', 'N07X', 'N140', 'N141', 'N142', 'N143', 'N144', 'N150'])],
            ['Parametro' => 'EnfIsquemica', 'Codigo' => json_encode(['G458', 'G459', 'I248', 'I249', 'I255', 'I256', 'I258', 'I259', 'I64X', 'M622', 'N280', 'P294', 'P910', 'T796', 'Z824'])],
            ['Parametro' => 'EnfCerebroVascular', 'Codigo' => json_encode([])],
            ['Parametro' => 'EnfArterial', 'Codigo' => json_encode([])],
            ['Parametro' => 'Polineuropatia', 'Codigo' => json_encode(['G130', 'G580', 'G600', 'G602', 'G603', 'G608', 'G609', 'G611', 'G618', 'G619', 'G620', 'G621', 'G622', 'G628', 'G629', 'G630', 'G631', 'G632', 'G633', 'G634', 'G635', 'G636', 'G638', 'G900', 'G990'])],
        ];
    }
}
