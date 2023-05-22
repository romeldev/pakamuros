<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;

class TipoDocumento extends ModelSIGH
{
    protected $table        = "farmTipoDocumentos";
    protected $primaryKey   = "idTipoDocumento";

    protected $fillable     = [
        "CodigoMINSA",
        "Nombre",
        "Abreviatura",
        "Correlativo",
    ];

    protected $casts = [
        "Correlativo" => "integer",
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('Nombre', 'ASC')->get()->transform(function ($row) {
            return [
                'value' => $row->idTipoDocumento,
                'text' => $row->Nombre
            ];
        });
    }

    public static function devuelveYActualizaCorrelativo($idTipoDocumento)
    {
        $tipoDocumento = TipoDocumento::find($idTipoDocumento);
        $tipoDocumento->Correlativo++;
        $tipoDocumento->save();
        $correlativo = $tipoDocumento->Correlativo;
        if ($idTipoDocumento == 1 || $idTipoDocumento == 2) {
            $year = date('Y');
            $year = substr($year, -2);
            return $year . str_pad($correlativo, 7, "0", STR_PAD_LEFT);
        }
        return $tipoDocumento->Correlativo;
    }
}
