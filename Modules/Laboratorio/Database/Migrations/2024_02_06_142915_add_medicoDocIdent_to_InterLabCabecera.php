<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddMedicoDocIdentToInterLabCabecera extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('InterLabCabecera', function (Blueprint $table) {
            $table->string('medicoDocIdent', 20)->nullable()->after('medicoDNI');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('InterLabCabecera', function (Blueprint $table) {
            $table->dropColumn('medicoDocIdent');
        });
    }
}
