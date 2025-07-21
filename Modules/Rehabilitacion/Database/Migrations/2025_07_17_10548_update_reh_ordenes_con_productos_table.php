<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateRehOrdenesConProductosTable extends Migration
{
    // Tablas con conexiones específicas
    protected $procedimientosTable = 'reh_procedimientos';
    protected $catalogoTable = 'FactCatalogoServicios';
    protected $ordenesProcedimientosTable = 'reh_ordenes_procedimientos';

    public function up()
    {
        // PRUEBA CON DATOS ESPECÍFICOS (8, 27, 28, 29)
        // $this->updateProductIds([8, 27, 28, 29]);
        
        // VERSIÓN PARA TODOS LOS REGISTROS (descomentar después de probar)
        $this->updateProductIds();
    }

    public function down()
    {
        DB::table($this->ordenesProcedimientosTable)
            ->update(['IdProducto' => null]);
    }

    protected function updateProductIds(array $specificIds = [])
    {
        // 1. Obtener todos los productos de una vez
        $todosProductos = DB::connection('sigh')
            ->table($this->catalogoTable)
            ->pluck('IdProducto', 'Codigo');
        
        // 2. Obtener procedimientos
        $procedimientos = DB::table($this->procedimientosTable)
            ->when(!empty($specificIds), fn($q) => $q->whereIn('IdProcedimiento', $specificIds))
            ->select('IdProcedimiento', 'Codigo')
            ->get();
        
        // 3. Actualizar en lote
        $updates = [];
        foreach ($procedimientos as $proc) {
            $codigo = (string)$proc->Codigo;
            if (isset($todosProductos[$codigo])) {
                $updates[$proc->IdProcedimiento] = $todosProductos[$codigo];
            }
        }
        
        // 4. Ejecutar actualizaciones
        foreach ($updates as $idProcedimiento => $idProducto) {
            DB::table($this->ordenesProcedimientosTable)
                ->where('IdProcedimiento', $idProcedimiento)
                ->update(['IdProducto' => $idProducto]);
        }
    }
}
