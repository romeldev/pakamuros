<?php

namespace Modules\Epidemio\Http\Controllers;

use Illuminate\Routing\Controller;
use App\SIGH\Models\Common\Atencion;
use Illuminate\Validation\ValidationException;
use Modules\Epidemio\Events\SaveDiabetesEvent;
use Modules\Epidemio\Http\Requests\Diabetes\CaptacionRequest;
use Modules\Epidemio\Http\Requests\Diabetes\ComorbilidadRequest;
use Modules\Epidemio\Http\Requests\Diabetes\ComplicacionRequest;
use Modules\Epidemio\Http\Requests\Diabetes\DatosAdicionalesRequest;
use Modules\Epidemio\Http\Requests\Diabetes\LaboratorioRequest;
use Modules\Epidemio\Http\Requests\Diabetes\SeguimientoRequest;
use Modules\Epidemio\Http\Requests\Diabetes\TratamientoRequest;
use Modules\Epidemio\Http\Resources\Diabetes\AtencionShowResource;
use Modules\Epidemio\Http\Resources\Diabetes\CaptacionShowResource;
use Modules\Epidemio\Http\Resources\Diabetes\ComorbilidadShowResource;
use Modules\Epidemio\Http\Resources\Diabetes\ComplicacionShowResource;
use Modules\Epidemio\Http\Resources\Diabetes\DatosAdicionalesShowResource;
use Modules\Epidemio\Http\Resources\Diabetes\DiabetesListResource;
use Modules\Epidemio\Http\Resources\Diabetes\DiabetesShowResource;
use Modules\Epidemio\Http\Resources\Diabetes\LaboratorioShowResource;
use Modules\Epidemio\Http\Resources\Diabetes\SeguimientoShowResource;
use Modules\Epidemio\Http\Resources\Diabetes\TratamientoShowResource;
use Modules\Epidemio\Models\Diabetes\Seguimiento;
use Modules\Epidemio\Models\EpiCuentaAtencion;
use App\Classes\MPDFClass;
use App\Exports\CitasSolicitadasExport;
use App\Models\Servicio;
use App\User;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Exports\CitasSolicitadasCallCenterExport;



class DiabetesController extends Controller
{
    public function index()
    {
        $records = $this->getData(request())->paginate();
        return DiabetesListResource::collection($records);
    }

    public function show(Seguimiento $diabetes)
    {
        $diabetes->load([
            'Atencion.Cuenta.Estado',
            'Captacion',
            'Laboratorio',
            'Comorbilidad',
            'Complicacion',
            'Tratamiento',
        ]);

        return response()->json(DiabetesShowResource::make($diabetes));
    }

    public function atencion(EpiCuentaAtencion $cuenta)
    {
        if ($cuenta->SeguimientoDiabetes->IdSeguimiento) {
            throw ValidationException::withMessages([
                'IdCuentaAtencion' => ['Esta cuenta ya tiene un seguimiento registrado'],
            ]);
        } else {
            $cuenta->load([
                'Atencion.RecetasServ',
                'Atencion.AtencionCe',
                'Atencion.MedicoIngreso.Empleado',
                'EpiPaciente.CePorDiabetes12Meses',
                'EpiPaciente.HospPorDiabetes12Meses',
            ]);

            return response()->json(AtencionShowResource::make($cuenta));
        }
    }

    public function destroy(Seguimiento $diabetes)
    {
        if ($diabetes->Enviado) {
            throw new \Exception('No se puede eliminar un registro enviado');
        }
        $event = new SaveDiabetesEvent($diabetes, 'D');
        $diabetes->Captacion->delete();
        $diabetes->Laboratorio->delete();
        $diabetes->Comorbilidad->delete();
        $diabetes->Complicacion->delete();
        $diabetes->Tratamiento->delete();
        $diabetes->DatosAdicionales->delete();
        $diabetes->delete();

        event($event);
        return response()->json(['message' => 'Registro eliminado']);
    }

