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
     * @param mix $sub_mod_key
     * @return bool
     */
    public static function deleteSubModulo($sub_mod_key, string $mod = null, string $sub_mod = null): bool
    {

        if (!isset($sub_mod_key)) $sub_mod_key = config("$mod.sisgalen.sub_modules_keys.$sub_mod");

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
     * @param int $mod_id
     * @param String $texto
     * @param int $order
     * @return bool
     */
    public static function newSubModulo(String $sub_mod_key, int $mod_id, string $texto, int $order = 1): bool
    {
        $state = DB::connection('sqlsrv_sigh')->table('ListBarItems')->insert(
            [
                'Texto'       => $texto,
                'Clave'       => $sub_mod_key,
                'IdListGrupo' => $mod_id,
                'Indice'      => $order,
                'KeyIcon'     => 'HistoriaClinica'
            ]
        );

        return $state;
    }

    /**
     * @param String $mod
     * @param int $sub_mod
     * @param String $texto
     * @param int $order
     * @return bool
     */
    public static function newSubModFroConfigKey(string $mod, string $sub_mod, string $texto, int $order = 1)
    {
        $mod_id      = config("$mod.sisgalen.id_module");
        $sub_mod_key = config("$mod.sisgalen.sub_modules_keys.$sub_mod");

        return self::newSubModulo($sub_mod_key, $mod_id, $texto, $order);
    }
}
