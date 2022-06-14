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
        $idListGroup = ((int)ListGrupo::max('IdListGrupo')) + 1;
        if (!$group) {
            $group = new ListGrupo();
            $group->IdListGrupo = $idListGroup;
        }
        $group->Texto = $data['Texto'];
        $group->Clave = $data['Clave'];
        $group->Indice = $data['Indice'] ?? ListGrupo::max('Indice');
        $group->save();
        foreach ($data['items'] as $item) {
            //dd($ListItem);
            $clave = $data['Clave'];
            $clave .= "." . $item['Clave'];
            $ListItem = ListItem::where('Clave', $clave)->first();
            if (!$ListItem) {
                $ListItem = new ListItem();
                $ListItem->IdListGrupo = $idListGroup;
            }
            $ListItem->Texto = $item['Texto'];
            $ListItem->Clave = $clave;
            $ListItem->Indice = ListItem::max('Indice');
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
                    'Texto' => 'Donación',
                    'Clave' => 'donacion',
                    'Indice' => null,
                    'KeyIcon' => 'HistoriaClinica',
                ]
            ]

        ];
    }
}
