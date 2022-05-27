<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Preguntavf extends Model
{

    protected $table = "bs_preguntas_vf";
    protected $dateFormat = "d-m-Y H:i:s";
    protected $appends = ['updated'];

    protected $fillable = [
        "orden_pregunta",
        "title",
        "type",
        "pregunta",
        "tiene_repregunta",
        "n_campos_res_repregunta",
        "repregunta",
        "catalogo_id",
        "tipo_sexo_id",
    ];

    protected $casts = [
        'tiene_repregunta' => 'boolean',
        'tipo_sexo_id' => 'integer',
        'catalogo_id' => 'integer'
    ];

    public function getUpdatedAttribute()
    {
        return false;
    }

    public function getRespuestaAttribute()
    {
        return null;
    }
    public function getRespuestasRePreguntaAttribute()
    {
        return [];
    }

    public function catalogo()
    {
        return $this->belongsTo(Catalogo::class, 'catalogo_id', 'id');
    }
}
