<?php

namespace Modules\Hospitalizacion\Database\Seeders;

use App\Models\Authorization\ListGrupo;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class ModulePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ListGrupo::createModulePermissionsTableSeeder($this->data());
    }

    private function data(): array
    {
        return [
            'IdListGrupo' =>  null,
            'Texto'       => 'Hospitalización',
            'Clave'       => 'KH',
            'Indice'      => null,
            'items'       =>
            [
                [
                    'IdListItem' => null,
                    'Texto' => 'Ordenes de hospitalización',
                    'Clave' => 'OH',
                    'Indice' => null,
                    'KeyIcon' => 'FuentesFinanciamiento',
                ]
            ]

        ];
    }
}
