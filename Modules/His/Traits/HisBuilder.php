<?php

namespace Modules\His\Traits;

use Modules\His\Models\HisDiagnostico;
use Modules\His\Models\HisEstado;
use Modules\His\Models\HisPersonalAtiendeRegistra;
use Modules\His\Models\HisProcedimiento;

trait HisBuilder
{
    public function build()
    {    
        $this->IdServicio = $this->Atencion->IdServicioIngreso;
        $this->IdMedico = $this->Atencion->IdMedicoIngreso;
        $this->IdPaciente = $this->Atencion->IdPaciente;
        $this->FechaIngreso = $this->Atencion->FechaIngreso;
        $this->HoraIngreso = $this->Atencion->HoraIngreso;
        $this->IdTipoServicio = $this->Atencion->IdTipoServicio;
        $this->ApellidoPaterno = $this->Atencion->Paciente->ApellidoPaterno;
        $this->ApellidoMaterno = $this->Atencion->Paciente->ApellidoMaterno;
        $this->PrimerNombre = $this->Atencion->Paciente->PrimerNombre;
        $this->SegundoNombre = $this->Atencion->Paciente->SegundoNombre;
        $this->FechaNacimiento = $this->Atencion->Paciente->FechaNacimiento;
        $this->IdTipoDoc = $this->Atencion->Paciente->DocIdentidad->CodigoHIS;
        $this->NroDocumento = $this->Atencion->Paciente->NroDocumento;
        $this->NroArchivo = $this->Atencion->Paciente->NroHistoriaClinica;
        $this->IdDistritoProcedencia = $this->Atencion->Paciente->IdDistritoProcedencia;
        $this->IdCentroPobladoProcedencia = $this->Atencion->Paciente->IdDistritoProcedencia;
        $this->IdFinanciamiento = $this->Atencion->FuenteFinanciamiento->CodigoHIS;
        $this->IdEtnia = $this->Atencion->Paciente->Etnia->IdEtniaSis;
        $this->Edad = $this->Atencion->Edad;
        $this->IdEdad = $this->Atencion->IdTipoEdad;
        $this->IdSexo = $this->Atencion->Paciente->IdTipoSexo;
        $this->Pc = optional($this->AtencionCe)->TriajePerimCefalico;
        $this->Pab = optional($this->AtencionCe)->TriajePab;
        $this->Peso = optional($this->AtencionCe)->TriajePeso;
        $this->Talla = optional($this->AtencionCe)->TriajeTalla;
        $this->Hb = null;
        $this->IdTipoCondicionAlServicio = $this->Atencion->IdTipoCondicionAlServicio;
        $this->IdTipoCondicionALEstab = $this->Atencion->IdTipoCondicionALEstab;

        $this->NumeroAfiliacion = $this->Atencion->datosAdicionales->sisFiliacion->NroAfiliacion ?? null;
        $this->EstadoRegistro = "A"; //asigna en el save()
        $this->IdUps = $this->Atencion->ServicioIngreso->Especialidad->IdUpsHis ?? null;
        $this->IdEstablecimiento = $this->Establecimiento->IdEstablecimiento;
        $this->Fgdiag = null;
        $this->Componente = null;
        $this->FechaUltimaRegla = null;
        $this->IdCondicionGestante = null;
        $this->IdPais = $this->Atencion->Paciente->IdPaisDomicilio;
        $this->IdEstablecimientoPaciente = $this->Establecimiento->IdEstablecimiento;
        $this->IdFlag = null;
        
        //$this->IdUsuarioCrea = null;
        //$this->FechaCrea = null;
        $this->IdEstado = HisEstado::ABIERTO;
        $this->IdCitaMinsa = null;
        $this->setRelation("PersonalAtiendeRegistra", $this->getPersonalAtiendeRegistra());
        $this->setRelation("Diagnosticos", $this->getDiagnosticos());
        $this->setRelation("Procedimientos", $this->getProcedimientos());
        $this->setRelation("Medico", $this->Atencion->MedicoIngreso);
            
    }

    public function getPersonalAtiendeRegistra(){

        return new HisPersonalAtiendeRegistra([
            'IdEmpleadoAt' => $this->Atencion->MedicoIngreso->Empleado->IdEmpleado,
            'NroDocumentoAt' => $this->Atencion->MedicoIngreso->Empleado->NroDocumento,
            'IdTipoDocumentoAt' => $this->Atencion->MedicoIngreso->Empleado->TipoDocumento->CodigoHIS,
            'IdPaisAt'          => $this->Atencion->MedicoIngreso->Empleado->pais,
            'IdProfesionAt'    => intval($this->Atencion->MedicoIngreso->Empleado->TipoEmpleado->TipoEmpleadoHIS),
            'IdCondicionAt'    => $this->Atencion->MedicoIngreso->Empleado->CondicionEmpleado->IdCondicionHis,

            'IdEmpleadoReg' => $this->Atencion->MedicoIngreso->Empleado->IdEmpleado,
            'NroDocumentoReg' => $this->Atencion->MedicoIngreso->Empleado->NroDocumento,
            'IdTipoDocumentoReg' => $this->Atencion->MedicoIngreso->Empleado->TipoDocumento->CodigoHIS,
            'IdPaisReg'          => $this->Atencion->MedicoIngreso->Empleado->pais,
            'IdProfesionReg'    => intval($this->Atencion->MedicoIngreso->Empleado->TipoEmpleado->TipoEmpleadoHIS),
            'IdCondicionReg'    => $this->Atencion->MedicoIngreso->Empleado->CondicionEmpleado->IdCondicionHis,
        ]);
    }

