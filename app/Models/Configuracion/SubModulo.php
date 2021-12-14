<?php

namespace App\Models\Configuracion;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SubModulo extends Model
{
    protected $connection    = "sqlsrv_sigh";
    protected $table         = "ListBarItems";
    public    $incrementing  = false;
    public    $timestamps    = false;
    protected $primaryKey    = "IdListGroup";

    /**
     * @param String $sub_mod_key
     * @return bool
     */
    public static function deleteSubModulo(String $sub_mod_key): bool
    {
        $item = DB::connection('sqlsrv_sigh')->table('ListBarItems')
            ->where('Clave', '=', $sub_mod_key)->first();

        if ($item != null) {
            DB::connection('sqlsrv_sigh')->table('RolesItems')
                ->where('IdListItem', '=', $item->IdListItem)->delete();
            DB::connection('sqlsrv_sigh')->table('ListBarItems')
                ->where('Clave', '=', $sub_mod_key)->delete();
        }

        return true;
    }
    /**
     * @param String $sub_mod_key
     * @return bool
     */
    public static function newSubModulo(String $sub_mod_key, int $mod_id, int $order = 1): bool
    {
        $state = DB::connection('sqlsrv_sigh')->table('ListBarItems')->insert(
            [
                'Texto'       => 'Corregir SIS',
                'Clave'       => $sub_mod_key,
                'IdListGrupo' => $mod_id,
                'Indice'      => $order,
                'KeyIcon'     => 'HistoriaClinica'
            ]
        );

        return $state;
    }
}
