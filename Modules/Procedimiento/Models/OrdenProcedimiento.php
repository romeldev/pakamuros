<?php

namespace Modules\Procedimiento\Models;

use App\Models\ModelBase;
use Modules\Facturacion\Models\CatalogoServicio;
use App\SIGH\Models\Common\Diagnostico;

class OrdenProcedimiento extends ModelBase {

    protected $table = 'SISJAEN.dbo.ProcOrdenProcedimientos';

    protected $primaryKey = 'IdOrdenProcedimento';
    public $timestamps = false;


    protected $fillable = [
        'IdOrden',
        'IdProducto',
        'IdDiagnostico',
        'CantidadSolicitada',
        'CantidadEjecutada',
        'Observacion',
        'IdResponsable',
        'FechaRegistro',
        'Resultado',
    ];

    protected $casts = [
        'FechaRegistro' => 'datetime',
        'IdOrden' => 'integer',
    ];

    public function producto()
    {
        return $this->belongsTo(CatalogoServicio::class, 'IdProducto', 'IdProducto')->withDefault();
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }




}