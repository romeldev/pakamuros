<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNroExamenToExamenesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('Examenes', function (Blueprint $table) {
            $table->unsignedInteger('NroExamen')->default(1)->after('IdOrdenLaboratorio');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Examenes', function (Blueprint $table) {
            $table->dropColumn('NroExamen');
        });
    }
}
