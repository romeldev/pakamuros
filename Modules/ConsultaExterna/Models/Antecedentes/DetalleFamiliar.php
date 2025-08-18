<?php

namespace Modules\ConsultaExterna\Models\Antecedentes;

use App\Models\ModelBase;
use Modules\CentroQuirurgico\Models\CatalogoDiagnostico;

class DetalleFamiliar extends ModelBase
{
    protected $table = 'DetallesAFamiliares';
    protected $primaryKey   = "IdDetalleFamiliar";
    public $timestamps      = false;

    protected $fillable = [
        'IdPacienteAntecedente',
        'IdPaciente',
        'IdAtencion',
        'IdEmpleado',
        'IdTipoAntecedente',
        'IdTipoFamiliar',
        'Codigo',
        'IdDiagnostico',
        'Descripcion',
        'IdEstado',
        'FechaCreacion',

    ];

    public $casts = [
        'FechaCreacion' => 'date',
        'IdEstado' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdTipoAntecedente' => 'integer',
        'IdTipoFamiliar' => 'integer',
        'IdEmpleado' => 'integer',
        'IdPacienteAntecedente' => 'integer',
        'IdAtencion' => 'integer',
        'IdPaciente' => 'integer',

    ];

    public function antecedentes()
    {
        return $this->belongsTo(PacienteAntecedentes::class, 'IdPacienteAntecedente', 'IdPacienteAntecedente')->withDefault();
    }
    public function tipoFamiliar()
    {
        return $this->belongsTo(TipoFamiliar::class, 'IdTipoFamiliar', 'IdTipoFamiliar')->withDefault();
    }
    public function diagnosticosFamiliares()
    {
        return $this->hasMany(DIagnosticoFamiliar::class, 'IdDetalleFamiliar', 'IdDetalleFamiliar');
    }
    public function diagnosticos()
    {
        return $this->belongsToMany(
            CatalogoDiagnostico::class,
            'A_familiar_diagnosticos',
            'IdDetalleFamiliar',
            'IdDiagnostico'
        );
    }
    // public function saveDiagnosticos($data)
    // {
    //     $diagnosticos = collect($data)->pluck('IdDiagnostico')->toArray();
    //     $this->diagnosticos()->sync($diagnosticos);
    // }
    public function saveDiagnosticos($data)
    {
        // Elimina los registros anteriores
        $this->diagnosticosFamiliares()->delete();

        // Inserta los nuevos registros
        foreach ($data as $item) {
            $this->diagnosticosFamiliares()->create([
                'IdDiagnostico'     => $item['IdDiagnostico'],
                'FechaAntecedente'  => $item['FechaAntecedente'] ?? null, // Usa la fecha del item o una por defecto
                'MedicacionActual'  => $item['MedicacionActual'] ?? null, // Usa la fecha del item o una por defecto
            ]);
        }
    }
}
