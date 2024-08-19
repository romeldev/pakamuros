<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use Illuminate\Support\Facades\DB;

class TipoDocumento extends ModelSIGH
{
    protected $table        = "farmTipoDocumentos";
    protected $primaryKey   = "idTipoDocumento";

    protected $fillable     = [
        "CodigoMINSA",
        "Nombre",
        "Abreviatura",
        "Correlativo",
        "UniqueInYear"
    ];

    protected $casts = [
        "Correlativo" => "integer",
        "UniqueInYear" => "boolean",
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('Nombre', 'ASC')->get()->transform(function ($row) {
            return [
                'value' => $row->idTipoDocumento,
                'text' => $row->Nombre,
                'CodigoMINSA' => $row->CodigoMINSA,
                'Abreviatura' => $row->Abreviatura,
                'Correlativo' => $row->Correlativo,
            ];
        });
    }

    public static function devuelveYActualizaCorrelativo($id)
    {
        $tipoDocumento = TipoDocumento::lockForUpdate()->find($id);
        $tipoDocumento->Correlativo++;
        $tipoDocumento->save();
        $correlativo = $tipoDocumento->Correlativo;
        if ($id == 1 || $id == 2) {
            $year = date('Y');
            $year = substr($year, -2);
            return $year . str_pad($correlativo, 7, "0", STR_PAD_LEFT);
        }
        return $tipoDocumento->Correlativo;
    }
}
