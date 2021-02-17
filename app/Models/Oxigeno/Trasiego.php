<?php

namespace App\Models\Oxigeno;

use App\Models\Auditoria;
use Illuminate\Database\Eloquent\Model;

class Trasiego extends Model
{
    protected $table = 'ox_trasiego';
    public $timestamps = false;
    public $incrementing = true;
    protected $dates = ['fecha'];
    protected $appends = ['estado_des', 'fecha_des', 'hora_des'];
    protected $with = ["contenedor"];
    protected $fillable = [
        'fecha',
        'hora',
        'id_contenedor',
        'cantidad_litros',
        'cantidad_m3',
        'nom_usuario',
        'estado'
    ];

    public static function registrar($data = Array(), $idEmpleado = null)
    {
        $trasiego = new Trasiego();
        $trasiego->fill($data);
        $trasiego->setFechaHora();
        $trasiego->estado = 1;
        $trasiego->save();

        if ($idEmpleado)
        {
            Auditoria::Registrar($idEmpleado, $trasiego->getTable(), "Registrar", $trasiego->id);
        }

        return $trasiego;
    }


    // #################################### FUNCIONES ASIGNACION ############################

    public function setFechaHora()
    {
        $this->fecha = date('Y-m-d');
        $this->hora = date("H:i:s");
    }

    // #################################### APPENDS ######################################
    public function getEstadoDesAttribute()
    {
        return ($this->estado)?'ACTIVO':'ANULADO';
    }

    public function getFechaDesAttribute()
    {
        return ($this->fecha) ? $this->fecha->format('d-m-Y') : '';
    }

    public function getHoraDesAttribute()
    {
        return date('h:i A', strtotime($this->hora));
    }

    // Relaciones
    public function contenedor()
    {
        return $this->belongsTo('App\Models\Oxigeno\Contenedor', 'id_contenedor', 'id');
    }
    public function detalles()
    {
        return $this->hasMany(TrasiegoDetalle::class, 'id_trasiego', 'id');
    }


}
