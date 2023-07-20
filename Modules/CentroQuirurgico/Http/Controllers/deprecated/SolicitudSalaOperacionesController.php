<?php

namespace Modules\CentroQuirurgico\Http\Controllers\deprecated;

use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Modules\CentroQuirurgico\Models\SolicitudSalaOperaciones;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SolicitudSalaOperacionesController extends Controller
{
    public function store(Request $request)
    {
        //dd($request->all());
        try {
            $maxIdOrden =  SolicitudSalaOperaciones::max('IdSolicitudSalaOperaciones');
            $request->merge([
                'IdSolicitudSalaOperaciones' => (int) $maxIdOrden + 1,
                //'IdSolicitudSalaOperaciones' => $maxIdOrden === null? 1 : (int) $maxIdOrden + 1,
                'FechaTentativa'             => date('d-m-Y', strtotime($request->FechaTentativa))
            ]);
            //Habilito la inserción de primary key
            DB::unprepared('SET IDENTITY_INSERT CQX_SolicitudesSalaOperaciones ON');
            $solicitud = SolicitudSalaOperaciones::create($request->all());
            //Deshabilito la inserción de primary key
            DB::unprepared('SET IDENTITY_INSERT CQX_SolicitudesSalaOperaciones OFF');
        } catch (Exception $th) {
            return ['status' => 500, 'message' => $th->getMessage()];
        }

        Auditoria::Registrar($request->IdEmpleado, 'CQX_SolicitudesSalaOperaciones', 'Registrar', $solicitud->IdSolicitudSalaOperaciones);
        return ['status' => 200, 'message' => 'Creado con exito'];
    }

}
