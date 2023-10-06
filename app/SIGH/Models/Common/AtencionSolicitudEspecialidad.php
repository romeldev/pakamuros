<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Maestra\Especialidad;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AtencionSolicitudEspecialidad extends ModelSIGH {

    protected $table = 'AtencionesSolicitudEspecialidades';

    protected $primaryKey = 'IdSolicitudEspecialidad';

    protected $fillable = [
        'IdAtencion',
        'IdEspecialidad',
        'IdUsuario',
        'IdEstado',
        'motivo',
        'IdDiagnostico',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdEspecialidad' => 'integer',
        'IdEstado' => 'integer',
        'IdUsuario' => 'integer',
        'IdDiagnostico' => 'integer',
    ];

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'IdEspecialidad', 'IdEspecialidad');
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }

    public function getEstadoItemAttribute()
    {
        return $this->IdEstado == 1 ? ['color' => 'success', 'text' => 'ACTIVO'] : ['color' => 'danger', 'text' => 'CANCELADO'];
    }
}
