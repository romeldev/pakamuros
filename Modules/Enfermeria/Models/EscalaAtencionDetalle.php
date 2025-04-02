<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

// Tabla 01. Inputs de codigo y descripcion de paquete
class EscalaAtencionDetalle extends ModelBase
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'EnfEscalaAtencionDetalle';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdEscalaAtencionDetalle';

    public $timestamps = false;
    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdEscalaAtencion',
        'IdSubescala',
        'Comentario',
        'Puntaje'
    ];

    protected $casts = [
        'IdEscalaAtencion' => 'integer',
        'IdSubescala' => 'integer',
        'Puntaje' => 'float',
    ];
    // protected $dates = ['FechaCreacion'];

    public function escalaAtencion()
    {
        return $this->belongsTo(EscalaAtencion::class, 'IdEscalaAtencion', 'IdEscalaAtencion');
    }

    public function subescala()
    {
        return $this->belongsTo(SubEscala::class, 'IdSubescala');
    }

    public function campos()
    {
        return $this->hasMany(CampoSubEscala::class, 'IdCampo');
    }

    public function camposDetalle()
    {
        return $this->hasMany(EscalaCampoDetalle::class, 'IdEscalaAtencionDetalle');
    }
    // Relación para obtener el rango basado en el Puntaje
    public function rangos()
    {
        return $this->hasOne(SubEscalaRango::class, 'IdSubescala', 'IdSubescala')
                    ->where('Menor', '<=', $this->Puntaje)
                    ->where('Mayor', '>=', $this->Puntaje);
    }

}
