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
            ['Parametro' => 'HipertensionArt', 'Codigo' => json_encode(['I10.X', 'I15.1', 'I15.2', 'I15.9', 'O10.0', 'O10.4', 'O13.X', 'O16.X'])],
            ['Parametro' => 'Obesidad', 'Codigo' => json_encode(['E66.0', 'E66.1', 'E66.2', 'E66.8', 'E66.9', 'E66.91', 'E66.92', 'E66.93'])],
            ['Parametro' => 'Dislipidemia', 'Codigo' => json_encode(['E782', 'E784', 'E785'])],
            ['Parametro' => 'Anemia', 'Codigo' => json_encode(['E782', 'E784', 'E785', 'D460', 'D461', 'D462', 'D463', 'D464', 'D500', 'D508', 'D509', 'D510', 'D511', 'D513', 'D518', 'D519', 'D520', 'D521', 'D528', 'D529', 'D530', 'D531', 'D532', 'D538', 'D539', 'D550', 'D551', 'D552', 'D553', 'D558', 'D559', 'D570', 'D571', 'D588', 'D589', 'D590', 'D591', 'D592', 'D594', 'D598', 'D599', 'D610', 'D611', 'D612', 'D613', 'D618', 'D619', 'D62X', 'D630', 'D638', 'D640', 'D641', 'D642', 'D643', 'D644', 'D648', 'D649', 'O990', 'P612', 'P613', 'P614', 'Y440', 'Y441'])],
            ['Parametro' => 'HigadoGraso', 'Codigo' => json_encode([])],
            ['Parametro' => 'EnfTiroidea', 'Codigo' => json_encode([])],
            ['Parametro' => 'Tuberculosis', 'Codigo' => json_encode(['A150', 'A151', 'A152', 'A153', 'A154', 'A155', 'A157', 'A158', 'A159', 'A160', 'A161', 'A162', 'A163', 'A164', 'A167', 'A168', 'A169', 'A178', 'A179', 'A180', 'A181', 'A183', 'A184', 'A185', 'A186', 'A187', 'A188', 'A190', 'A191', 'A192', 'A198', 'A199', 'B900', 'B901', 'B902', 'B908', 'B909', 'J65X', 'M490', 'M900', 'N741', 'O980', 'P370', 'U202', 'U203', 'U204', 'Z030', 'Z111', 'Z201'])],
            ['Parametro' => 'Tabaquismo', 'Codigo' => json_encode([])],
            ['Parametro' => 'Cancer', 'Codigo' => json_encode([])],
        ];
    }
}
