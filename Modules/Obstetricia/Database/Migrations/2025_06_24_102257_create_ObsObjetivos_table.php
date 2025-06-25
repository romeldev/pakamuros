<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsObjetivosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsObjetivos', function (Blueprint $table) {
            $table->id('IdObjetivo');
            $table->foreignId('IdNota')->nullable();
            $table->string('EstadoGeneral')->nullable();
            $table->string('PielMucosas')->nullable();
            $table->string('Mamas')->nullable();
            $table->string('Abdomen')->nullable();
            $table->decimal('AlturaUterina', 8, 2)->nullable();  
            $table->foreignId('IdGradoEncajamiento')->nullable();
            $table->decimal('PF', 8, 2)->nullable();  
            $table->string('SPP')->nullable();
            $table->string('FCF')->nullable();
            $table->string('MF')->nullable();
            $table->string('TonoUterino')->nullable();
            $table->string('DU')->nullable();
            $table->string('GenitalesExternos')->nullable();
            $table->string('Vagina')->nullable();
            $table->string('Cervix')->nullable();
            $table->string('Tamaño')->nullable();
            $table->string('Posicion')->nullable();
            $table->string('Orificios')->nullable();
            $table->string('Consistencia')->nullable();
            $table->string('Dilatacion')->nullable();
            $table->string('Borramiento')->nullable();
            $table->string('AlturaP')->nullable();
            $table->string('MembranasO')->nullable();
            $table->string('VariedadP')->nullable();
            $table->string('PerdidaTM')->nullable();
            $table->string('PerdidaSV')->nullable();
            $table->string('ProlapsoCU')->nullable();   
            $table->foreignId('IdLiquido')->nullable();
            $table->string('Color')->nullable(); 
            $table->foreignId('IdOlor')->nullable();
            $table->foreignId('IdExtremidades')->nullable();
            $table->string('Edema')->nullable();  
            $table->string('Utero')->nullable();  
            $table->string('HeridaOperatoria')->nullable();  
            $table->string('Observaciones')->nullable();  
              $table->integer('CondicionMaterna')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ObsObjetivos');
    }
}
