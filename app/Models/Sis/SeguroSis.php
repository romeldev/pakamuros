<?php

namespace App\Models\Sis;
use Illuminate\Database\Eloquent\Model;

class SeguroSis extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "SeguroSis";
    public $timestamps      = false;
    protected $primaryKey   = "id";
}
