<?php

use App\Models\Configuracion\Modulo;
use App\Models\Configuracion\SubModulo;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAlmAlmacenesTable extends Migration
{
    protected $mod_id;
    protected $mod_key;
    protected $sub_mod_key;

    public function __construct()
    {
        $this->mod_id = config('almacen.sisgalen.id_module');
        $this->mod_key = config('almacen.sisgalen.key');
        $this->sub_mod_key = config('almacen.sisgalen.sub_modules_keys.almacen');
    }
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_almacenes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->boolean('estado')->default(true);
            $table->unsignedBigInteger('centro_costo_id');
            $table->unsignedBigInteger('empleado_id');
            $table->dateTime('fecha_reg', 0)->useCurrent();
            $table->dateTime('fecha_act')->nullable();

            $table->foreign('centro_costo_id')->references('id')->on('alm_centros_costo');
        });

        DB::table('alm_almacenes')->insert(
            [
                'nombre'          => 'NINGUNO',
                'centro_costo_id' => 1,
                'estado'          => false,
                'empleado_id'     => 738
            ]
        );

        DB::connection('sqlsrv_sigh')->table('ListBarGrupos')->insertGetId(
            [
                'IdListGrupo' =>  $this->mod_id,
                'Texto'       => 'Almacen',
                'Clave'       => $this->mod_key,
                'Indice'      => 31
            ]
        );
        DB::connection('sqlsrv_sigh')->table('ListBarItems')->insert(
            [
                'Texto'       => 'Almacen',
                'Clave'       => $this->sub_mod_key,
                'IdListGrupo' => $this->mod_id,
                'Indice'      =>  1,
                'KeyIcon'     => 'HistoriaClinica'
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        SubModulo::deleteSubModulo($this->sub_mod_key);
        Modulo::deleteModulo($this->mod_id);

        Schema::dropIfExists('alm_almacenes');
    }
}
