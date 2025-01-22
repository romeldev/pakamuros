<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;

class Tratamiento extends ModelBase
{
    protected $table        = "DiabetesTratamientos";
    protected $primaryKey   = "IdTratamiento";
    public $timestamps      = false;

    protected $fillable     = [
        'IdSeguimiento',
        'TratamientoNoMed',
        'Metformina',
        'Sulfolinurea',
        'InhibidoresDPP4',
        'InsulinaHuman',
        'InsulinaAnalogas',
        'Glargina100',
        'Glargina300',
        'Lyspro',
        'Glusilina',
        'Aspart',
        'Deglude',
        'Glitazonas',
        'Glifozinas',
        'Agonistas',
        'OtroTratamiento',
        'TiempoAnios',
        'TiempoMeses',
        'Educacion',
        'IdIndicador',
    ];

    protected $casts = [
        'IdSeguimiento' => 'integer',
        'IdIndicador' => 'integer',
        'TratamientoNoMed' => 'integer',
        'Metformina' => 'integer',
        'Sulfolinurea' => 'integer',
        'InhibidoresDPP4' => 'integer',
        'InsulinaHuman' => 'integer',
        'InsulinaAnalogas' => 'integer',
        'Glargina100' => 'integer',
        'Glargina300' => 'integer',
        'Lyspro' => 'integer',
        'Glusilina' => 'integer',
        'Aspart' => 'integer',
        'Deglude' => 'integer',
        'Glitazonas' => 'integer',
        'Glifozinas' => 'integer',
        'Agonistas' => 'integer',
        'OtroTratamiento' => 'string',
        'TiempoAnios' => 'integer',
        'TiempoMeses' => 'integer',
        'Educacion' => 'integer',
    ];

    public function seguimiento()
    {
        return $this->belongsTo(Seguimiento::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function saveData($request): Self
    {
        $this->TratamientoNoMed = $request->TratamientoNoMed;
        $this->Metformina = $request->Metformina;
        $this->Sulfolinurea = $request->Sulfolinurea;
        $this->InhibidoresDPP4 = $request->InhibidoresDPP4;
        $this->InsulinaHuman = $request->InsulinaHuman;
        $this->InsulinaAnalogas = $request->InsulinaAnalogas;
        $this->Glargina100 = $request->Glargina100;
        $this->Glargina300 = $request->Glargina300;
        $this->Lyspro = $request->Lyspro;
        $this->Glusilina = $request->Glusilina;
        $this->Aspart = $request->Aspart;
        $this->Deglude = $request->Deglude;
        $this->Glitazonas = $request->Glitazonas;
        $this->Glifozinas = $request->Glifozinas;
        $this->Agonistas = $request->Agonistas;
        $this->OtroTratamiento = $request->OtroTratamiento;
        $this->TiempoAnios = $request->TiempoAnios;
        $this->TiempoMeses = $request->TiempoMeses;
        $this->Educacion = $request->Educacion;
        $this->IdIndicador = $request->IdIndicador;
        $this->save();
        $this->seguimiento->alterado();
        return $this;
    }
}
