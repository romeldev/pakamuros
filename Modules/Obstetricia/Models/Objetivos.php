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
        'CondicionMaterna'
    ];

    protected $casts = [
        'IdNota' => 'integer',
        'IdLiquido' => 'integer',
        'IdOlor' => 'integer',
        'IdExtremidades' => 'integer',
        'IdGradoEncajamiento' => 'integer',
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
       public function nota()
    {
        return $this->belongsTo(NotaEnfermeria::class, 'IdNota', 'IdNota')->withDefault();
    }
}
