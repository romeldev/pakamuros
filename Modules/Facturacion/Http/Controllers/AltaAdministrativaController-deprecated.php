<?php

namespace Modules\Facturacion\Http\Controllers;

use App\Models\Atencion;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\Cita;
use App\SIGH\Models\Common\HistoriaSolicitada;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Facturacion\Models\FacturacionCuentaAtencion;


class AltaAdministrativaController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    protected $util;
    public function __construct()
    {
        $this->util = new UtilAltaAdministrativa();
    }

    public function index(Request $request)
    {   
        DB::connection('sigh')->beginTransaction();
        try{
            $cuenta = $request->cuenta;
            switch ($request->opcion) {
                case '1':
                    $this->cuentaPagada($cuenta);
                    break;

                case '2':
                    $this->pendientePagoSeguros($cuenta);
                    break;
                
                case '3':
                    $this->abrirCuenta($cuenta);
                    break;
                
                case '4':
                    $this->cerrarCuenta($cuenta);
                    break;
                
                case '5':
                    $this->anularCuenta($cuenta);
                    break;
                
                case '6':
                    $this->cuentaGarante($cuenta);
                    break;
                
                default:
                   
                    break;
            }

            DB::connection('sigh')->commit();
        }catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
        
    }

    public function cuentaPagada($cuenta){

        $this->facturacionCuentaPagada($cuenta);
        $this->util->camasActualizarXIdPaciente($cuenta);
        //$this->util->facturacionCuentasAtencionPtosEliminarXcuenta($cuenta);
        //$this->util->actualizarPuntosCarga($cuenta);
    }

    public function pendientePagoSeguros($cuenta){

        $this->facturacionCuentasAtencionPendientePagoSeguro($cuenta);
        $this->util->camasActualizarXIdPaciente($cuenta);
        //$this->util->facturacionCuentasAtencionPtosEliminarXcuenta($cuenta);
        //$this->util->actualizarPuntosCarga($cuenta);
    }

    public function abrirCuenta($cuenta){

        $this->facturacionCuentasAtencionAbrir($cuenta);
        //$this->util->facturacionCuentasAtencionPtosEliminarXcuenta($cuenta);
        //$this->util->actualizarPuntosCarga($cuenta);
    }

    public function cerrarCuenta($cuenta){

        $this->facturacionCuentasAtencionCerrar($cuenta);
        $this->util->camasActualizarXIdPaciente($cuenta);
        //$this->util->facturacionCuentasAtencionPtosEliminarXcuenta($cuenta);
        //$this->util->actualizarPuntosCarga($cuenta);
    }

    public function anularCuenta($cuenta){

        $this->facturacionCuentasAtencionAnulada($cuenta);
        $this->util->camasActualizarXIdPaciente($cuenta);
        //$this->util->facturacionCuentasAtencionPtosEliminarXcuenta($cuenta);
        //$this->util->actualizarPuntosCarga($cuenta);
    }

    public function cuentaGarante($cuenta){

        $this->facturacionCuentasAtencionAltaConDeudaYGarante($cuenta);
        $this->util->camasActualizarXIdPaciente($cuenta);
       // $this->util->facturacionCuentasAtencionPtosEliminarXcuenta($cuenta);
        //$this->util->actualizarPuntosCarga($cuenta);
    }
    

    public function facturacionCuentaPagada($cuenta){
        
        $cuenta = FacturacionCuentaAtencion::find($cuenta);
        Auditoria::Agregar( auth()->id(), Auditoria::MODIFICAR, $cuenta->IdCuentaAtencion, $cuenta->getTable(), deviceName(), $cuenta->toArray() );
        $now    = Carbon::now();
        //$fecha          = $fechaActual->format('Y-m-d H:i:s');
        $hora           = $now->format('H:i'); 

        $cuenta->IdEstado             = 4;
        $cuenta->HoraCierre           = $hora;
        $cuenta->FechaCierre          = $now; //
        $cuenta->IdUsuarioModifica    = auth()->id(); //
        $cuenta->FechaModificacion    = $now;//
        //$cuenta->totalPorPagar        = 0; // desactivado

        $cuenta->atencion->FechaEgresoAdministrativo  = $now;
        $cuenta->atencion->HoraEgresoAdministrativo   = $hora;
        $cuenta->atencion->idEstadoAtencion           = 2;
        $cuenta->atencion->save();
        $cuenta->save();
        
    }

    public function facturacionCuentasAtencionPendientePagoSeguro($cuenta){

        $cuenta = FacturacionCuentaAtencion::find($cuenta);
        Auditoria::Agregar( auth()->id(), Auditoria::MODIFICAR, $cuenta->IdCuentaAtencion, $cuenta->getTable(), deviceName(), $cuenta->toArray() );
        $now    = Carbon::now();
        $hora           = $now->format('H:i'); 

        $cuenta->IdEstado             = 11;
        $cuenta->HoraCierre           = $hora;
        $cuenta->FechaCierre          = $now; 
        $cuenta->IdUsuarioModifica    = auth()->id();
        $cuenta->FechaModificacion    = $now;
        //$cuenta->totalPorPagar        = 0;

        $cuenta->atencion->FechaEgresoAdministrativo  = $now;
        $cuenta->atencion->HoraEgresoAdministrativo   = $hora;
        $cuenta->atencion->idEstadoAtencion           = 2;
        $cuenta->atencion->save();
        $cuenta->save();
    }

    public function facturacionCuentasAtencionAbrir($cuenta){

        $cuenta = FacturacionCuentaAtencion::find($cuenta);
        Auditoria::Agregar( auth()->id(), Auditoria::MODIFICAR, $cuenta->IdCuentaAtencion, $cuenta->getTable(), deviceName(), $cuenta->toArray() );
        //$now    = Carbon::now();
        //$hora           = $now->format('H:i'); 

        $cuenta->IdEstado             = 1;
        $cuenta->HoraCierre           = null;
        $cuenta->FechaCierre          = null; 
        $cuenta->IdUsuarioModifica    = auth()->id();
        $cuenta->FechaModificacion    = now();
        //$cuenta->totalPorPagar        = 0; // desactivado

        $cuenta->atencion->FechaEgresoAdministrativo  = null;
        $cuenta->atencion->HoraEgresoAdministrativo   = null;
        $cuenta->atencion->idEstadoAtencion           = 1;
        $cuenta->atencion->save();
        $cuenta->save();
    }

    public function facturacionCuentasAtencionCerrar($cuenta){

        $cuenta = FacturacionCuentaAtencion::find($cuenta);
        Auditoria::Agregar( auth()->id(), Auditoria::MODIFICAR, $cuenta->IdCuentaAtencion, $cuenta->getTable(), deviceName(), $cuenta->toArray() );
        $now    = Carbon::now();
        $hora           = $now->format('H:i'); 

        $cuenta->IdEstado             = 5;
        $cuenta->HoraCierre           = $hora;
        $cuenta->FechaCierre          = $now; 
        $cuenta->IdUsuarioModifica    = auth()->id();
        $cuenta->FechaModificacion    = $now;
        //$cuenta->totalPorPagar        = 0;

        $cuenta->atencion->FechaEgresoAdministrativo  = $now;
        $cuenta->atencion->HoraEgresoAdministrativo   = $hora;
        $cuenta->atencion->idEstadoAtencion           = 2;
        $cuenta->atencion->save();
        $cuenta->save();
    }

    public function facturacionCuentasAtencionAnulada($cuenta){
        $cuenta = FacturacionCuentaAtencion::find($cuenta);
        Auditoria::Agregar( auth()->id(), Auditoria::MODIFICAR, $cuenta->IdCuentaAtencion, $cuenta->getTable(), deviceName(), $cuenta->toArray() );
        $now    = Carbon::now();
        $hora           = $now->format('H:i'); 

        $cuenta->IdEstado             = 9;
        $cuenta->HoraCierre           = $hora;
        $cuenta->FechaCierre          = $now; 
        $cuenta->IdUsuarioModifica    = auth()->id();
        $cuenta->FechaModificacion    = $now;
        //$cuenta->totalPorPagar        = 0; // desactivado

        $cuenta->atencion->FechaEgresoAdministrativo  = $now;
        $cuenta->atencion->HoraEgresoAdministrativo   = $hora;
        $cuenta->atencion->idEstadoAtencion           = 0;
        $cuenta->atencion->save();
        $cuenta->save();

        // elimina historias solicitadas
        HistoriaSolicitada::where('idmovimiento',null)
                            ->where('idatencion',$cuenta->atencion->IdAtencion)
                            ->delete();
        // elimino cita
        $cita = Cita::where('idatencion',$cuenta->atencion->IdAtencion)->first();
        if ($cita) { // para identificar cita guardo la cuenta como IdRegistro
            Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $cuenta->IdCuentaAtencion, $cita->getTable(), deviceName(), $cita->toArray() );
        }
        
        Cita::where('idatencion',$cuenta->atencion->IdAtencion)
                ->delete();
    }
    
    public function facturacionCuentasAtencionAltaConDeudaYGarante($cuenta){

        $cuenta = FacturacionCuentaAtencion::find($cuenta);
        Auditoria::Agregar( auth()->id(), Auditoria::MODIFICAR, $cuenta->IdCuentaAtencion, $cuenta->getTable(), deviceName(), $cuenta->toArray() );
        $now    = Carbon::now();
        $hora   = $now->format('H:i'); 

        $cuenta->IdEstado             = 14;
        $cuenta->HoraCierre           = $hora;
        $cuenta->FechaCierre          = $now; 
        $cuenta->IdUsuarioModifica    = auth()->id();
        $cuenta->FechaModificacion    = $now;
        //$cuenta->totalPorPagar        = 0;

        $cuenta->atencion->FechaEgresoAdministrativo  = $now;
        $cuenta->atencion->HoraEgresoAdministrativo   = $hora;
        $cuenta->atencion->idEstadoAtencion           = 2;
        $cuenta->atencion->save();
        $cuenta->save();
    }

}
