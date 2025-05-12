<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxSetMaterialesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_SetMateriales', function (Blueprint $table) {
            $table->id('IdSetMateriales');
            $table->string('Nombre')->nullable();
            $table->string('Conteniddo')->nullable();


        });
        $this->seed();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_SetMateriales');
    }
    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT cqx_SetMateriales ON');
        DB::table('cqx_SetMateriales')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT cqx_SetMateriales OFF');
    }

    public function data()
    {
        return [
            [ 'IdSetMateriales' => 1, 'Nombre' => 'SET DE CESAREA Nº 1' ],
            [ 'IdSetMateriales' => 2, 'Nombre' => 'SET DE CESAREA Nº 2' ],
            [ 'IdSetMateriales' => 3, 'Nombre' => 'SET DE CESAREA Nº 3' ],
            [ 'IdSetMateriales' => 4, 'Nombre' => 'SET DE CESAREA Nº 4' ],
            [ 'IdSetMateriales' => 5, 'Nombre' => 'SET DE CESAREA Nº 5' ],
            [ 'IdSetMateriales' => 6, 'Nombre' => 'SET DE CESAREA Nº 6' ],
            [ 'IdSetMateriales' => 7, 'Nombre' => 'SET DE CESAREA Nº 7' ],
            [ 'IdSetMateriales' => 8, 'Nombre' => 'SET DE CESAREA Nº 8' ],
            [ 'IdSetMateriales' => 9, 'Nombre' => 'SET DE LEGRADO UTERINO Nº 1 PUERPERAL' ],
            [ 'IdSetMateriales' => 10, 'Nombre' => 'SET DE LEGRADO UTERINO Nº 3 PUERPERAL' ],
            [ 'IdSetMateriales' => 11, 'Nombre' => 'SET DE LEGRADO UTERINO Nº 7 PUERPERAL' ],
            [ 'IdSetMateriales' => 12, 'Nombre' => 'SET DE LEGRADO UTERINO Nº 6' ],
            [ 'IdSetMateriales' => 13, 'Nombre' => 'SET DE AMEU Nº 1' ],
            [ 'IdSetMateriales' => 14, 'Nombre' => 'SET DE AMEU Nº 2' ],
            [ 'IdSetMateriales' => 15, 'Nombre' => 'SET DE AMEU Nº 3' ],
            [ 'IdSetMateriales' => 16, 'Nombre' => 'SET DE AMEU Nº 4' ],
            [ 'IdSetMateriales' => 17, 'Nombre' => 'SET DE LEGRADO UTERINO Nº 2' ],
            [ 'IdSetMateriales' => 18, 'Nombre' => 'SET DE LEGRADO UTERINO Nº 4' ],
            [ 'IdSetMateriales' => 19, 'Nombre' => 'SET DE LEGRADO UTERINO Nº 5' ],
            [ 'IdSetMateriales' => 20, 'Nombre' => 'SET DE CONO FRIO Nº 1' ],
            [ 'IdSetMateriales' => 21, 'Nombre' => 'SET DE CONO FRIO Nº 2' ],
            [ 'IdSetMateriales' => 22, 'Nombre' => 'SET DE CONO FRIO Nº 3' ],
            [ 'IdSetMateriales' => 23, 'Nombre' => 'SET DE ANTICONCEPCION QUIRURGICA VOLUNTARIA (AQV) Nº 1' ],
            [ 'IdSetMateriales' => 24, 'Nombre' => 'SET DE  ANTICONCEPCION QUIRURGICA VOLUNTARIA (AQV) Nº 2' ],
            [ 'IdSetMateriales' => 25, 'Nombre' => 'SET DE HISTERECTOMIA VAGINAL' ],
            [ 'IdSetMateriales' => 26, 'Nombre' => 'SET DE HISTERECTOMIA ABDOMINAL Nº 1' ],
            [ 'IdSetMateriales' => 27, 'Nombre' => 'SET DE HISTERECTOMIA ABDOMINAL Nº 2' ],
            [ 'IdSetMateriales' => 28, 'Nombre' => 'SET DE APENDICE N° 1' ],
            [ 'IdSetMateriales' => 29, 'Nombre' => 'SET DE APENDICE N° 2' ],
            [ 'IdSetMateriales' => 30, 'Nombre' => 'SET DE APENDICE N° 3' ],
            [ 'IdSetMateriales' => 31, 'Nombre' => 'SET DE APENDICE PEDIATRICO' ],
            [ 'IdSetMateriales' => 32, 'Nombre' => 'SET DE HERNIA PEDIATRICO Nº 1' ],
            [ 'IdSetMateriales' => 33, 'Nombre' => 'SET DE HERNIA PEDIATRICO Nº 2' ],
            [ 'IdSetMateriales' => 34, 'Nombre' => 'SET DE HERNIA ADULTO Nº 1' ],
            [ 'IdSetMateriales' => 35, 'Nombre' => 'SET DE HERNIA ADULTO Nº 2' ],
            [ 'IdSetMateriales' => 36, 'Nombre' => 'SET DE HERNIA ADULTO Nº 3' ],

          
            
        ];
    }
}
