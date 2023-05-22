<?php

namespace Modules\Hospitalizacion\Entities;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "Pacientes";
    public $timestamps = false;
    protected $primaryKey = "IdPaciente";
    public $incrementing = true;
    protected $fillable = [
        "ApellidoPaterno",
        "ApellidoMaterno",
        "PrimerNombre",
        "SegundoNombre",
        "TercerNombre",
        "FechaNacimiento",
        "NroDocumento",
        "Telefono",
        "DireccionDomicilio",
        "Autogenerado",
        "IdTipoSexo",
        "IdProcedencia",
        "IdGradoInstruccion",
        "IdEstadoCivil",
        "IdDocIdentidad",
        "IdTipoOcupacion",
        "IdCentroPobladoNacimiento",
        "IdCentroPobladoDomicilio",
        "NombrePadre",
        "NombreMadre",
        "NroHistoriaClinica",
        "IdTipoNumeracion",
        "IdCentroPobladoProcedencia",
        "Observacion",
        "IdPaisDomicilio",
        "IdPaisProcedencia",
        "IdPaisNacimiento",
        "IdDistritoProcedencia",
        "IdDistritoDomicilio",
        "IdDistritoNacimiento",
        "FichaFamiliar",
        "IdEtnia",
        "GrupoSanguineo",
        "FactorRh",
        "UsoWebReniec",
        "IdIdioma",
        "Email",
        "madreDocumento",
        "madreApellidoPaterno",
        "madreApellidoMaterno",
        "madrePrimerNombre",
        "madreSegundoNombre",
        "NroOrdenHijo",
        "madreTipoDocumento",
        "Sector",
        "Sectorista",
    ];

    public function atenciones()
    {
        return $this->hasMany(Atencion::class, 'IdPaciente', 'IdPaciente');
    }

}
