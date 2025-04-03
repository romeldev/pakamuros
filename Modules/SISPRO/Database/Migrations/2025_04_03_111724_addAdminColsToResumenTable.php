<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddAdminColsToResumenTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->table('resumenes', function (Blueprint $table) {
            if (!Schema::connection('sispro')->hasColumn('resumenes', 'CantTRA')) {
                $table->string('CantTRA')->default(0);
            }
            if (!Schema::connection('sispro')->hasColumn('resumenes', 'CantVIA')) {
                $table->string('CantVIA')->default(0);
            }
            if (!Schema::connection('sispro')->hasColumn('resumenes', 'CantOTRG')) {
                $table->string('CantOTRG')->default(0);
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->table('resumenes', function (Blueprint $table) {
            if (Schema::connection('sispro')->hasColumn('resumenes', 'CantTRA')) {
                $table->dropColumn('CantTRA');
            }
            if (Schema::connection('sispro')->hasColumn('resumenes', 'CantVIA')) {
                $table->dropColumn('CantVIA');
            }
            if (Schema::connection('sispro')->hasColumn('resumenes', 'CantOTRG')) {
                $table->dropColumn('CantOTRG');
            }
        });
    }
}
