<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;

// Tabla 01. Inputs de codigo y descripcion de paquete
class FactCatalogoPaquete extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.FactCatalogoPaquete';

    protected $connection = 'sigh';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'idFactPaquete';


    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [

        'Codigo',
        'Descripcion',

        'idTipoFinanciamiento',

        'FechaCreacion',

        'idUsuario',
        'idEstado',
        'TipoPaquete',
        'IdPuntoCarga',

    ];
    protected $casts = [
        'IdPuntoCarga' => 'integer', //nECESARIO PARA CARAGAR METADATOS
    ];
    //Para enlazar con el usuario logueado
    // public function usuario()
    // {
    //     return $this->belongsTo(User::class, 'idUsuario');
    // }

    public function puntoCarga()
    {
        return $this->belongsTo(FactPuntoCarga::class, 'IdPuntoCarga', 'IdPuntoCarga');
    }

    public function facturacionCatalogoPaquetes()
    {
        return $this->hasMany(FacturacionCatalogoPaquetes::class, 'idFactPaquete', 'idFactPaquete');
    }
    public function catalogoBienesInsumos()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'IdProducto', 'IdProducto');
    }

    public function usuario()
    {
        return $this->belongsTo(Empleado::class, 'idUsuario', 'IdEmpleado');  // Relación con el modelo Empleado
    }

}
