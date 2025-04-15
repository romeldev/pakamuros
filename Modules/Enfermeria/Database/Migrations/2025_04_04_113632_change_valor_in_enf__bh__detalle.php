<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeValorInEnfBhDetalle extends Migration
{

    public function up()
    {
        Schema::table('EnfBhDetalle', function (Blueprint $table) {
            $table->decimal('Valor', 9, 3)->change();
        });
    }

    public function down()
    {
        Schema::table('EnfBhDetalle', function (Blueprint $table) {
            $table->decimal('Valor', 8, 2)->change();
        });
    }
}
