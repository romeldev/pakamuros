<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;

class Diente extends Model
{

    protected $table = "ce_odont_dientes";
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

    public function tipoRaiz()
    {
        return $this->belongsTo(TipoRaiz::class);
    }

    public function tipoOclusal()
    {
        return $this->belongsTo(TipoOclusal::class);
    }

    public function condiciones()
    {
        return $this->belongsToMany(Condicion::class, 'ce_odont_dientes_condiciones', 'diente_id');
    }

    public function getTransformSvgAttribute()
    {
        $cuadrante = str_replace( '_infante', "",$this->cuadrante_text);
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
}
