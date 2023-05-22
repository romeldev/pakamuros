<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;

class PlantillaIndHigOralSimp extends Model
{

    protected $table = "ce_odont_plantilla_indice_higiene_oral_simpl";
    public $timestamps = false;

    protected $fillable = [
        "plantilla_nro",
        "pieza",
        "tipo_pieza"
    ];

    public function scopeDisplay($scope){
        return $scope->get()->transform(function($item){
            return [
                'id' => null,
                'plantilla_id' => $item->id,
                'plantilla_nro' => $item->plantilla_nro,
                'pieza' => $item->pieza,
                'tipo_pieza' => $item->tipo_pieza,
                'resultado' => null
            ];
        });
    }
}
