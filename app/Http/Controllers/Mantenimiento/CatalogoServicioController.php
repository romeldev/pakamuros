<?php

namespace App\Http\Controllers\Mantenimiento;

use App\Http\Controllers\Controller;
use App\Imports\Mantenimiento\CatalogoServicios;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class CatalogoServicioController extends Controller
{
    public function uploadCsv(Request $request)
    {
        //DB::connection('sqlsrv_sigh')->update('exec FactCatalogoServiciosPtosAgregar 22,2819,1');
        $rules = array(
            'file' => 'required',
        );
        $validator = Validator::make($request->all(), $rules);
        // process the form
        if ($validator->fails()) {
            return $this->sendFailedLoadResponse();
        } else {
            try {
                Excel::import(new CatalogoServicios,$request->file('file'));
            } catch (\Exception $e) {
                return ['status' => 500, 'message' => $e->getMessage()];
            }
        }
        return ['status' => 200, 'message' => 'Sincronizados con exito'];
    }
    /**
     * Get the failed file load.
     *
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function sendFailedLoadResponse()
    {
        throw ValidationException::withMessages([
            'file' => [trans('validation.file')],
        ]);
    }
}
