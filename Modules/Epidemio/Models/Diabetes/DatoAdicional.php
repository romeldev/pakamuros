<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;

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
        'Observaciones',
    ];

    protected $casts = [
        'IdSeguimiento' => 'integer',
        'IdMedicoTratante' => 'integer',
        'IdUsuarioCompleto' => 'integer',
    ];

    public function seguimiento()
    {
        return $this->belongsTo(Seguimiento::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function saveData($request): Self
    {
        $this->IdMedicoTratante     = $request->IdMedicoTratante;
        $this->CmpMedicoTratante    = $request->CmpMedicoTratante;
        $this->IdUsuarioCompleto    = $request->IdUsuarioCompleto;
        $this->ColegioUsuario       = $request->ColegioUsuario;
        $this->Observaciones        = $request->Observaciones;
        $this->save();
        return $this;
    }
}
