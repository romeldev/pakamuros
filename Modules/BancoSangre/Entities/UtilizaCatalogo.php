<?php

namespace Modules\BancoSangre\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UtilizaCatalogo extends Model
{

    protected $connection = 'sqlsrv';
    protected $table = "bs_utilizaCatalogo";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "catalogo",
        "estado"
    ];

}
