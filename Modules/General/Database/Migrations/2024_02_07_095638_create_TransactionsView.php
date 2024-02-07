<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateTransactionsView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("CREATE VIEW TransactionsView AS
        SELECT trans.session_id AS IdSession, ESes.host_name AS HostName,login_name AS LoginName, trans.transaction_id AS IdTransaction,
                tas.name AS TransactionName,tas.transaction_begin_time AS TransactionBeginTime, tds.database_id AS IdDataBase, DBs.name AS DataBaseName,
                s.text AS QueryText
        FROM sys.dm_tran_active_transactions tas
        JOIN sys.dm_tran_session_transactions trans ON (trans.transaction_id=tas.transaction_id)
        LEFT OUTER JOIN sys.dm_tran_database_transactions tds ON (tas.transaction_id = tds.transaction_id )
        LEFT OUTER JOIN sys.databases AS DBs ON tds.database_id = DBs.database_id
        LEFT OUTER JOIN sys.dm_exec_sessions AS ESes ON trans.session_id = ESes.session_id
        INNER JOIN sys.dm_exec_requests r ON r.session_id = trans.session_id
        CROSS APPLY sys.dm_exec_sql_text(r.sql_handle) s;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("DROP VIEW TransactionsView");
    }
}
