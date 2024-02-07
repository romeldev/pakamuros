<?php

namespace Modules\General\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\General\Models\TransactionDB;

class TransactionController extends Controller
{
    public function index(){
        $test = [];
        for ($i=0; $i < 100; $i++) {
            $test[] = new TransactionDB([
                'IdSession' => $i,
                'HostName' => 'localhost',
                'LoginName' => 'admin',
                'IdTransaction' => $i,
                'TransactionName' => 'Test',
                'TransactionBeginTime' => '2022-02-07 09:56:38',
                'IdDataBase' => $i,
                'DataBaseName' => 'TestDB',
                'QueryText' => 'SELECT * FROM Test'
            ]);
        }
        return $test;
    }

    public function destroy($id){
        DB::statement("kill $id");
        return response()->json('Transaction killed', 200);
    }
}
