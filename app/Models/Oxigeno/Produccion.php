<?php

namespace App\Models\Oxigeno;

use Illuminate\Database\Eloquent\Model;

class Produccion extends Model
{
    protected $table = 'ox_produccion';
    public $timestamps = false;
    public $incrementing = true;
    protected $appends = ['fecha_des', 'hora_des', 'estado_des'];
    protected $dates = ['fecha'];
    protected $fillable = [
        'lote',
        'fecha',
        'hora',
        'id_contenedor',
        'responsable_planta',
        'quimico_responsable',
        'cantidad_llenado',
        'registro_sanitario',
        'estado'
    ];

    public function setFechaHora()
    {
        $this->fecha = date('Y-m-d');
        $this->hora = date("H:i:s");
    }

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
        return ($this->hora) ? substr($this->hora, 0, 8) : null;
    }

    public function movimientos()
    {
        return $this->hasMany(Movimiento::class, 'guia_produccion', 'id');
    }
}
