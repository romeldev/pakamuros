<?php

namespace Modules\ConsultaExterna\Models\Antecedentes;

use App\Models\ModelBase;
use Modules\CentroQuirurgico\Models\CatalogoDiagnostico;

class DetalleGinecologico extends ModelBase
{
    protected $table = 'DetallesAGinecologicos';
    protected $primaryKey   = "IdDetalleGinecologico";
    public $timestamps      = false;

    protected $fillable = [
        'IdPacienteAntecedente',
        'IdPaciente',
        'IdAtencion',
        'IdEmpleado',
        'IdTipoAntecedente',
        'Codigo',
        'IdDiagnostico',
        'Descripcion',
        'MedicacionActual',
        'IdNivelImpacto',
        'Documento',
        'IdEstado',
        'FechaCreacion',
    ];

    public $casts = [
        'FechaCreacion' => 'date',
        'IdEstado' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdTipoAntecedente' => 'integer',
        'IdEmpleado' => 'integer',
        'IdPacienteAntecedente' => 'integer',
        'IdNivelImpacto' => 'integer',
        'IdAtencion' => 'integer',
        'IdPaciente' => 'integer',

    ];

    public function antecedentes()
    {
        return $this->belongsTo(PacienteAntecedentes::class, 'IdPacienteAntecedente', 'IdPacienteAntecedente')->withDefault();
    }
    public function diagnosticosGinecologicos()
    {
        return $this->hasMany(DiagnosticoGinecologico::class, 'IdDetalleGinecologico', 'IdDetalleGinecologico');
    }
    public function diagnosticos()
    {
        return $this->belongsToMany(
            CatalogoDiagnostico::class,
            'A_ginecologico_diagnosticos',
            'IdDetalleGinecologico',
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
        $this->diagnosticosGinecologicos()->delete();

        // Inserta los nuevos registros
        foreach ($data as $item) {
            $this->diagnosticosGinecologicos()->create([
                'IdDiagnostico'     => $item['IdDiagnostico'],
                'FechaAntecedente'  => $item['FechaAntecedente'] ?? null, // Usa la fecha del item o una por defecto
                'MedicacionActual'  => $item['MedicacionActual'] ?? null, // Usa la fecha del item o una por defecto
            ]);
        }
    }
}
