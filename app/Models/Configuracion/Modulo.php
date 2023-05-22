<?php

namespace App\Models\Configuracion;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Modulo extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "ListBarGrupos";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "IdListGrupo";

    /**
     * @param Int $mod_id
     * @return bool
     */
    public static function deleteModulo(Int $mod_id): bool
    {
        DB::connection('sqlsrv_sigh')->table('ListBarGrupos')
            ->where('IdListGrupo', '=', $mod_id)->delete();
        return true;
    }
}
