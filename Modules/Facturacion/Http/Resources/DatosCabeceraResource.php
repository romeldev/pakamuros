<?php

namespace Modules\Facturacion\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class DatosCabeceraResource extends JsonResource
{
    
    public function toArray($request)
    {   
        // DX INGRESO
        $dxIngreso      = $this->atencionDiagnosticosIngreso[0] ??  null;
        $codigoCIE10    = $dxIngreso->diagnostico->CodigoCIE2004 ?? '';
        $dxNombre       = $dxIngreso->diagnostico->Descripcion ?? ''; 
        //DX EGRESO
        $dxEgreso           = $this->atencionDiagnosticosEgreso[0] ?? null;
        $codigoEgresoCIE10  = $dxEgreso->diagnostico->CodigoCIE2004 ?? '';
        $dxEgresoNombre     = $dxEgreso->diagnostico->Descripcion ?? ''; 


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
            'ServicioEgreso'            => $this->servicioIngreso->Nombre.' ('.
                                            $this->servicioIngreso->tipoServicio->Descripcion.') (Cond AM: '.$this->condicionAlta->Descripcion.')',
            'DxEgreso'                  => $dxEgresoNombre ? ($codigoEgresoCIE10.' '.$dxEgresoNombre) 
                                                            : ( $dxNombre ? 'Dx INGRESO: ('.$codigoCIE10.') '.$dxNombre : '' ),
            'FechaIngreso'              => $this->FechaIngreso ? Carbon::parse($this->FechaIngreso)->format('d/m/Y').' '.$this->HoraIngreso : '',
            'FechaEgresoAdministrativo' => $this->FechaEgresoAdministrativo ? Carbon::parse($this->FechaEgresoAdministrativo)->format('d/m/Y').' '.$this->HoraEgresoAdministrativo : '',
            'FechaEgreso'               => $this->FechaEgreso ? Carbon::parse($this->FechaEgreso)->format('d/m/Y').' '.$this->HoraEgreso : '',
            'Domicilio'                 => $this->paciente->DireccionDomicilio,
            'FechaAperturaCuenta'       => $this->cuenta->FechaCreacion ? Carbon::parse($this->cuenta->FechaCreacion)->format('d/m/Y H:i') : '',
            //'FechaAperturaCuenta'       => $this->cuenta->FechaApertura ? Carbon::parse($this->cuenta->FechaApertura)->format('d/m/Y').' '.$this->cuenta->HoraApertura : '',
            'GeneraPago'                => $this->tipoFinanciamiento->GeneraPago,

        ];
    }
}
