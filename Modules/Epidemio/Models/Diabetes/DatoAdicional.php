<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Medico;

class DatoAdicional extends ModelBase
{
    protected $table        = "DiabetesDatosAdicionales";
    protected $primaryKey   = "IdAdicional";
    public $timestamps      = false;

    protected $fillable     = [
        'IdSeguimiento',
        'IdMedicoTratante',
        'CmpMedicoTratante',
        'IdProfesionalCompleto',
        'IdColegioProfCompleto',
        'ColegiaturaProf',
        'PuedeEnviar',
        'Observaciones',
    ];

    protected $casts = [
        'IdSeguimiento' => 'integer',
        'IdMedicoTratante' => 'integer',
        'IdProfesionalCompleto' => 'integer',
        'IdColegioProfCompleto' => 'integer',
        'PuedeEnviar' => 'boolean',
    ];

    public function seguimiento()
    {
        return $this->belongsTo(Seguimiento::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function medico(){
        return $this->belongsTo(Medico::class, 'IdMedicoTratante', 'IdMedico')->withDefault();
    }
    public function medicoCompleto(){
        return $this->belongsTo(Medico::class, 'IdProfesionalCompleto', 'IdMedico')->withDefault();  // Cargar el empleado relacionado;
    }

    public function saveData($request): Self
    {
        $this->IdMedicoTratante     = $request->IdMedicoTratante;
        $this->CmpMedicoTratante    = $request->CmpMedicoTratante;
        $this->IdProfesionalCompleto    = $request->IdProfesionalCompleto;
        $this->IdColegioProfCompleto    = $request->IdColegioProfCompleto;
        $this->ColegiaturaProf       = $request->ColegiaturaProf;
        $this->PuedeEnviar          = $request->PuedeEnviar;
        $this->Observaciones        = $request->Observaciones;
        $this->save();
        $this->seguimiento->alterado();
        return $this;
    }
}
