<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddIdproductoAndPrecioToNombreTabla extends Migration
{
    public function up()
    {
        // Solo agrega la columna si no existe
        if (!Schema::hasColumn('reh_ordenes_procedimientos', 'IdProducto')) {
            Schema::table('reh_ordenes_procedimientos', function (Blueprint $table) {
                $table->unsignedBigInteger('IdProducto')->nullable();
            });
        }

        if (!Schema::hasColumn('reh_ordenes_procedimientos', 'Precio')) {
            Schema::table('reh_ordenes_procedimientos', function (Blueprint $table) {
                $table->decimal('Precio', 10, 2)->nullable();
            });
        }
    }

    public function down()
    {
        Schema::table('reh_ordenes_procedimientos', function (Blueprint $table) {
            if (Schema::hasColumn('reh_ordenes_procedimientos', 'IdProducto')) {
                $table->dropColumn('IdProducto');
            }

            if (Schema::hasColumn('reh_ordenes_procedimientos', 'Precio')) {
                $table->dropColumn('Precio');
            }
        });
    }
}
