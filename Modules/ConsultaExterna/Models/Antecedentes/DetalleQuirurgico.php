<?php

namespace Modules\ConsultaExterna\Models\Antecedentes;

use Carbon\Carbon;
use App\Models\ModelBase;
use Modules\CentroQuirurgico\Models\CatalogoServicio;
use Modules\CentroQuirurgico\Models\CatalogoDiagnostico;

class DetalleQuirurgico extends ModelBase
{
    protected $table = 'DetallesAQuirurgicos';
    protected $primaryKey   = "IdDetalleQuirurgico";
    public $timestamps      = false;

    protected $fillable = [
        'IdPacienteAntecedente',
        'IdPaciente',
        'IdAtencion',
        'IdEmpleado',
        'IdTipoAntecedente',
        'Codigo',
        'IdProducto',
        'IdDiagnostico',
        'Tipo',
        'Descripcion',
        'IdNivelImpacto',
        'Documento',
        'IdEstado',
        'FechaCreacion'
    ];

    public $casts = [
        'FechaCreacion' => 'date',
        'IdEstado' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdTipoAntecedente' => 'integer',
        'IdProducto' => 'integer',
        'IdEmpleado' => 'integer',
        'IdNivelImpacto' => 'integer',
        'IdPacienteAntecedente' => 'integer',
        'IdAtencion' => 'integer',
        'IdPaciente' => 'integer',

    ];

    public function antecedentes()
    {
        return $this->belongsTo(PacienteAntecedentes::class, 'IdPacienteAntecedente', 'IdPacienteAntecedente')->withDefault();
    }
    public function diagnosticosQuirurgicos()
    {
        return $this->hasMany(DiagnosticoQuirurgico::class, 'IdDetalleQuirurgico', 'IdDetalleQuirurgico');
    }
    public function procedimientosQuirurgicos()
    {
        return $this->hasMany(ProcedimientoQuirurgico::class, 'IdDetalleQuirurgico', 'IdDetalleQuirurgico');
    }
    public function diagnosticos()
    {
        return $this->belongsToMany(
            CatalogoDiagnostico::class,
            'A_quirurgico_diagnosticos',
            'IdDetalleQuirurgico',
            'IdDiagnostico'
        );
    }
    public function procedimientos()
    {
        return $this->belongsToMany(
            CatalogoServicio::class,
            'A_quirurgico_procedimientos',
            'IdDetalleQuirurgico',
            'IdProducto'
        );
    }
    // public function saveProcedimientos($data)
    // {
    //     $detalles = collect($data)->mapWithKeys(function ($row) {
    //         return [
    //             $row['IdProducto'] => [
    //                 'IdDiagnostico' => $row['IdDiagnostico'],
    //                 'Tipo' => $row['Tipo'],
    //                 'EstablecimientoProcedimiento' => $row['EstablecimientoProcedimiento'] ?? null,
    //                // 'FechaAntecedente' => $row['FechaAntecedente'] ?? null,
    //                 'FechaAntecedente' => Carbon::parse($row->FechaAntecedente)->format('d-m-Y'),
    //                //   "fecha_ingreso"     =>  Carbon::parse($data->FechaIngreso)->format('d-m-Y'),
    //             ]
    //         ];
    //     })->toArray();

    //     $this->Procedimientos()->sync($detalles);
    // }
    public function saveProcedimientos($data)
    {
        $detalles = collect($data)->mapWithKeys(function ($row) {
            // Verifica que la fecha exista y no esté vacía
            $fecha = null;
            if (!empty($row['FechaAntecedente'])) {
                $fecha = Carbon::parse($row['FechaAntecedente'])->format('d-m-Y');  // Formato ISO
            }

            return [
                $row['IdProducto'] => [
                    'IdDiagnostico' => $row['IdDiagnostico'],
                    'Tipo' => $row['Tipo'],
                    'EstablecimientoProcedimiento' => $row['EstablecimientoProcedimiento'] ?? null,
                    'FechaAntecedente' => $fecha,
                ]
            ];
        })->toArray();

        $this->Procedimientos()->sync($detalles);
    }

    // public function saveDiagnosticos($data)
    // {
    //     $diagnosticos = collect($data)->pluck('IdDiagnostico')->toArray();
    //     $this->diagnosticos()->sync($diagnosticos);
    // }
    public function saveDiagnosticos($data)
    {
        // Elimina los registros anteriores
        $this->diagnosticosQuirurgicos()->delete();

        // Inserta los nuevos registros
        foreach ($data as $item) {
            $this->diagnosticosQuirurgicos()->create([
                'IdDiagnostico'     => $item['IdDiagnostico'],
                'FechaAntecedente'  => $item['FechaAntecedente'] ?? null, // Usa la fecha del item o una por defecto
                'MedicacionActual'  => $item['MedicacionActual'] ?? null, // Opcional
            ]);
        }
    }
}
