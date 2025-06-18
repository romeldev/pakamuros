<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\Traits\HasCompositePrimaryKey;
use Awobaz\Compoships\Compoships;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Caja\Models\CajaComprobantePago;

class MovDetalladoView extends ModelSIGH
{
    use HasCompositePrimaryKey, Compoships;
    protected $table = 'HGJMovDetalladoView';
    protected $primaryKey   = ['MovNumero', 'MovTipo', 'IdProducto', 'Lote', 'FechaVencimiento', 'IdTipoSalidaBienInsumo', 'RegistroSanitario'];

    protected $attributes = [
        'MovNumero',
        'MovTipo',
        'IdProducto',
        'Lote',
        'FechaVencimiento',
        'IdTipoSalidaBienInsumo',
        'Item',
        'Cantidad',
        'Precio',
        'Total',
        'RegistroSanitario',
        'DocumentoNumero',
        'PrecioSaldo',
        'IdAlmacenOrigen',
        'IdAlmacenDestino',
        'TipoConcepto',
        'Codigo',
        'Insumo',
        'IdEstadoMovimiento',
        'IdTipoConcepto',
        'NroDoc',
        'IdFactDocIdent',
        'DocIdentidadExt',
        'PacienteExt',
        'IdDiagnostico',
        'CodigoCIE10',
        'IdPaciente',
        'TipoOperacion',
        'IdCuentaAtencion',
        'IdCuentaAtencion',
        'ServicioIngreso',
        'FechaCreacion',
    ];

    protected $casts = [
        'Cantidad' => 'float',
        'Precio' => 'float',
        'Total' => 'float',
        'PrecioSaldo' => 'float',
    ];

    public function paciente()
    {
        return $this->hasOne(Paciente::class, 'IdPaciente', 'IdPaciente')->withDefault();
    }

    public function insumo()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'IdProducto', 'IdProducto')->withDefault();
    }

    public function tipoDocumento(): BelongsTo
    {
        return $this->belongsTo(TipoDocumento::class, 'DocumentoIdtipo', 'idTipoDocumento');
    }
}
