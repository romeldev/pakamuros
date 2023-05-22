<?php

namespace Modules\Hospitalizacion\Entities;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Hospitalizacion extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "Hospitalizaciones";
    public $timestamps = false;
    protected $primaryKey = "id";
    public $incrementing = true;
    protected $fillable = [
        "IdPaciente",
        "FechaIngreso",
        "HoraIngreso",
        "FechaEgreso",
        "HoraEgreso",
        "IdServicioIngreso",
        "IdServicioEgreso",
        "IdCamaIngreso",
        "IdCamaEgreso",
    ];

    public static function registrar($data)
    {
        try {
            DB::beginTransaction();
            $hospitalizacion = Hospitalizacion::create($data);
            Cama::find($data["IdCamaIngreso"])->update(["IdPaciente" => $data["IdPaciente"]]);
            DB::commit();
            return $hospitalizacion;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

}