    public function getDiagnosticos(){

        return $this->getActividades()->filter(function($item){
            return /*in_array($item->TipoItem, ['CX','EX']) ||*/ $item->TipoAct == 'DX';
        })->map(function($item){
            return new HisDiagnostico([
                'Codigo' => $item->Codigo,
                'CodigoLote' => $item->CodigoLote,
                'TipoDx' => $item->TipoDx,
                'Orden' => $item->Orden,
                'IdHisLab' => $item->IdHisLab,
                'IdHisLab2' => $item->IdHisLab2,
                'IdHisLab3' => $item->IdHisLab3,
                'TipoItem' => $item->TipoItem,
                'ValorNumericoLabs' => $item->ValorNumericoLabs,
            ]);
        });
    }

    public function getProcedimientos(){

        return $this->getActividades()->filter(function($item){
            return /*in_array($item->TipoItem, ['CP','PL']) ||*/ $item->TipoAct == 'PRO';
        })->map(function($item){
            return new HisProcedimiento([
                'Codigo' => $item->Codigo,
                'CodigoLote' => $item->CodigoLote,
                'TipoDx' => $item->TipoDx,
                'Orden' => $item->Orden,
                'IdHisLab' => $item->IdHisLab,
                'IdHisLab2' => $item->IdHisLab2,
                'IdHisLab3' => $item->IdHisLab3,
                'TipoItem' => $item->TipoItem,
                'ValorNumericoLabs' => $item->ValorNumericoLabs,
            ]);
        });
    }

    public function getActividades(){
        $counter = 1;
        $detalles = collect([]);
        foreach ($this->Atencion->AtencionDiagnosticos as $dx) {
            $item = (object) [
                'Orden' => $counter,
                'TipoDx'    =>  $dx->SubClasificacionDx->Codigo,
                'IdHisLab'  =>  $dx->IdHisLab,
                'IdHisLab2' =>  $dx->IdHisLab2,
                'IdHisLab3' =>  $dx->IdHisLab3,
                'Codigo'    =>  trim($dx->Diagnostico->codigoCIEsinPto),
                'TipoItem'  =>  optional($dx->Diagnostico->TipoActividad)->Tipo,
                'TipoAct'   =>  'DX',
                'CodigoLote'   =>  null,
                'ValorNumericoLabs' => $dx->ValorNumericoLabs,

            ];
            $detalles->push($item);
            $counter++;
        }

        foreach ($this->Atencion->Procedimientos as $procedimiento) {

            $subClasificacionDx = $procedimiento->SubClasificacionDx;

            $item = (object) [
                'Orden' => $counter,
                'TipoDx'        =>  $subClasificacionDx->Codigo,
                'IdHisLab'      =>  $procedimiento->IdHisLab,
                'IdHisLab2'     =>  $procedimiento->IdHisLab2,
                'IdHisLab3'     =>  $procedimiento->IdHisLab3,
                'Codigo'        =>  trim($procedimiento->Producto->Codigo),
                'TipoItem'      =>  optional($procedimiento->Producto->TipoActividad)->Tipo,
                'TipoAct'       =>  'PRO',
                'CodigoLote'    =>  null,
                'ValorNumericoLabs' => $procedimiento->ValorNumericoLabs,
            ];
            $detalles->push($item);
            $counter++;
        }

        foreach ($this->Atencion->OtrasActividades as $actividad) {

            $subClasificacionDx = $actividad->SubClasificacionDx;

            $item = (object) [
                'Orden' => $counter,
                'TipoDx'        =>  $subClasificacionDx->Codigo,
                'IdHisLab'      =>  $actividad->IdHisLab,
                'IdHisLab2'     =>  $actividad->IdHisLab2,
                'IdHisLab3'     =>  $actividad->IdHisLab3,
                'Codigo'        =>  trim($actividad->Producto->Codigo),
                'TipoItem'      =>  optional($actividad->Producto->TipoActividad)->Tipo,
                'TipoAct'       =>  'PRO',
                'CodigoLote'    =>  null,
                'ValorNumericoLabs' => $actividad->ValorNumericoLabs ?? null,
            ];
            $detalles->push($item);
            $counter++;
        }

        return $detalles;
    }

    


    
}
