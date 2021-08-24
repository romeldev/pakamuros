<?php

namespace Modules\Oxigeno\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\CartaGarantiaRequest;
use App\Models\Auditoria;
use App\Models\Oxigeno\CartaGarantia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartaGarantiaController extends Controller
{
    public function store(CartaGarantiaRequest $request)
    {
        try
        {
            DB::beginTransaction();
            $carta = new CartaGarantia();
            $carta->fill($request->toArray());
            $carta->save();

            Auditoria::Registrar($request->IdEmpleado, $carta->getTable(), "Registrar", $carta->id);
            DB::commit();
            return ['status' => 200, 'message' => 'Carta registrada satisfactoriamente', 'output' => $carta];
        } catch (\Exception $e)
        {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }
}
