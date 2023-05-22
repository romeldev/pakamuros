<?php

namespace App\Models\Sis;
use Illuminate\Database\Eloquent\Model;

class SeguroSis extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "SeguroSis";
    public $timestamps      = false;
    protected $primaryKey   = "id";


    protected $casts = [
        'estado' => 'boolean',
        'idNumReg' => 'integer',
        // 'fecCaducidad' => 'date',
        'fecAfiliacion' => 'date:d-m-Y',
    ];

    public function getSisTextAttribute()
    {
        return implode('-', [$this->disa, $this->tipoFormato, $this->nroContrato]);
    }

    public function getFecCaducidadAttribute($value)
    {
        return str_replace('/', '-', $value);
    }
}
