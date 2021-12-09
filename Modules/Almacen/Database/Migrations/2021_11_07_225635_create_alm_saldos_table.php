<?php

use App\Models\Configuracion\SubModulo;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAlmSaldosTable extends Migration
{
    protected $mod_id;
    protected $sub_mod_key;

    public function __construct()
    {
        $this->mod_id = config('almacen.sisgalen.id_module');
        $this->sub_mod_key = config('almacen.sisgalen.sub_modules_keys.saldos');
    }
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_saldos', function (Blueprint $table) {
            $table->unsignedBigInteger('inventario_id');
            $table->string('TIPO_BIEN');
            $table->string('GRUPO_BIEN');
            $table->string('CLASE_BIEN');
            $table->string('FAMILIA_BIEN');
            $table->string('ITEM_BIEN');
            $table->float('cantidad');
            $table->float('precio');
            $table->float('total');
            $table->timestamps();

            $table->foreign('inventario_id')->references('id')->on('alm_inventarios');
        });

        DB::connection('sqlsrv')->statement('
        ALTER TABLE alm_saldos
        ADD CONSTRAINT PK_alm_saldos
        PRIMARY KEY (inventario_id, TIPO_BIEN, GRUPO_BIEN, CLASE_BIEN, FAMILIA_BIEN, ITEM_BIEN)
        ');

        DB::connection('sqlsrv_sigh')->table('ListBarItems')->insert(
            [
                'Texto'       => 'Saldos',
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
        Schema::dropIfExists('alm_saldos');
    }
}
