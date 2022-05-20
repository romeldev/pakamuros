<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PreguntasVF extends Model
{

    protected $table = "bs_preguntas_vf";
    protected $dateFormat = "d-m-Y H:i:s";

    protected $fillable = [
        "ordenPregunta",
        "pregunta",
        "tieneRePregunta",
        "nCamposResRepregunta",
        "rePregunta",
        "id_utilizaCatalogo"
    ];

    public function catalogo()
    {
        return $this->belongsTo(utilizaCatalogo::class, 'id_utilizaCatalogo', 'id');
    }
}
