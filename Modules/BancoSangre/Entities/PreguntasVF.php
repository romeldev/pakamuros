<?php

namespace Modules\BancoSangre\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class preguntasVF extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = "bs_preguntasVF";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "ordenPregunta",
        "pregunta",
        "tieneRePregunta",
        "nCamposResRepregunta",
        "rePregunta",
        "idbs_utilizaCatalogo"
    ];

    public function catalogo()
    {
        return $this->belongsTo(utilizaCatalogo::class, 'idbs_utilizaCatalogo', 'id');
    }
    
    protected static function newFactory()
    {
        return \Modules\BancoSangre\Database\factories\PreguntasVFFactory::new();
    }
}
