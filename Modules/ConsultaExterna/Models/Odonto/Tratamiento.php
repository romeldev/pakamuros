<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use App\Models\Configuracion\FactCatalogoServicios;
use App\Models\Diagnostico;
use App\User;
use Illuminate\Database\Eloquent\Model;

class Tratamiento extends Model
{

    protected $table = "ce_odont_tratamientos";
    protected $dateFormat = "d-m-Y H:i:s";

    protected $fillable = [
        "edad",
        "tipo_edad_id",
        "peso",
        "talla",
        "temperatura",
        "presion_arterial",
        "evaluacion_id",
        "plan_tratamiento_id",
        "motivo_atencion",
        "especialista_id",
    ];

    protected $casts = [
        "especialista_id" => "integer",
        "diagnotico_id" => "integer",
        "evaluacion_id" => "integer",
        "plan_tratamiento_id" => "integer",
    ];

    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class);
    }

    public function condDientes()
    {
        return $this->hasMany(CondicionDiente::class, 'tratamiento_id')->with('diente', 'condicion');
    }

    public function especialista()
    {
        return $this->belongsTo(User::class,'especialista_id');
    }

    public function diagnosticos()
    {
        return $this->belongsToMany(Diagnostico::class, 'SISJAEN.dbo.ce_odont_diagnostico_tratamiento', 'tratamiento_id', 'diagnostico_id');
    }

    public function factCatTratamientos(){
        return $this->belongsToMany(FactCatalogoServicios::class, 'SISJAEN.dbo.ce_odont_factcattratamiento_tratamiento', 'tratamiento_id', 'factcattratamiento_id');
    }
}
