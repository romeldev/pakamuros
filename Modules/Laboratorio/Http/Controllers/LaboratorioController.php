<?php

namespace Modules\Laboratorio\Http\Controllers;

use App\Models\Auditoria;
use App\Models\ExamenPlantilla;
use App\Models\Paciente;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;

class LaboratorioController extends Controller
{
    const nElementosPagina = 9;
    public function BuscarComprobantesPorNroSerie(Request $request)
    {
        $serie = $request->serie;
        $correlativo    = str_pad($request->nro_doc, 6, "0", STR_PAD_LEFT);
        //$correlativo = $request->nro_doc;
        $resultado = DB::connection("sqlsrv_sigh")->select("EXEC CajaComprobantePagoServiciosPorNroSerieNroDocumentoConexion ?,?", [$serie, $correlativo]);
        $resultado = collect($resultado);
        $groups = $resultado->groupBy('idOrdenPago');
        $comprobante = $groups->mapWithKeys(function ($group, $key) {
            $value = $group[0];
            $full_name = $value->ApellidoPaterno . " " . $value->ApellidoMaterno . " " . $value->PrimerNombre;
            $fecha = "";
            $paciente = null;
            $edad = null;
            $sexo = null;
            $DireccionDomicilio = null;
            if ($value->NroHistoriaClinica != null) {
                $paciente = Paciente::firstWhere('NroHistoriaClinica', $value->NroHistoriaClinica);
                $fecha = $paciente->FechaNacimiento;
                $edad = $paciente->EdadText;
                $full_name .= $paciente->SegundoNombre != null ? " $paciente->SegundoNombre" : '';
                $full_name .= $paciente->TercerNombre != null ? " $paciente->TercerNombre" : '';
                $fecha = Carbon::parse($fecha)->format('Y-m-d');
                $sexo = needle($paciente->TipoSexo)->Descripcion;
                $DireccionDomicilio = $paciente->DireccionDomicilio;
            }
            return [
                [
                    'idOrdenPago'        => $key, // $key is what we grouped by, it'll be constant by each  group of rows
                    'NroDocumento'       => strlen($value->DniPaciente) > 1 ? $value->DniPaciente : $value->RUC,
                    'IdPaciente'         => $value->IdPaciente ?? 0,
                    'NroHistoriaClinica' => $value->NroHistoriaClinica ?? 0,
                    'IdCuentaAtencion'   => $value->IdCuentaAtencion,
                    'IdAtencion'         => $value->IdCuentaAtencion,
                    'FechaNacimiento'    => $fecha,
                    'Edad'               => $edad,
                    'IdTipoSexo'         => $value->NroHistoriaClinica != null ? ($paciente->IdTipoSexo == 2 ? 0 : 1) : 1,
                    'Sexo'               => $sexo,
                    'serie'              => $value->NroSerie,
                    'nro_doc'            => $value->NroDocumento,
                    'IdTipoSeguro'       => 1,
                    'DireccionDomicilio' => $DireccionDomicilio,
                    'ApellidosNombres'   => $value->ApellidoPaterno != null ? $full_name : $value->RazonSocial,
                    'detalles'           => $group
                ]
            ];
        });
        return compact('comprobante');
    }
    public function ActivityInOrden(Request $request)
    {
        $id = $request->idOrden;
        $orden = DB::table('OrdenesLaboratorio')->where('IdOrdenLaboratorio', $id)->first();
        $created_date = Carbon::parse($orden->FechaCreacion)->subSeconds(5);
        $json_search = json_encode(['IdOrdenLaboratorio' => $id]);
        $json_search = str_replace(['{', '}'], '', $json_search);
        $examenes_id = DB::table('Examenes')->where('IdOrdenLaboratorio', $id)->pluck('IdExamen');


        $create_delete = Auditoria::selectRaw("Auditorias.* , 'C_D' AS Descripcion, 'one' AS pass")
            ->where('Tabla', 'Examenes')
            ->where('Accion', 'Registrar')
            ->where('Detalle', 'like', '%' . $json_search . '%')
            ->whereNotIn('IdReferencial', $examenes_id);


        $delete = Auditoria::selectRaw("Auditorias.* , 'D' AS Descripcion, 'two' AS pass")
            ->Where(function ($query) use ($json_search, $orden) {
                $query->where('Auditorias.Tabla', 'Examenes')
                    ->where('Accion','like', 'Eliminar%')
                    ->where('Auditorias.Detalle', 'like', '%' . $json_search . '%');
                    //->whereRaw("Auditorias.FechaCreacion >= DATEADD(MINUTE, -1, '$orden->FechaCreacion') ");
            });

        $data = Auditoria::select('Auditorias.*', 'exam.Descripcion', DB::raw("'three' AS pass"))
            ->join('Examenes AS exam', function (JoinClause $join) {
                $join->on('Auditorias.Tabla', '=', DB::raw("'" . 'Examenes' . "'"))
                    ->on('Auditorias.IdReferencial', '=', 'exam.IdExamen');
            })
            //->whereDate('Auditorias.FechaCreacion', '>=', DB::raw("DATEADD(MINUTE, -1, '$orden->FechaCreacion')"))
            //->whereRaw("Auditorias.FechaCreacion >= $created_date'")
            ->whereIn('IdReferencial', $examenes_id)
            ->union($delete)
            ->union($create_delete)
            ->orderBy('IdAuditoria', 'DESC')
            ->get();

        $data->append('abreviatura')->append('color')->append('full_name_user');
        $data = $data->filter(function ($item) use($created_date) {
            return $item->FechaCreacion >= $created_date;
        })->values();

        $data = $data->map(function ($item) {
            $descripcion = '';
            if ($item->Accion == 'Eliminar' || $item->Accion == 'Eliminar-job') {
                $json_dec = json_decode($item->Detalle);
                $descripcion =  isset($json_dec->Descripcion) ? $json_dec->Descripcion : '';
            } else {
                if ($item->Descripcion == 'C_D') {
                    $json_dec = json_decode($item->Detalle);
                    $descripcion =  ExamenPlantilla::find($json_dec->clave_e)->Descripcion;
                } else {
                    $descripcion = $item->Descripcion;
                }
            }
            return [
                'IdAuditoria'    => $item->IdAuditoria,
                'IdEmpleado'     => $item->IdEmpleado,
                'Tabla'          => $item->Tabla,
                'Accion'         => $item->Accion,
                'abreviatura'    => $item->abreviatura,
                'color'          => $item->color,
                'IdReferencial'  => $item->IdReferencial,
                'FechaCreacion'  => $item->fecha_creacion_text,
                'full_name_user' => $item->full_name_user,
                'Detalle'        => '',
                'Descripcion'    => $descripcion,
                'pass'           => $item->pass,
            ];
        });
        return compact('data');
    }

