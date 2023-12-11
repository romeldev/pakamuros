<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateInsertHl7MsgSp extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Stored procedure to insert HL7 messages into the database
        DB::statement("
            CREATE PROCEDURE HGJ_INSERT_MSG(
                @address VARCHAR(255),
                @app VARCHAR(255),
                @facility VARCHAR(255),
                @message VARCHAR(MAX)
            )
            AS
            BEGIN
                INSERT INTO hl7_interface (address, app, facility, message, created_at, updated_at)
                VALUES (@address, @app, @facility, @message, current_timestamp, current_timestamp)
            END
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Drop the stored procedure
        DB::statement("DROP PROCEDURE HGJ_INSERT_MSG");
    }
}
