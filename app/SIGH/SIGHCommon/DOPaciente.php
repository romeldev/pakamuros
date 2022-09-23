<?php

namespace App\SIGH\SIGHCommon;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DOPaciente extends ModelSIGH {

    protected $table = 'Pacientes';
    protected $primaryKey = 'IdPaciente';

    protected $fillable = [
        'IdPaisNacimiento',
        'ApellidoMaterno',
        'DireccionDomicilio',
        'Observacion',
        'IdTipoNumeracion',
        'IdPaisProcedencia',
        'IdPaciente',
        'ApellidoPaterno',
        'PrimerNombre',
        'SegundoNombre',
        'TercerNombre',
        'FechaNacimiento',
        'NroDocumento',
        'Telefono',
        'Autogenerado',
        'IdTipoSexo',
        'IdProcedencia',
        'IdGradoInstruccion',
        'IdEstadoCivil',
        'IdDocIdentidad',
        'IdTipoOcupacion',
        'IdCentroPobladoDomicilio',
        'NombrePadre',
        'NombreMadre',
        'IdPaisDomicilio',
        'NroHistoriaClinica',
        'IdCentroPobladoNacimiento',
        'IdCentroPobladoProcedencia',
        'IdDistritoProcedencia',
        'IdDistritoDomicilio',
        'IdDistritoNacimiento',
        'FichaFamiliar',
        'IdEtnia',
        'GrupoSanguineo',
        'FactorRh',
        'UsoWebReniec',
        'IdIdioma',
        'Email',
        'madreDocumento',
        'madreApellidoPaterno',
        'madreApellidoMaterno',
        'madrePrimerNombre',
        'madreSegundoNombre',
        'NroOrdenHijo',
        'madreTipoDocumento',
        'Sector',
        'Sectorista',
    ];

    public function makeAutogenerado()
    {
        return Autogenerado::make(
            $this->ApellidoPaterno,
            $this->ApellidoMaterno,
            $this->PrimerNombre,
            $this->SegundoNombre?? "",
            $this->IdTipoSexo,
            $this->FechaNacimiento
        );
    }

    public function HistoriaClinica(): BelongsTo
    {
        return $this->belongsTo(DOHistoriaClinica::class, 'NroHistoriaClinica', 'NroHistoriaClinica');
    }

    public static function Modificar()
    {
        dd('DOPaciente.php Modificar');
    }
}