    public function getData($request)
    {
        $query = Seguimiento::with([
            'Captacion',
            'Laboratorio',
            'Comorbilidad',
            'Complicacion',
            'Tratamiento',
        ]);

        isset($request->fechaInicio) && $query->whereDate('created_at', '>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('created_at', '<=', $request->fechaFin);
        $query->orderBy('created_at', 'desc');

        return $query;
    }

    public function seguimiento(SeguimientoRequest $request, EpiCuentaAtencion $cuenta)
    {
        $request->merge(['IdCuentaAtencion' => $cuenta->IdCuentaAtencion]);
        $record = $cuenta->seguimientoDiabetes->saveData($request);
        event(new SaveDiabetesEvent($cuenta->seguimientoDiabetes, 'U'));
        return response(SeguimientoShowResource::make($record));
    }

    public function captacion(CaptacionRequest $request, EpiCuentaAtencion $cuenta)
    {
        $record = $cuenta->seguimientoDiabetes->captacion->saveData($request);
        event(new SaveDiabetesEvent($cuenta->seguimientoDiabetes, 'U'));
        return response(CaptacionShowResource::make($record));
    }

    public function laboratorio(LaboratorioRequest $request, EpiCuentaAtencion $cuenta)
    {
        $record = $cuenta->seguimientoDiabetes->laboratorio->saveData($request);
        event(new SaveDiabetesEvent($cuenta->seguimientoDiabetes, 'U'));
        return response(LaboratorioShowResource::make($record));
    }

    public function comorbilidad(ComorbilidadRequest $request, EpiCuentaAtencion $cuenta)
    {
        $record = $cuenta->seguimientoDiabetes->comorbilidad->saveData($request);
        event(new SaveDiabetesEvent($cuenta->seguimientoDiabetes, 'U'));
        return response(ComorbilidadShowResource::make($record));
    }

    public function complicacion(ComplicacionRequest $request, EpiCuentaAtencion $cuenta)
    {
        $record = $cuenta->seguimientoDiabetes->complicacion->saveData($request);
        event(new SaveDiabetesEvent($cuenta->seguimientoDiabetes, 'U'));
        return response(ComplicacionShowResource::make($record));
    }

    public function tratamiento(TratamientoRequest $request, EpiCuentaAtencion $cuenta)
    {
        $record = $cuenta->seguimientoDiabetes->tratamiento->saveData($request);
        event(new SaveDiabetesEvent($cuenta->seguimientoDiabetes, 'U'));
        return response(TratamientoShowResource::make($record));
    }

    public function datosAdicionales(DatosAdicionalesRequest $request, EpiCuentaAtencion $cuenta)
    {
        $record = $cuenta->seguimientoDiabetes->datosAdicionales->saveData($request);
        event(new SaveDiabetesEvent($cuenta->seguimientoDiabetes, 'U'));
        return response(DatosAdicionalesShowResource::make($record));
    }

    public function send(EpiCuentaAtencion $cuenta)
    {
        // return $cuenta->seguimientoDiabetes->send();
        $record = $cuenta->seguimientoDiabetes->send();
        event(new SaveDiabetesEvent($cuenta->seguimientoDiabetes, 'U'));
        return response(DiabetesListResource::make($record));
    }

    //se agrego
    public function records(Request $request)
    {
        $records = $this->getRecords($request->all());

        return $records->paginate($request->per_page);
    }

    public function filters(Request $request)
    {
        $meta = [];
        $meta['servicios'] = Servicio::OrderBy('Nombre')->DisplaySelect();
        $meta['medicos'] = User::whereHas('medico')->DisplaySelect();
        return response()->json($meta);
    }


    public function donwload(Request $request, $type)
    {
        ini_set('pcre.backtrack_limit', "100000000");
        set_time_limit(0);
        $filters = $request->all();
        $filters['type'] = $type;
        $query =  $this->getRecords($filters);
        // dd($query->toSql());
        $fechaMenor = $request->fechaMenor;
        $fechaMayor = $request->fechaMayor;
        $usuarioGenera = "Generado por: " . Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno;

        switch ($type) {
            case 'pdf':
                $records = $query->get();
                $pdf = new MPDFClass([
                    'margin_top' => 10,
                    'margin_bottom' => 10,
                    // 'margin_left' => 0,
                    // 'margin_right' => 0,
                ]);
                
                // Configura el pie de página
              //  $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . $usuarioGenera . '|Página {PAGENO} de {nbpg}');
                
                $records = collect($records);
                $pdf->loadView('pdf.epidemio.seguimiento', compact('records'));
                return $pdf->stream(date('Y-m-d', strtotime($fechaMenor)) . " - " . date('Y-m-d', strtotime($fechaMayor)) . '.pdf');
                break;
    
            default:
                $records = $query->get();
                return Excel::download(new CitasSolicitadasExport(collect($records), $type), "CITAS-SOLICITADAS.xlsx");
                break;
        }
    }

    private function getRecords(array $request)
    {
        $date_start = $request['date_start'];
        $date_end = $request['date_end'];
        $date_btw = isset($date_start) && isset($date_end);
        $time_start = $request['time_start'];
        $time_end = $request['time_end'];
        $columns = [
            // DB::raw("CONVERT(DATE,c.Fecha,105) AS Fecha"),
            DB::raw("CONVERT(varchar, d.created_at, 105) AS Fecha"),
            DB::raw("CONVERT(varchar, d.updated_at, 105) AS FechaActualizacion"),
            DB::raw("DAY(p.FechaNacimiento) AS DiaNacimiento"),
            DB::raw("MONTH(p.FechaNacimiento) AS MesNacimiento"),
            DB::raw("YEAR(p.FechaNacimiento) AS AnoNacimiento"),
            DB::raw("DATEDIFF(year, p.FechaNacimiento, GETDATE()) - 
            CASE 
                WHEN MONTH(p.FechaNacimiento) > MONTH(GETDATE()) OR 
                     (MONTH(p.FechaNacimiento) = MONTH(GETDATE()) AND DAY(p.FechaNacimiento) > DAY(GETDATE())) 
                THEN 1 
                ELSE 0 
            END AS Edad"),
         
            "at.IdCuentaAtencion",
            "p.NroHistoriaClinica",
            "p.ApellidoPaterno",
            "p.ApellidoMaterno",
            "p.PrimerNombre",
            "p.SegundoNombre",
            "p.NroDocumento",
            "p.Telefono",
            "d.IdCuentaAtencion",
            "d.EsControl",
            "d.EESS",
            "p.FechaNacimiento",
            "ts.Descripcion",
            "p.NroDocumento",
            "td.Descripcion AS NombreDoc",
            "tg.Descripcion AS GradoI",
            "et.desetni",
            "ti.Lengua",
            "pa.Nombre AS NombrePais",
            "di.nombre AS NombreDis",
            "pr.Nombre AS NombreProv",
            "dep.Nombre AS NombreDep",
            "pais.Nombre AS PaisDom",
            "distr.Nombre AS DistritoDom",
            "provD.Nombre AS ProvinciaDom",
            "depD.Nombre AS DepartamentoDom",
            "p.DireccionDomicilio",
            "p.Telefono",
            "dts.Descripcion AS TipoSeguro",
            "ec.Descripcion AS NombreEstCaso",
            "dc.FechaCaptacion",
            "dc.TiempoEnfAnios",
            "diabtip.Descripcion AS TipoDiab",
            "dc.Peso",
            "dc.Talla",
            "dc.PerimetroCintura",
            "dc.NroConsultas",
            "dc.NroHospi",
            "dl.Glicemia", "dl.GlicemiaPostPrandial","dl.TTG","dl.HemoGlicolisada","dl.Microalbuminuria","dl.Proteinuria","dl.ColesterolLDL","dl.ColesterolTotal","dl.Trigliceridos",
            "dl.ColesterolHDL","dl.CreatininaSerica",
            "ec.Descripcion AS estadosCasos",
            "dcom.HipertensionArt", "dcom.Obesidad","dcom.Dislipidemia","dcom.Anemia","dcom.HigadoGraso","dcom.EnfTiroidea", "dcom.Tuberculosis",
            "dcom.Tabaquismo", "dcom.Cancer", "dcom.OtraComorbilidad",
            "dcomp.Evaluado", "dcomp.NoProliferativa","dcomp.Proliferativa","dcomp.SinAmputacion","dcomp.ConAmputacion","dcomp.Hipoglicemia",
            "dcomp.Nefropatia","dcomp.EnfIsquemica","dcomp.EnfCerebroVascular","dcomp.EnfArterial",
            "dt.TratamientoNoMed","dt.Metformina","dt.Sulfolinurea","dt.InhibidoresDPP4","dt.InsulinaHuman","dt.InsulinaAnalogas","dt.Glitazonas",
            "dt.Glifozinas","dt.Agonistas","dt.OtroTratamiento","dt.TiempoAnios","dt.TiempoMeses","dt.Educacion"

        ];
       
        $query = DB::table("DiabetesSeguimientos as d")
            ->select($columns)
            ->join("DiabetesCaptacion as dc", "dc.IdSeguimiento", "=", "d.IdSeguimiento")
            ->join("SIGH.dbo.Atenciones as at", "at.IdCuentaAtencion", "=", "d.IdCuentaAtencion")
            ->join("DiabetesLab as dl", "dl.IdSeguimiento", "=", "d.IdSeguimiento")
            ->join("DiabetesComorbilidades as dcom", "dcom.IdSeguimiento", "=", "d.IdSeguimiento")
            ->join("DiabetesComplicaciones as dcomp", "dcomp.IdSeguimiento", "=", "d.IdSeguimiento")
            ->join("DiabetesTratamientos as dt", "dt.IdSeguimiento", "=", "d.IdSeguimiento")
            ->join("SIGH.dbo.Pacientes as p", "p.IdPaciente", "=", "d.IdPaciente")
            ->join("SIGH.dbo.TiposSexo as ts", "ts.IdTipoSexo", "=", "p.IdTipoSexo")
            ->join("SIGH.dbo.TiposDocIdentidad as td", "td.IdDocIdentidad", "=", "p.IdDocIdentidad")
            ->join("SIGH.dbo.TiposGradoInstruccion as tg", "tg.IdGradoInstruccion", "=", "p.IdGradoInstruccion")
            ->join("SIGH.dbo.HIS_tabetnia as et", "et.codetni", "=", "p.IdEtnia")
            ->join("SIGH.dbo.TiposIdiomas as ti", "ti.IdIdioma", "=", "p.IdIdioma")
            ->join("SIGH.dbo.Paises as pa", "pa.IdPais", "=", "p.IdPaisNacimiento")
            ->join("SIGH.dbo.Distritos as di", "di.IdDistrito", "=", "p.IdDistritoNacimiento")
            ->join("SIGH.dbo.Provincias as pr", "pr.IdProvincia", "=", "di.IdProvincia")
            ->join("SIGH.dbo.Departamentos as dep", "dep.IdDepartamento", "=", "pr.IdDepartamento")
            ->join("SIGH.dbo.Paises as pais", "pais.IdPais", "=", "p.IdPaisDomicilio")
            ->join("SIGH.dbo.Distritos as distr", "distr.IdDistrito", "=", "p.IdDistritoDomicilio")
            ->join("SIGH.dbo.Provincias as provD", "provD.IdProvincia", "=", "distr.IdProvincia")
            ->join("SIGH.dbo.Departamentos as depD", "depD.IdDepartamento", "=", "provD.IdDepartamento")
            ->join("DiabetesTiposSeguros as dts", "dts.IdTipoSeguro", "=", "d.IdTipoSeguro")
            ->join("DiabetesEstadosCasos as ec", "ec.IdEstadoCaso", "=", "dl.IdEstadoCaso")
            ->join("DiabetesTipos as diabtip", "diabtip.IdTipoDiabetes", "=", "dc.IdTipoDiabetes")


            ->orderByRaw("d.created_at,d.updated_at");
            

            // dd($date_btw, $date_start, $date_end);
        isset($date_start) && !$date_btw && $query->whereRaw("(CAST(d.created_at as date) >= '$date_end')");
        isset($date_end) && !$date_btw && $query->whereRaw("(CAST(d.updated_at as date) <= '$date_end')");
        $date_btw && $query->whereRaw("(CAST(d.created_at as date) BETWEEN '$date_start' AND '$date_end')");

        $query->when($request['BuscarPor'] == 'NroCuenta' && !empty($request['BuscarTexto']), function($query) use ($request) {
                $query->where('at.IdCuentaAtencion', $request['BuscarTexto']);
        });
        $query->when($request['BuscarPor'] == 'NumeroHistoria' && !empty($request['BuscarTexto']), function($query) use ($request) {
            $query->where('p.NroDocumento', $request['BuscarTexto']);
        });
    
        $query->when($request['BuscarPor'] == 'NumeroArchivo' && !empty($request['BuscarTexto']), function($query) use ($request) {
                $query->where('p.NroHistoriaClinica', $request['BuscarTexto']);
        
        });
        $query->when($request['BuscarPor'] == 'ApellidosNombres' && !empty($request['BuscarTexto']), function($query) use ($request) {
            $name = str_replace(' ', '', trim($request['BuscarTexto']));
                $query->whereRaw("RTRIM(CONCAT(p.ApellidoPaterno, p.ApellidoMaterno, p.PrimerNombre, p.SegundoNombre)) like '%$name%'");
         
        });
        return $query;
    }
    
}
