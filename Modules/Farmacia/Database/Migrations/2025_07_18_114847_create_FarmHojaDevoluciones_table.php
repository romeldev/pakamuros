<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\ListBarItem;
use App\Models\Authorization\RolItem;

class CreateFarmHojaDevolucionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('FarmHojaDevoluciones', function (Blueprint $table) {
            $table->id('IdDevolucion');
            $table->foreignId('IdEstadoDevolucion')->constrained('FarmEstadosHojaDevoluciones', 'IdEstadoDevolucion');
            $table->unsignedInteger('IdAlmacenOrigen');
            $table->unsignedInteger('IdAlmacenDestino');
            $table->dateTime('FechaDevolucion');
            $table->unsignedInteger('IdCuenta');
            $table->string('NroCama', 50)->nullable();
            $table->timestamps();

            $table->foreign('IdAlmacenOrigen')->references('IdAlmacen')->on('farmAlmacen');
            $table->foreign('IdAlmacenDestino')->references('IdAlmacen')->on('farmAlmacen');
            $table->foreign('IdCuenta')->references('IdCuentaAtencion')->on('FacturacionCuentasAtencion');
        });

        ListBarItem::insert([
            [
                'Texto' => 'Hoja Devoluciones',
                'Clave' => 'FarmHojaDevolucion',
                'IdListGrupo' => 800,
                'Indice' => 14,
                'KeyIcon' => 'HistoriaClinica',
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('FarmHojaDevoluciones');

        RolItem::whereHas('listBarItem', function ($query) {
            $query->where('Clave', 'FarmHojaDevolucion');
        })->delete();
        ListBarItem::where([
            'IdListGrupo' => 800,
            'Clave' => 'FarmHojaDevolucion',
        ])->delete();
    }
}
