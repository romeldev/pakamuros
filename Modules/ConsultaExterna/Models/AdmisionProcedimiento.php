<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use Modules\Facturacion\Models\CatalogoServicio;

class AdmisionProcedimiento extends ModelBase {

    protected $table = 'AdmisionProcedimientos';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'IdProducto',
        'IdDiagnostico',
        'CantidadSolicitada',
        'Precio'
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdProducto' => 'integer',
        'IdDiagnostico' => 'integer',
        'CantidadSolicitada' => 'integer',
        'Precio' => 'float',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function producto()
    {
        return $this->belongsTo(CatalogoServicio::class, 'IdProducto', 'IdProducto')->withDefault();
    }

    public function item()
    {
        return $this->belongsTo(CatalogoServicio::class, 'IdProducto', 'IdProducto')->withDefault();
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }


}
