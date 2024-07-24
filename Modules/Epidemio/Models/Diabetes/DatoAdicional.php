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
        'IdUsuarioCompleto',
        'ColegioUsuario',
        'PuedeEnviar',
        'Observaciones',
    ];

    protected $casts = [
        'IdSeguimiento' => 'integer',
        'IdMedicoTratante' => 'integer',
        'IdUsuarioCompleto' => 'integer',
        'PuedeEnviar' => 'boolean',
    ];

    public function seguimiento()
    {
        return $this->belongsTo(Seguimiento::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function medico(){
        return $this->belongsTo(Medico::class, 'IdMedicoTratante', 'IdMedico')->withDefault();
    }

    public function saveData($request): Self
    {
        $this->IdMedicoTratante     = $request->IdMedicoTratante;
        $this->CmpMedicoTratante    = $request->CmpMedicoTratante;
        $this->IdUsuarioCompleto    = $request->IdUsuarioCompleto;
        $this->ColegioUsuario       = $request->ColegioUsuario;
        $this->PuedeEnviar          = $request->PuedeEnviar;
        $this->Observaciones        = $request->Observaciones;
        $this->save();
        return $this;
    }
}
