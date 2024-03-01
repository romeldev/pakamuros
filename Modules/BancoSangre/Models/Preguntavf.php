<?php

namespace Modules\BancoSangre\Models;

use App\Models\ModelBase;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Preguntavf extends ModelBase
{

    protected $table = "bs_preguntas_vf";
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
        'catalogo_id' => 'integer',
        'orden_pregunta' => 'float',
    ];

    public function getUpdatedAttribute()
    {
        return false;
    }

    public function scopeSorted(){
        return $this->orderBy('orden_pregunta','desc');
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
