<?php

namespace Modules\Obstetricia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;

class Objetivos extends ModelBase
{

    use \Awobaz\Compoships\Compoships;

    protected $table = 'ObsObjetivos';

    protected $primaryKey = 'IdObjetivo';

    public $timestamps = false;


    protected $fillable = [
        'IdNota',
        'EstadoGeneral',
        'PielMucosas',
        'Mamas',
        'Abdomen',
        'AlturaUterina',
        'IdGradoEncajamiento',
        'PF',
        'SPP',
        'FCF',
        'MF',
        'TonoUterino',
        'DU',
        'GenitalesExternos',
        'Vagina',
        'Cervix',
        'Tamaño',
        'Posicion',
        'Orificios',
        'Consistencia',
        'Dilatacion',
        'Borramiento',
        'AlturaP',
        'MembranasO',
        'VariedadP',
        'PerdidaTM',
        'PerdidaSV',
        'ProlapsoCU',
        'IdLiquido',
        'Color',
        'IdOlor',
        'IdExtremidades',
        'Edema',
        'Utero',
        'HeridaOperatoria',
        'Observaciones',
        'CondicionMaterna',
        'IdPosicion',
        'IdOrificios',
        'IdConsistencia',
        'IdMembrana',
    ];

    protected $casts = [
        'IdNota' => 'integer',
        'IdLiquido' => 'integer',
        'IdOlor' => 'integer',
        'IdExtremidades' => 'integer',
        'IdGradoEncajamiento' => 'integer',
        'IdPosicion' => 'integer',
        'IdOrificios' => 'integer',
        'IdConsistencia' => 'integer',
        'IdMembrana' => 'integer',
        'CondicionMaterna' => 'integer',
    ];

    public function gradoEncajamiento()
    {
        return $this->belongsTo(GradoEncajamiento::class, 'IdGradoEncajamiento', 'IdGradoEncajamiento');
    }
    public function liquido()
    {
        return $this->belongsTo(Liquido::class, 'IdLiquido', 'IdLiquido');
    }
    public function olor()
    {
        return $this->belongsTo(Olor::class, 'IdOlor', 'IdOlor');
    }
    public function extremidades()
    {
        return $this->belongsTo(Extremidades::class, 'IdExtremidades', 'IdExtremidades');
    }
    public function posicion()
    {
        return $this->belongsTo(ObsPosicion::class, 'IdPosicion', 'IdPosicion');
    }
    public function orificios()
    {
        return $this->belongsTo(ObsOrificios::class, 'IdOrificios', 'IdOrificios');
    }
    public function consistencia()
    {
        return $this->belongsTo(ObsConsistencia::class, 'IdConsistencia', 'IdConsistencia');
    }
    public function membranas()
    {
        return $this->belongsTo(ObsMembranasOvulares::class, 'IdMembrana', 'IdMembrana');
    }
    public function nota()
    {
        return $this->belongsTo(NotaEnfermeria::class, 'IdNota', 'IdNota')->withDefault();
    }
    public function fetos()
    {
        return $this->hasMany(Fetos::class, 'IdObjetivo', 'IdObjetivo');
    }
    public function saveFetos(array $fetosData)
    {
        // Elimina los fetos existentes relacionados con este objetivo
        $this->fetos()->delete();

        // Inserta los nuevos fetos
        foreach ($fetosData as $feto) {
            $this->fetos()->create([
                'Descripcion' => $feto['Descripcion'] ?? null,
                'Spp' => $feto['Spp'] ?? null,
                'Fcf' => $feto['Fcf'] ?? null,
                'FechaCreacion' => now(),
            ]);
        }
    }
}
