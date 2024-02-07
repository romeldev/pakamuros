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
        return TransactionDB::all();
    }

    public function destroy($id){
        DB::statement("kill $id");
        return response()->json('Transaction killed', 200);
    }
}
