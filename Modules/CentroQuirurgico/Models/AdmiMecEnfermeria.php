<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\RecetaFarm;

class AdmiMecEnfermeria extends ModelBase
{

    protected $table = 'cqx_AdmiMedicEnfermeria';

    protected $primaryKey = 'IdMedicamentoEnfermeria';

    public $timestamps = false;

    protected $fillable = [
        'IdProgramacion',
        'IdReceta',
        'CantidadUsada',
        'Observaciones',
        'FechaCreacion',
        'IdInstrumentoEnfermeria',
        'Contenido',
        'ObservacionesMedicamentos'
        
    ];

    protected $casts = [
        'IdProgramacion' => 'integer',
        'IdReceta' => 'integer',
        'IdInstrumentoEnfermeria' => 'integer',
        'FechaCreacion' => 'datetime',
    ];

    public function programacion()
    {
        return $this->belongsTo(Programacion::class, 'IdProgramacion', 'IdProgramacion');
    }
    public function recetas()
    {
        return $this->belongsTo(RecetaFarm::class, 'IdReceta', 'IdReceta');
    }

    public function instrumentosEnfermeria()
    {

        return $this->belongsTo(InstrumentoEnfermeria::class, 'IdInstrumentoEnfermeria', 'IdInstrumentoEnfermeria');
    }

   

    public function deleteData()
    {
        return $this->delete();
    }
}
