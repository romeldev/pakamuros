<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Catalogo extends Model
{

    protected $table = "bs_catalogos";

    protected $fillable = [
        "nombre",
        "estado"
    ];

    public function preguntas()
    {
        return $this->hasMany(PreguntasVF::class);
    }
}
