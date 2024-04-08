<?php

namespace Modules\Facturacion\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class DatosCabeceraResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {   
        // DX INGRESO
        $dxIngreso      = isset($this->atencionDiagnosticosIngreso[0]) ? $this->atencionDiagnosticosIngreso[0] : null;
        $codigoCIE10    = $dxIngreso ? $dxIngreso->diagnostico->CodigoCIE2004 : '';
        $dxNombre       = $dxIngreso ? $dxIngreso->diagnostico->Descripcion : ''; 
        //DX EGRESO
        $dxEgreso           = isset($this->atencionDiagnosticosEgreso[0]) ? $this->atencionDiagnosticosEgreso[0] : null;
        $codigoEgresoCIE10  = $dxEgreso ? $dxEgreso->diagnostico->CodigoCIE2004 : '';
        $dxEgresoNombre     = $dxEgreso ? $dxEgreso->diagnostico->Descripcion : ''; 


        return [
            'IdAtencion'                => $this->IdAtencion,
            'Cuenta'                    => $this->IdCuentaAtencion,
            'IdTipoFinanciamiento'      => $this->IdFormaPago,
            'IdFuenteFinanciamiento'    => $this->idFuenteFinanciamiento,
            'IdTipoServicio'            => $this->IdTipoServicio,
            'Paciente'                  => $this->paciente->ApellidoPaterno.' '.$this->paciente->ApellidoMaterno.' '.$this->paciente->PrimerNombre.' '.$this->paciente->SegundoNombre,
            'Archivo'                   => $this->paciente->NroHistoriaClinica,
            'CuentaInfo'                => '('.$this->cuenta->estado->Descripcion.') IAFA:'.$this->fuenteFinanciamiento->Descripcion.' (PP='.$this->tipoFinanciamiento->Descripcion.')',   
            'ServicioEgreso'            => $this->servicioIngreso->Nombre.' ('.$this->servicioIngreso->tipoServicio->Descripcion.') (Cond AM: '.$this->condicionAlta->Descripcion.')',
            'DxEgreso'                  => $dxEgresoNombre ? ($codigoEgresoCIE10.' '.$dxEgresoNombre) : ( $dxNombre ? 'Dx INGRESO: ('.$codigoCIE10.') '.$dxNombre : '' ),
            //'DxEstado'                  => $dxNombre ? true : false,
            'FechaIngreso'              => $this->FechaIngreso ? Carbon::parse($this->FechaIngreso)->format('d/m/Y').' '.$this->HoraIngreso : '',
            'FechaEgreso'               => $this->FechaEgreso ? Carbon::parse($this->FechaEgreso)->format('d/m/Y').' '.$this->HoraEgreso : '',
            'Domicilio'                 => $this->paciente->DireccionDomicilio,
            'FechaAperturaCuenta'       => $this->cuenta->FechaApertura ? Carbon::parse($this->cuenta->FechaApertura)->format('d/m/Y').' '.$this->cuenta->HoraApertura : '',
            'GeneraPago'                => $this->tipoFinanciamiento->GeneraPago,

        ];
    }
}
