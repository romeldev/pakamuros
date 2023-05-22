<?php

namespace App\Http\Controllers\Mantenimiento;

use App\Http\Controllers\Controller;
use App\Models\Mantenimiento\ADetalleReglaConvenio;
use App\Models\Mantenimiento\ARC01;
use App\Models\Mantenimiento\MServicio;
use App\Models\Mantenimiento\ServicioConvenio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrestacionSisController extends Controller
{
    public function clonar(Request $request)
    {
        $new_codigo = '911';
        $old_codigo = '020';
        $descripcion = 'Instrucción de higiene oral y asesoria nutricional para el control de enfermedades dentales';
        $old_servicio =  MServicio::find($old_codigo);
        DB::beginTransaction();
        try {
            DB::unprepared('SET IDENTITY_INSERT OrdenesLaboratorio ON');
            $new_servicio = MServicio::create([
                'ser_IdServicio'     => $new_codigo,
                'ser_CodSer'         => $new_codigo,
                'ser_Descripcion'    => $descripcion,
                'ser_IdTipoServicio' => $old_servicio->ser_IdTipoServicio,
                'ser_Uci'            => $old_servicio->ser_Uci,
                'ser_Hosp'           => $old_servicio->ser_Hosp,
                'ser_IdEstado'       => $old_servicio->ser_IdEstado
            ]);
            DB::unprepared('SET IDENTITY_INSERT OrdenesLaboratorio OFF');
            foreach ($old_servicio->arcs01 as $key => $old_arc01) {
                DB::unprepared('SET IDENTITY_INSERT OrdenesLaboratorio ON');
                $new_arc01 = ARC01::create([
                    'rc01_IdRegla'      => $old_arc01->rc01_IdRegla,
                    'rc01_IdRM'      => $old_arc01->rc01_IdRM,
                    'rc01_IdServicio'      => $new_servicio->ser_IdServicio,
                    'rc01_IdComponente'      => $old_arc01->rc01_IdComponente,
                    'rc01_IdCondicion'      => $old_arc01->rc01_IdCondicion,
                    'rc01_IdSexo'      => $old_arc01->rc01_IdSexo,
                    'rc01_EdadMin'      => $old_arc01->rc01_EdadMin,
                    'rc01_IdTipoEdadMin'      => $old_arc01->rc01_IdTipoEdadMin,
                    'rc01_EdadMax'      => $old_arc01->rc01_EdadMax,
                    'rc01_IdTipoEdadMax'      => $old_arc01->rc01_IdTipoEdadMax,
                    'rc01_IdEstado'           => $old_arc01->rc01_IdEstado
                ]);
                DB::unprepared('SET IDENTITY_INSERT OrdenesLaboratorio OFF');
                $old_detallesreglasconvenio = ADetalleReglaConvenio::select('rcc_IdRCC', 'rcc_IdConvenio', 'rcc_IdRC', 'rcc_IdEstado')
                    ->join('a_serviciosconvenio', 'a_detallereglasconvenio.rcc_IdRCC', '=', 'a_serviciosconvenio.src_IdRCC')
                    ->where("a_serviciosconvenio.src_IdRegla", $old_arc01->rc01_IdRegla)
                    ->get();
                foreach ($old_detallesreglasconvenio as $key => $old_detallereglaconvenio) {
                    DB::unprepared('SET IDENTITY_INSERT OrdenesLaboratorio ON');
                    $new_detallereglaconvenio = ADetalleReglaConvenio::create([
                        'rcc_IdRCC' => $old_detallereglaconvenio->rcc_IdRCC,
                        'rcc_IdConvenio' => $old_detallereglaconvenio->rcc_IdConvenio,
                        'rcc_IdRC' => $old_detallereglaconvenio->rcc_IdRC,
                        'rcc_IdEstado' => $old_detallereglaconvenio->rcc_IdEstado,
                    ]);
                    DB::unprepared('SET IDENTITY_INSERT OrdenesLaboratorio OFF');
                    DB::unprepared('SET IDENTITY_INSERT OrdenesLaboratorio ON');
                    ServicioConvenio::create([
                        'src_IdRCC'   => $new_detallereglaconvenio->rcc_IdRCC,
                        'src_IdRegla'   => $new_arc01->rc01_IdRegla,
                        'src_IdEstado'
                    ]);
                    DB::unprepared('SET IDENTITY_INSERT OrdenesLaboratorio OFF');
                }
            }
        } catch (\Throwable $th) {
            DB::rollback();
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        DB::commit();
        return ['status' => 200, 'message' => "Servicio clonado con exito"];
    }
}
