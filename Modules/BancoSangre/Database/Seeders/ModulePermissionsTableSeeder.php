<?php

namespace Modules\BancoSangre\Database\Seeders;

use App\Models\Authorization\ListGrupo;
use App\Models\Authorization\ListItem;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class ModulePermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = $this->data();
        $group = ListGrupo::where('Clave', $data['Clave'])->first();
        if (!$group) {
            $group = new ListGrupo();
            $group->IdListGrupo = ((int)ListGrupo::max('IdListGrupo')) + 1;
            $group->Indice = $data['Indice'] ?? ListGrupo::max('Indice');
        }
        $group->Texto = $data['Texto'];
        $group->Clave = $data['Clave'];
        $group->save();
        foreach ($data['items'] as $item) {
            //dd($ListItem);
            $clave = $data['Clave'];
            $clave .= "." . $item['Clave'];
            $ListItem = ListItem::where('Clave', $clave)->first();
            if (!$ListItem) {
                $ListItem = new ListItem();
                $ListItem->IdListGrupo = $group->IdListGrupo;
                $ListItem->Indice = ListItem::max('Indice');
            }
            $ListItem->Texto = $item['Texto'];
            $ListItem->Clave = $clave;
            $ListItem->KeyIcon = $item['KeyIcon'];
            $ListItem->save();
        }
    }
    private function    data()
    {
        return [
            'IdListGrupo' =>  null,
            'Texto'       => 'Banco Sangre',
            'Clave'       => 'bs',
            'Indice'      => null,
            'items'       =>
            [
                [
                    'IdListItem' => null,
                    'Texto' => 'Selección',
                    'Clave' => 'seleccion',
                    'Indice' => null,
                    'KeyIcon' => 'HistoriaClinica',
                ]
            ]

        ];
    }
}
