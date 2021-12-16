<?php

namespace App\Models\Facturacion;
use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "Pacientes";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "IdPaciente";

    protected $fillable     = [
        "IdPaciente",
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
        "Sectorista"
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value'  => $item->IdPaciente,
                'text'   => $item->getNombreCompletoAttribute,
                'hc'     => $item->NroHistoriaClinica
            ];
        });
    }

    public function getNombreCompletoAttribute()
    {
        $apellidoPaterno    = $this->ApellidoPaterno ?? "";
        $apellidoMaterno    = $this->ApellidoMaterno ?? "";
        $primerNombre       = $this->PrimerNombre ?? "";
        $segundoNombre      = $this->SegundoNombre ?? "";
        $tercerNombre       = $this->TercerNombre ?? "";
        return trim("$apellidoPaterno $apellidoMaterno $primerNombre $segundoNombre $tercerNombre");
    }

}
