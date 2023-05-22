<?php

use App\Models\Configuracion\SubModulo;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Almacen\Models\Inventario;

class CreateAlmInventariosTable extends Migration
{
    protected $mod_id;
    protected $sub_mod_key;

    public function __construct()
    {
        $this->mod_id = config('almacen.sisgalen.id_module');
        $this->sub_mod_key = config('almacen.sisgalen.sub_modules_keys.inventario');
    }
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_inventarios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('almacen_id');
            $table->integer('numero_inventario');
            $table->dateTime('fecha_cierre',0)->nullable();
            $table->dateTime('fecha_creacion',0)->useCurrent();
            $table->dateTime('fecha_modificacion',0)->useCurrent();
            $table->unsignedBigInteger('estado_inventario_id')->default(1);
            $table->unsignedBigInteger('empleado_id');

            $table->foreign('almacen_id')->references('id')->on('alm_almacenes');
            $table->foreign('estado_inventario_id')->references('id')->on('alm_estados_inventario');
        });


        DB::connection('sqlsrv_sigh')->table('ListBarItems')->insert(
            [
                'Texto'       => 'Inventario',
                'Clave'       => $this->sub_mod_key,
                'IdListGrupo' => $this->mod_id,
                'Indice'      =>  1,
                'KeyIcon'     => 'HistoriaClinica'
            ]
        );

        Inventario::create([
            'almacen_id'           => 1,
            'numero_inventario'    => 0,
            'estado_inventario_id' => 3,
            'fecha_cierre'         => date("d-m-Y H:i:s"),
            'empleado_id'          => 738,
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        SubModulo::deleteSubModulo($this->sub_mod_key);
        Schema::dropIfExists('alm_inventarios');
    }
}
