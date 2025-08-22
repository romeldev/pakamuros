<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddPrecioToAdmisionProcedimientoTabla extends Migration
{
    public function up()
    {
        // 1. Agregar la columna Precio si no existe
        if (!Schema::hasColumn('AdmisionProcedimientos', 'Precio')) {
            Schema::table('AdmisionProcedimientos', function (Blueprint $table) {
                $table->decimal('Precio', 10, 2)->nullable()->after('IdProducto');
            });
        }

        // 2. Actualizar Precio para todos los registros según la fuente de financiamiento
        DB::statement("UPDATE ap
            SET ap.Precio = fh.PrecioUnitario
            FROM sisjaen..AdmisionProcedimientos AS ap
            INNER JOIN sigh..Atenciones AS a
                ON a.IdAtencion = ap.IdAtencion
            INNER JOIN SIGH..FuentesFinanciamiento AS ff
                ON a.idFuenteFinanciamiento = ff.IdFuenteFinanciamiento
            INNER JOIN sigh..FactCatalogoServiciosHosp AS fh
                ON fh.IdProducto = ap.IdProducto
               AND fh.IdTipoFinanciamiento = ff.IdTipoFinanciamiento");
    }

    public function down()
    {
        // Eliminar la columna si existe
        Schema::table('AdmisionProcedimientos', function (Blueprint $table) {
            if (Schema::hasColumn('AdmisionProcedimientos', 'Precio')) {
                $table->dropColumn('Precio');
            }
        });
    }
}