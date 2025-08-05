<?php

use App\Models\Authorization\RolItem;
use App\Models\Authorization\ListItem;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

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
            $table->unsignedInteger('IdPaciente');
            $table->unsignedInteger('IdAlmacenDestino');
            $table->dateTime('FechaDevolucion');
            $table->unsignedInteger('IdCuenta');
            $table->string('NroCama', 50)->nullable();
            $table->timestamps();

            $table->foreign('IdAlmacenOrigen')->references('IdAlmacen')->on('farmAlmacen');
            $table->foreign('IdAlmacenDestino')->references('IdAlmacen')->on('farmAlmacen');
            $table->foreign('IdCuenta')->references('IdCuentaAtencion')->on('FacturacionCuentasAtencion');
            $table->foreign('IdPaciente')->references('IdPaciente')->on('Pacientes');
        });

        ListItem::insert([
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
        RolItem::whereHas('item', function ($query) {
            $query->where('Clave', 'FarmHojaDevolucion');
        })->delete();
        ListItem::where([
            'IdListGrupo' => 800,
            'Clave' => 'FarmHojaDevolucion',
        ])->delete();
        Schema::connection('sigh')->dropIfExists('FarmHojaDevoluciones');
    }
}