    public function lastEightWeekReport()
    {
        $registradas = DB::table("OrdenesLaboratorio AS OL")->select(
            DB::raw("COUNT(OL.FechaCreacion) AS Total,FORMAT(OL.FechaCreacion, 'dd/MM/yyyy') as Fecha,YEAR(OL.FechaCreacion) AS Ano ,MONTH(OL.FechaCreacion) AS NumMes,DATENAME(MONTH,OL.FechaCreacion) AS Mes,DATEPART( wk, OL.FechaCreacion) AS NumSemana, DATEPART(WEEKDAY,OL.FechaCreacion) AS NumDia, DATENAME(WEEKDAY,OL.FechaCreacion) AS Dia")
        )->whereRaw("OL.FechaCreacion >= DATEADD(WEEK, -8, GETDATE())")
            ->groupByRaw("FORMAT(OL.FechaCreacion, 'dd/MM/yyyy'), YEAR(OL.FechaCreacion), MONTH(OL.FechaCreacion), DATENAME(MONTH,OL.FechaCreacion),DATEPART( wk, OL.FechaCreacion),DATEPART(WEEKDAY,OL.FechaCreacion), DATENAME(WEEKDAY,OL.FechaCreacion)")
            ->orderByRaw("Ano,NumMes, NumSemana, NumDia")
            ->get();
        $completadas = DB::table("OrdenesLaboratorio AS OL")->select(
            DB::raw("COUNT(OL.FechaCreacion) AS Total,FORMAT(OL.FechaCreacion, 'dd/MM/yyyy') as Fecha,YEAR(OL.FechaCreacion) AS Ano ,MONTH(OL.FechaCreacion) AS NumMes,DATENAME(MONTH,OL.FechaCreacion) AS Mes,DATEPART( wk, OL.FechaCreacion) AS NumSemana, DATEPART(WEEKDAY,OL.FechaCreacion) AS NumDia, DATENAME(WEEKDAY,OL.FechaCreacion) AS Dia")
        )->whereRaw("OL.FechaCreacion >= DATEADD(WEEK, -8, GETDATE()) AND OL.Estado != 'Ingresado'")
            ->groupByRaw("FORMAT(OL.FechaCreacion, 'dd/MM/yyyy'), YEAR(OL.FechaCreacion), MONTH(OL.FechaCreacion), DATENAME(MONTH,OL.FechaCreacion),DATEPART( wk, OL.FechaCreacion),DATEPART(WEEKDAY,OL.FechaCreacion), DATENAME(WEEKDAY,OL.FechaCreacion)")
            ->orderByRaw("Ano,NumMes, NumSemana, NumDia")
            ->get();
        return ['status' => 200, 'msg' => 'OK', 'data' => compact('registradas', 'completadas')];
    }
    public function filtroAtencionesporPaciente(Request $request)
    {
        $tipoBusqueda = $request->tipo;
        $paramBusqueda = $request->parametro;
        $pageSize = $request->pagesize ?? self::nElementosPagina;


        $atenciones = DB::table("OrdenesLaboratorio as ol")
            ->select(
                'ol.IdPaciente',
                'ol.NroHistoriaClinica',
                'ol.NroDocumento',
                'ol.ApellidosNombres',
                'ol.DescripcionServicio AS Servicio',
                'ol.id_atencion as IdAtencion',
                DB::raw("ol.Estado"),
                DB::raw("CAST(ate.FechaApertura as date) AS Fecha")
            )
            ->LeftJoin(DB::raw("SIGH.dbo.FacturacionCuentasAtencion AS ate"), 'ate.IdCuentaAtencion','=','ol.id_atencion')
            ->groupByRaw("ol.IdPaciente,ol.NroHistoriaClinica,ol.NroDocumento,ol.
            ApellidosNombres,ol.DescripcionServicio,ol.id_atencion, ol.Estado, ate.FechaApertura")
            ->orderBy('ol.ApellidosNombres')
            ->orderBy('ate.FechaApertura', 'DESC');


        switch ($tipoBusqueda) {
            case 'ApeNom':
                $atenciones = $atenciones->where('ol.ApellidosNombres', 'like', "%$paramBusqueda%");
                break;
            case 'NroHistoriaClinica':
                $atenciones = $atenciones->where('ol.NroHistoriaClinica', '=', "$paramBusqueda");
                break;
            case 'IdAtencion':
                $atenciones = $atenciones->where('ol.id_atencion', '=', $paramBusqueda);
                break;
            default:
                $atenciones = $atenciones->where('NroDocumento', '=', $paramBusqueda);
                break;
        }
        // dd($atenciones->);
        $atenciones = $atenciones->paginate($pageSize);

        return ['status' => 200, 'message' => 'OK', 'resultado' => $atenciones ?? []];
    }



    public function generateImg()
    {
        $user_name = auth()->user()->FullName;
        // Crea una nueva imagen en blanco
        $im = imagecreate(1000, 1500);

        // Establece el color de fondo
        $fondo = imagecolorallocate($im, 255, 255, 255);

        // Establece el color del texto
        $texto = imagecolorallocate($im, 0, 0, 0);

        //repetor una misma palabra tres veces por fila y 40 por columna
        $user_name = str_repeat($user_name. "   ", 5);

        foreach (range(1, 100) as $value) {
            // Escribe el texto en la imagen
            imagestring($im, 5, 10, $value * 20, $user_name, $texto);
        }
        // Escribe el texto en la imagen
        //imagestring($im, 5, 10, 30, $user_name, $texto);

        //uuid name
        $uuid = Uuid::uuid4();
        $path = storage_path("app/watermark/$uuid.png");
        // Guarda la imagen en el servidor
        imagepng($im, $path);

        // Libera la memoria utilizada por la imagen
        imagedestroy($im);

        //delete after stream
        //return response()->file('watermark.png', ['Content-Type' => 'image/png'])->deleteFileAfterSend(true);
        return response()->stream(function () use($path){
            readfile($path);
        }, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'inline; filename="imagen.png"',
        ]);
    }
}
