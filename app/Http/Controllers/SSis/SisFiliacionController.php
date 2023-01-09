<?php

namespace App\Http\Controllers\SSis;

use App\Http\Controllers\Controller;
use App\Http\Requests\SisGalenPlus\SisFiliacionStoreRequest;
use App\Models\Sis\HGJMantenimientoSisFiliacion;
use App\Models\SisFiliacion;
use Carbon\Carbon;
use Exception;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SisFiliacionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('sisGalenPlus.index');
    }

    public function comboTipoFormatoSIS()
    {
        try {
            //$tiposFormatoSIS = SisFiliacion::tipoFormatoSIS();
            $tiposFormatoSIS = collect([
                (object)["lot_IdTablaSiasis" => "E", "com_Descripcion" => "Contributivo", "tfrm_Descripcion" => "Convenio"],
                (object)["lot_IdTablaSiasis" => "6", "com_Descripcion" => "No Asegurado SIS", "tfrm_Descripcion" => "Escolar Con Otro Seguro"],
                (object)["lot_IdTablaSiasis" => "6", "com_Descripcion" => "No Asegurado SIS", "tfrm_Descripcion" => "Escolar No Minedu"],
                (object)["lot_IdTablaSiasis" => "6", "com_Descripcion" => "No Asegurado SIS", "tfrm_Descripcion" => "Escolar Piloto"],
                (object)["lot_IdTablaSiasis" => "6", "com_Descripcion" => "No Asegurado SIS", "tfrm_Descripcion" => "Filiación"],
                (object)["lot_IdTablaSiasis" => "A", "com_Descripcion" => "Semi-Subsidiado", "tfrm_Descripcion" => "Afiliación AUS"],
                (object)["lot_IdTablaSiasis" => "1", "com_Descripcion" => "Semi-Subsidiado", "tfrm_Descripcion" => "Afiliación AUS"],
                (object)["lot_IdTablaSiasis" => "8", "com_Descripcion" => "Semi-Subsidiado", "tfrm_Descripcion" => "Afiliación Temporal"],
                (object)["lot_IdTablaSiasis" => "7", "com_Descripcion" => "Subsidiado", "tfrm_Descripcion" => "Afiliación AUS"],
                (object)["lot_IdTablaSiasis" => "3", "com_Descripcion" => "Subsidiado", "tfrm_Descripcion" => "Afiliación AUS Mod. Anterior"],
                (object)["lot_IdTablaSiasis" => "4", "com_Descripcion" => "Subsidiado", "tfrm_Descripcion" => "Afiliación LPIS"],
                (object)["lot_IdTablaSiasis" => "8", "com_Descripcion" => "Subsidiado", "tfrm_Descripcion" => "Afiliacion Temporal"],
                (object)["lot_IdTablaSiasis" => "2", "com_Descripcion" => "Subsidiado", "tfrm_Descripcion" => "Inscripción"],
                (object)["lot_IdTablaSiasis" => "8", "com_Descripcion" => "Subsidiado", "tfrm_Descripcion" => "Inscripcion AUS"],
            ]);
            foreach ($tiposFormatoSIS as $tipoFormatoSIS) {
                $tipoFormatoSIS->id = $tipoFormatoSIS->lot_IdTablaSiasis;
                $tipoFormatoSIS->value = $tipoFormatoSIS->lot_IdTablaSiasis . " = " . $tipoFormatoSIS->tfrm_Descripcion . " (" . $tipoFormatoSIS->com_Descripcion . ")";
            }
            return ['status' => 200, 'message' => 'OK', 'data' => $tiposFormatoSIS];
        } catch (Exception $e) {
            return ['status' => 500, 'message' => $e->getMessage()];
        }

    }

    public function buscarNroDocumento(Request $request)
    {
        $docType = $request->docType;
        $nroDoc = $request->nroDoc;

        try {
            if ($asegurado = SisFiliacion::buscarAseguradosDocIdent($docType, $nroDoc)) {
                $rpta = ['status' => 200, 'message' => 'OK', 'asegurado' => $asegurado];
                return $rpta;
            } else {
                return ['status' => 200, 'message' => 'Asegurado no encontrado en SIS'];
            }
        } catch (Exception $e) {
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }

    public function buscarNroContrato(Request $request)
    {
        $disa = $request->disa;
        $codTabla = $request->codTabla;
        $tipoFormato = $request->tipoFormato;
        $nroContrato = $request->nroContrato;
        $correlativo = $request->correlativo;

        try {
            if ($asegurado = SisFiliacion::buscarAsegurados($disa, $codTabla, $tipoFormato, $nroContrato, $correlativo)) {
                $oAsegurado = $this->registrarActualizarAsegurado($asegurado);
                return response()->json(['status' => 200, 'message' => 'OK', 'asegurado' => $oAsegurado]);

            } else {
                return ['status' => 200, 'message' => 'Búsqueda no ha arrojado resultados'];
            }
        } catch (Exception $e) {
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }

    private function registrarActualizarAsegurado($asegurado)
    {
        $oAsegurado = SisFiliacion::find($asegurado[0]) ?? new SisFiliacion();
        $oAsegurado->idSiasis = $asegurado[0];
        $oAsegurado->Codigo = $asegurado[1];
        $oAsegurado->AfiliacionDisa = $asegurado[2];
        $oAsegurado->AfiliacionTipoFormato = $asegurado[3];
        $oAsegurado->AfiliacionNroFormato = $asegurado[4];
        $oAsegurado->AfiliacionNroIntegrante = strlen($asegurado[5]) == 0 ? null : $asegurado[5];
        $oAsegurado->DocumentoTipo = $asegurado[6];
        $oAsegurado->CodigoEstablAdscripcion = $asegurado[7];
        $oAsegurado->AfiliacionFecha = $asegurado[8];
        $oAsegurado->Paterno = $asegurado[9];
        $oAsegurado->Materno = $asegurado[10];
        $oAsegurado->Pnombre = $asegurado[11];
        $oAsegurado->Onombres = $asegurado[12];
        $oAsegurado->Genero = $asegurado[13];
        $oAsegurado->Fnacimiento = $asegurado[14];
        $oAsegurado->IdDistritoDomicilio = $asegurado[15];
        $oAsegurado->Estado = strlen($asegurado[17]) == 0 ? "1" : "0";
        //$oAsegurado->Estado = $asegurado[16];
        $oAsegurado->Fbaja = $asegurado[17];
        $oAsegurado->DocumentoNumero = ($oAsegurado->DocumentoTipo == "1") ? (strlen($asegurado[18]) > 0 ? $asegurado[18] : $oAsegurado->AfiliacionNroFormato) : null;
        $oAsegurado->MotivoBaja = null;
        $oAsegurado->FbajaOK = null;
        $oAsegurado->save();

        /*DB::connection('sqlsrv_sigh')->statement("EXEC HGJ_CREATE_OR_UPDATE_SEGUROSIS ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?",[
            $oAsegurado->DocumentoTipo,
            $oAsegurado->DocumentoNumero,
            $oAsegurado->Paterno,
            $oAsegurado->Materno,
            $oAsegurado->Pnombre,
            $oAsegurado->Onombres,
            $oAsegurado->AfiliacionFecha,
            $oAsegurado->CodigoEstablAdscripcion,
            "DESCEESS",
            $oAsegurado->IdDistritoDomicilio,
            "DISTRITO",
            "1",//REGIMEN
            "01",//TIPO SEGURO
            "DESCRIP",
            $oAsegurado->AfiliacionTipoFormato ."-". $oAsegurado->AfiliacionNroFormato,
            $oAsegurado->Fbaja,
            $oAsegurado->Estado,
            "",
            $oAsegurado->Codigo,
            $oAsegurado->idSiasis,
            $oAsegurado->Genero,
            $oAsegurado->Fnacimiento,
            $oAsegurado->IdDistritoDomicilio,
            $oAsegurado->AfiliacionDisa,
            $oAsegurado->AfiliacionTipoFormato,
            $oAsegurado->AfiliacionNroFormato,
            $oAsegurado->AfiliacionNroIntegrante,
            $asegurado[19],
            "N",
            auth()->user()->IdEmpleado,
            "1"
           //$oAsegurado->MotivoBaja,
        ]);*/
        return $oAsegurado;
    }

    public function programarMantenimiento()
    {
        $sisFiliaciones = SisFiliacion::get();
        HGJMantenimientoSisFiliacion::query()->delete();
        foreach ($sisFiliaciones as $sisFiliacion)
        {
            $oMantenimiento = new HGJMantenimientoSisFiliacion();
            $oMantenimiento->idSiasis = $sisFiliacion->idSiasis;
            $oMantenimiento->aplica_nrodoc = empty($sisFiliacion->DocumentoNumero) ? 0 : 1;
            $oMantenimiento->ejecutado = 0;
            $oMantenimiento->estado_nrodoc = 0;
            $oMantenimiento->estado_contrato = 0;
            $oMantenimiento->save();
        }
        return ['status' => 200, 'message' => 'OK', 'idSiasis' => HGJMantenimientoSisFiliacion::where('ejecutado', 0)->first()->idSiasis];
    }

    public function mantenimientoIndividual(Request $request)
    {
        try
        {
            $idSiasis = $request->idSiasis;
            if(!$idSiasis)
            {
                $mantTemp = HGJMantenimientoSisFiliacion::where('ejecutado',0)->first();
                if($mantTemp)
                {
                    $idSiasis = $mantTemp->idSiasis;
                }
            }

            if ($idSiasis)
            {
                $oMantenimiento = HGJMantenimientoSisFiliacion::where('idSiasis',$idSiasis)->first();
                $oSisFiliacion = SisFiliacion::find($idSiasis);
                $disa = $oSisFiliacion->AfiliacionDisa;
                $codTabla = $oSisFiliacion->Codigo;
                $tipoFormato = $oSisFiliacion->AfiliacionTipoFormato;
                $nroContrato = $oSisFiliacion->AfiliacionNroFormato;
                $correlativo = "";
                $asegurado = SisFiliacion::buscarAsegurados($disa, $codTabla, $tipoFormato, $nroContrato, $correlativo);

                if ($asegurado) {
                    $this->registrarActualizarAsegurado($asegurado);
                    $oMantenimiento->estado_contrato = 1;
                } else {
                    $oSisFiliacion->Fbaja = date('d/m/Y');
                    $oSisFiliacion->save();
                }

                $oMantenimiento->ejecutado = 1;
                $oMantenimiento->save();

                // Proximo a ejecutar
                $idSiaSisProximoEjecutar = HGJMantenimientoSisFiliacion::where('ejecutado', 0)->first();
                if($idSiaSisProximoEjecutar)
                {
                    $idSiaSisProximoEjecutar = $idSiaSisProximoEjecutar->idSiasis;
                }
                else
                {
                    $idSiaSisProximoEjecutar = null;
                }
                $pendienteContador       = HGJMantenimientoSisFiliacion::where('ejecutado', 0)->count();
                $totalContador           = HGJMantenimientoSisFiliacion::count();
                $data = [
                    "idSiasisNext"      => $idSiaSisProximoEjecutar,
                    "result"            => "Ejecutado para IDSIASIS: $idSiasis, ".(($oMantenimiento->estado_contrato==0)?"pero no fue encontrado en SIS.":" fue encontrado en SIS."),
                    "pendingCount"      => $pendienteContador,
                    "totalCount"        => $totalContador
                ];
                return ['status' => 200, 'message' => 'OK', 'data' => $data];
            }
            else
            {
                throw new Exception("No se ha encontrado ningún IDSIASIS próximo a ejecutar");
            }
        } catch (Exception $e) {
            throw $e;
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }

    public function store(SisFiliacionStoreRequest $request)
    {
        if (!$sis = SisFiliacion::find($request->idSiasis)) {
            SisFiliacion::create($request->all());
            return ['status' => 200, 'message' => 'Creado con exito'];
        } else {
            return ['status' => 400, 'message' => 'Ya se encuentra registrado'];
        }
    }
}
