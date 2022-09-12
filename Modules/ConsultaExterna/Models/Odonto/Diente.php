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

    public function tratamientos()
    {
        return $this->belongsToMany(TipoTratamiento::class, 'ce_odont_dientes_tratamientos', 'diente_id', 'tratamiento_id');
    }
}
