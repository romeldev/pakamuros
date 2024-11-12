<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateFailedAtInFailedJobsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('failed_jobs', function (Blueprint $table) {
            if(Schema::hasColumn('failed_jobs', 'failed_at')) {
                $table->dropColumn('failed_at');
            }
        });

        Schema::table('failed_jobs', function (Blueprint $table) {
            if(!Schema::hasColumn('failed_jobs', 'failed_at')) {
                $table->timestamp('failed_at', 7)->useCurrent();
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

        Schema::table('failed_jobs', function (Blueprint $table) {
            if(Schema::hasColumn('failed_jobs', 'failed_at')) {
                $table->dropColumn('failed_at');
            }
        });

        Schema::table('failed_jobs', function (Blueprint $table) {
            if(!Schema::hasColumn('failed_jobs', 'failed_at')) {
                $table->timestamp('failed_at')->useCurrent();
            }
        });
    }
}
