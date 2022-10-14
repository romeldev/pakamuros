<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AtencionDiagnostico extends ModelSIGH {

    protected $table = 'AtencionesDiagnosticos';

    protected $primaryKey = 'IdAtencionDiagnostico';

    protected $fillable = [
        'IdAtencion',
        'IdClasificacionDx',
        'IdDiagnostico',
        'IdSubclasificacionDx',
        'labConfHIS',
        'GrupoHIS',
        'SubGrupoHIS',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdClasificacionDx' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdSubclasificacionDx' => 'integer',
    ];

    public function insertar()
    {
        $data = [
            'IdSubclasificacionDx' => $this->IdSubclasificacionDx,
            'IdClasificacionDx' => $this->IdClasificacionDx,
            'IdDiagnostico' => $this->IdDiagnostico,
            'IdAtencion' => $this->IdAtencion,
            'labConfHIS' => $this->labConfHIS,
            'GrupoHIS' => $this->GrupoHIS,
            'SubGrupoHIS' => $this->SubGrupoHIS,
        ];
        // dd($data);
        $diagnostico = AtencionDiagnostico::create($data);
        return $diagnostico;
    }

    public function diagnostico(): BelongsTo
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico');
    }
}
