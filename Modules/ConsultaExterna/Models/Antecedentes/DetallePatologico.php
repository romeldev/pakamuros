<?php

namespace Modules\ConsultaExterna\Models\Antecedentes;

use App\Models\ModelBase;
use Modules\CentroQuirurgico\Models\CatalogoDiagnostico;

class DetallePatologico extends ModelBase
{
    protected $table = 'DetallesAPatologicos';
    protected $primaryKey   = "IdDetallePatologico";
    public $timestamps      = false;

    protected $fillable = [
        'IdPacienteAntecedente',
        'IdPaciente',
        'IdAtencion',
        'IdEmpleado',
        'IdTipoAntecedente',
        'IdDiagnostico',
        'Descripcion',
        'MedicacionActual',
        'Codigo',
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
        'IdAtencion' => 'integer',
        'IdPaciente' => 'integer',

    ];

    public function antecedentes()
    {
        return $this->belongsTo(PacienteAntecedentes::class, 'IdPacienteAntecedente', 'IdPacienteAntecedente')->withDefault();
    }
    public function diagnosticosPatologicos()
    {
        return $this->hasMany(DiagnosticoPatologico::class, 'IdDetallePatologico', 'IdDetallePatologico');
    }
    // public function diagnostico()
    // {
    //     // Relación de uno a uno (cada Detalle tiene 1 diagnóstico)
    //     return $this->belongsTo(
    //         CatalogoDiagnostico::class,
    //         'IdDiagnostico',
    //         'IdDiagnostico'
    //     )->withDefault();
    // }
    public function diagnosticos()
    {
        return $this->belongsToMany(
            CatalogoDiagnostico::class,
            'A_patologico_diagnosticos',
            'IdDetallePatologico',
            'IdDiagnostico',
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
        $this->diagnosticosPatologicos()->delete();

        // Inserta los nuevos registros
        foreach ($data as $item) {
            $this->diagnosticosPatologicos()->create([
                'IdDiagnostico'     => $item['IdDiagnostico'],
                'FechaAntecedente'  => $item['FechaAntecedente'] ?? null, // Usa la fecha del item o una por defecto
                'MedicacionActual'  => $item['MedicacionActual']?? null, // Usa la fecha del item o una por defecto
            ]);
        }
    }
}
