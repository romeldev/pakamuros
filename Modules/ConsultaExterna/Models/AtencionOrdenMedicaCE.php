<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\AtencionSolicitudEspecialidad;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\ConsultaExterna\AtencionCe;
use App\SIGH\Models\Maestra\DestinoAtencion;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Common\Models\Interconsulta;

class AtencionOrdenMedicaCE extends ModelSIGH {

    protected $table = 'HGJ_VIEW_ATENCION_ORDENES_MEDICAS_CE';
    protected $primaryKey = 'IdAtencion';
    public $timestamps = false;

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente')->withDefault();
    }

    public function atencionCe()
    {
        return $this->hasOne(AtencionCe::class, 'idAtencion', 'IdAtencion')->withDefault();
    }
    
    public function destinoAtencion()
    {
        return $this->belongsTo(DestinoAtencion::class, 'IdDestinoAtencion', 'IdDestinoAtencion')->withDefault();
    }

    public function medicoIngreso()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoIngreso', 'IdMedico')->withDefault();
    }

    public function servicioIngreso()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioIngreso', 'IdServicio')->withDefault();
    }
    // Interconsultas
    public function solicitudesEspecialidades(): HasMany
    {
        return $this->hasMany(AtencionSolicitudEspecialidad::class, 'IdAtencion', 'IdAtencion');
    }
    public function atencionInterconsultas()
    {
        return $this->hasMany(Interconsulta::class, 'IdAtencion', 'IdAtencion');
    }
    public function recetas()
    {
        return $this->hasMany(Receta::class, 'idCuentaAtencion', 'IdCuentaAtencion');
    }
}
