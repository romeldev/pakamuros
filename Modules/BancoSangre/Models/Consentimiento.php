<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Consentimiento extends Model
{

    protected $table = "bs_consentimientos";

    protected $fillable = [
        "textoConsentimiento",
        "estado"
    ];

}
