<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RegisterSigaCredentials extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       /* DB::statement("
        USE master;
        EXEC master.dbo.sp_addlinkedserver @server = N'SIGASEVER', @srvproduct=N'SQLNCLI', @provider=N'SQLNCLI', @datasrc=N'".env('DB_HOST_SIGA')."';
        EXEC master.dbo.sp_addlinkedsrvlogin N'SIGASEVER', 'false', '".env('DB_USERNAME_SIGA')."', '".env('DB_USERNAME_SIGA')."', '".env('DB_PASSWORD_SIGA')."';
        USE SISJAEN;
        ");*/
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        /*DB::statement("
        USE master;
        EXEC master.dbo.sp_dropserver @server = N'SIGASEVER', @droplogins = 'droplogins';
        USE SISJAEN;
        ");*/
    }
}
