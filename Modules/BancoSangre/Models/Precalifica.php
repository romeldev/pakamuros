<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Precalifica extends Model
{

    protected $connection = 'sqlsrv';
    protected $table = "bs_precalifica";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "precalifica",
        "estado"
    ];

}
