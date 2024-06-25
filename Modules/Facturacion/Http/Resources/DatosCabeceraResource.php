<?php

namespace Modules\Facturacion\Http\Resources;

use App\SIGH\Models\Maestra\TipoServicio;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class DatosCabeceraResource extends JsonResource
{
    
    public function toArray($request)
    {   

        if(in_array($this->IdTipoServicio, [TipoServicio::HOSPITALIZACION, TipoServicio::EMERGENCIA, TipoServicio::EMERGENCIA_OBS])){

            $dxIngreso      = $this->atencionDiagnosticosIngreso()->first() ??  null;
            $codigoCIE10    = $dxIngreso->diagnostico->CodigoCIE2004 ?? '';
            $dxNombre       = $dxIngreso->diagnostico->Descripcion ?? ''; 

            $dxEgreso           = $this->atencionDiagnosticosEgreso()->first() ?? null;
            $codigoEgresoCIE10  = $dxEgreso->diagnostico->CodigoCIE2004 ?? '';
            $dxEgresoNombre     = $dxEgreso->diagnostico->Descripcion ?? ''; 
        } else {

            $dxIngreso      = $this->atencionDiagnosticos->first() ?? null;
            $codigoCIE10    = $dxIngreso->diagnostico->CodigoCIE2004 ?? '';
            $dxNombre       = $dxIngreso->diagnostico->Descripcion ?? ''; 

            $dxEgreso       = null;
        }
        
       $condAlta = isset($this->condicionAlta->Descripcion) ? '(Cond AM: '.$this->condicionAlta->Descripcion.')' : '';


        return [
            'IdAtencion'                => $this->IdAtencion,
            'IdPaciente'                => $this->IdPaciente,
            'Cuenta'                    => $this->IdCuentaAtencion,
            'IdTipoFinanciamiento'      => $this->IdFormaPago,
            'IdFuenteFinanciamiento'    => $this->idFuenteFinanciamiento,
            'IdTipoServicio'            => $this->IdTipoServicio,
            'Paciente'                  => $this->paciente->ApellidoPaterno.' '.
                                           $this->paciente->ApellidoMaterno.' '.
                                           $this->paciente->PrimerNombre.' '.
                                           $this->paciente->SegundoNombre,
            'Archivo'                   => $this->paciente->NroHistoriaClinica,
            'CuentaInfo'                => '('.$this->cuenta->estado->Descripcion.') IAFA:'.
                                            $this->fuenteFinanciamiento->Descripcion.
                                            ' (PP='.$this->tipoFinanciamiento->Descripcion.')',   
            'ServicioEgreso'            => isset($this->servicioEgreso->Nombre) ? $this->servicioEgreso->Nombre.' ('.
                                            $this->servicioEgreso->tipoServicio->Descripcion.')'.$condAlta : 
                                            'Serv. Ingr: '.$this->servicioIngreso->Nombre.' ('.
                                            $this->servicioIngreso->tipoServicio->Descripcion.')'.$condAlta,
            'DxEgreso'                  => $dxEgreso ? ($codigoEgresoCIE10.' '.$dxEgresoNombre) 
                                                            : ( $dxNombre ? 'Dx INGRESO: ('.$codigoCIE10.') '.$dxNombre : '' ),
            'FechaIngreso'              => $this->FechaIngreso ? Carbon::parse($this->FechaIngreso)->format('d/m/Y').' '.$this->HoraIngreso : '',
            'FechaEgresoAdministrativo' => $this->FechaEgresoAdministrativo ? Carbon::parse($this->FechaEgresoAdministrativo)->format('d/m/Y').' '.$this->HoraEgresoAdministrativo : '',
            'FechaEgreso'               => $this->FechaEgreso ? Carbon::parse($this->FechaEgreso)->format('d/m/Y').' '.$this->HoraEgreso : '',
            'Domicilio'                 => $this->paciente->DireccionDomicilio,
            'FechaAperturaCuenta'       => $this->cuenta->FechaCreacion ? Carbon::parse($this->cuenta->FechaCreacion)->format('d/m/Y H:i') : '',
            'GeneraPago'                => $this->tipoFinanciamiento->GeneraPago,

        ];
    }
}
