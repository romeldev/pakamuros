<?php

namespace Modules\Soporte\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Atencion;
use App\Models\AtencionDatosAdicionales;
use App\Models\SisFiliacion;
use App\SIGH\Models\Maestra\Establecimiento;
use App\SIGH\Models\SIS\SISFuaAtencion;
use Illuminate\Http\Request;
use phpDocumentor\Reflection\Types\Null_;

class CommonController extends Controller
{

    public function index(Request $request)
    {
        $func = $request->service;
        try {
            if (!function_exists($func)) {
                return $this->$func($request);
            }
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function fixAtencionSis(Request $request)
    {
        $nro_cuenta = $request->nro_cuenta;
        $callValidate = function ($data, $mssg) {
            if (!$data) {
                throw new \Exception($mssg, 1);
            }
        };
        $atencion = Atencion::where('IdCuentaAtencion', $nro_cuenta)
            ->with('paciente', 'tipoServicio')->first();
        $callValidate($atencion, "N° Cuenta no existe");
        $paciente = $atencion->paciente;

        $special = in_array($paciente->IdDocIdentidad, [8, 9, null]);
        $query = SisFiliacion::whereDate('Fnacimiento', $paciente->FechaNacimiento)
            ->whereEstado(true);

        if ($special) {
            $query = $query->where('Paterno', $paciente->ApellidoPaterno)
                ->where('Materno', $paciente->ApellidoMaterno)
                ->where('Pnombre', $paciente->PrimerNombre);
        } else {
            $query = $query->where('DocumentoNumero', $paciente->NroDocumento);
        }

        $sisFiliacion = $query->first();
        $callValidate($sisFiliacion, "Paciente no cuenta con sis vigente");
        $codigo = substr($sisFiliacion->CodigoEstablAdscripcion, -5);
        $establecimientoTarget = Establecimiento::whereCodigo($codigo)->first();
        $callValidate($establecimientoTarget, "Establecimiento no existe en BD, CODIGO: $codigo");
        $idEstablecimiento = $establecimientoTarget->IdEstablecimiento;
        //reviso si es el mismo establecimiento
        $establecimiento = establecimiento();
        $tipoSrv = $atencion->tipoServicio;
        if ($establecimiento->codigo == $establecimientoTarget->Codigo || $tipoSrv->Abreviatura == 'EMER') {
            $idEstablecimiento = Null;
        }
        AtencionDatosAdicionales::where('idAtencion', $atencion->IdAtencion)
            ->update([
                'IdSiaSis'                  => $sisFiliacion->idSiasis,
                'IdEstablecimientoOrigen'   => $idEstablecimiento,
                'SisCodigo'                 => $sisFiliacion->Codigo,
            ]);

        SISFuaAtencion::where('idCuentaAtencion', $nro_cuenta)
            ->update([
                'FuaReferidoOrigenCodigoRenaes' => isset($idEstablecimiento) ? $sisFiliacion->CodigoEstablAdscripcion : null
            ]);

        return response()->json("OK");
    }
}
