<?php

namespace App\Models\Emergencia;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class OrdenMedicaView extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table = 'v_ordenes_medicas';
    public $incrementing = false;
    protected $appends = ['fecha_receta_pretty'];

    public function getFechaRecetaPrettyAttribute()
    {
        $fecha = substr($this->FechaReceta, 0, 19);
        return Carbon::createFromFormat('Y-m-d H:i:s', $fecha)->format('d-m-Y g:i:s A');
    }
}
