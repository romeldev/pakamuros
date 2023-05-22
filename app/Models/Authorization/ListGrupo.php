<?php

namespace App\Models\Authorization;

use Illuminate\Database\Eloquent\Model;

class ListGrupo extends Model
{
     /**
     * Indica si el modelo tiene marcas de tiempo.
     *
     * @var bool
     */

    public $timestamps = false;

    /**
     * Tabla asociada con el modelo.
     *
     * @var string
     */

    protected $table = 'ListBarGrupos';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'IdListGrupo';

    /**
     * Nombre de conexion del modelo.
     *
     * @var string
     */
    protected $connection = 'sqlsrv_sigh';

    public static function createModulePermissionsTableSeeder(array $data)
    {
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
}
