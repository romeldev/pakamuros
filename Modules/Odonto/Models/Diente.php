<?php

namespace Modules\Odonto\Models;

use App\Models\ModelBase;

class Diente extends ModelBase
{

    protected $table = "OdontoDientes";
    public $timestamps = false;

    protected $fillable = [
        "odontograma_id",
        "cuadrante_text",
        "cuadrante",
        "posicion",
        "tipo_raiz_id",
        "tipo_oclusal_id",
    ];

    protected $casts = [
        "odontograma_id" => "integer",
        "tipo_raiz_id" => "integer",
        "tipo_oclusal_id" => "integer",
    ];

    public function odontograma()
    {
        return $this->belongsTo(Odontograma::class);
    }

    public function raiz()
    {
        return $this->belongsTo(Raiz::class, 'tipo_raiz_id');
    }

    public function oclusal()
    {
        return $this->belongsTo(Oclusal::class, 'tipo_oclusal_id');
    }

    // public function condiciones()
    // {
    //     return $this->belongsToMany(Condicion::class, 'ce_odont_dientes_condiciones', 'diente_id');
    // }

    public function getTransformSvgAttribute()
    {
        $cuadrante = str_replace('_infante', "", $this->cuadrante_text);
        switch ($cuadrante) {
            case "sup_izq":
                return "scale(-1,1)";
            case "inf_der":
                return "scale(1,-1)";
            case "inf_izq":
                return "scale(-1,-1)";
            default:
                return "";
        }
    }

    public function getComponentNameAttribute()
    {
        $cuadrante = str_replace('_infante', "", $this->cuadrante_text);
        switch ($cuadrante) {
            case "sup_izq":
                return "DienteSupIzq";
            case "sup_der":
                return "DienteSupDer";
            case "inf_der":
                return "DienteInfDer";
            case "inf_izq":
                return "DienteInfIzq";
            default:
                return "";
        }
    }

    public function getNameAttribute(){
        return $this->cuadrante . $this->posicion;
    }

    /**
     * Transform the resource into an array.
     *
     * @param  \Modules\ConsultaExterna\Http\Resources\Odonto\DienteCondResource
     * @return String
     */
    public function getCondText($condiciones)
    {
        $text = [];
        foreach ($condiciones as $condicion) {
            array_push($text, $condicion['texto']);
        }
        //REMOVE DUPLICATES
        $text = array_unique($text);
        return implode(', ', $text);
    }

    /**
     * Transform the resource into an array.
     *
     * @param  \Modules\ConsultaExterna\Http\Resources\Odonto\DienteCondResource
     * @return String
     */
    public function getClassText($condiciones)
    {
        $text = "";
        foreach ($condiciones as $condicion) {
            if ($condicion['getTextClass']) {
                $text = $condicion['getTextClass'];
            }
        }
        return $text;
    }
}
