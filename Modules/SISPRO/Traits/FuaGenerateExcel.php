<?php

namespace Modules\SISPRO\Traits;

use Illuminate\Support\Facades\Storage;
use Modules\SISPRO\Models\FuaAtencion;
use Modules\SISPRO\Models\Maestra\DestinoAsegurado;
use Modules\SISPRO\Models\Maestra\LugarAtencion;
use Modules\SISPRO\Models\Maestra\OrigenPersonal;
use Modules\SISPRO\Models\Maestra\Sexo;
use Modules\SISPRO\Models\Maestra\TipoAtencion;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

trait FuaGenerateExcel
{

    public function demo() {
        $spreadsheet = IOFactory::load('C:/laragon/www/FormatoPrueba.xlsx');
        $hoja1 = $spreadsheet->getSheet(0);
        $hoja1->setCellValue('FuaDisa', '162');
        $writer = new Xlsx($spreadsheet);
        return $writer->save(storage_path('app/public/FUA.xlsx'));
    }

    public function fileExcel()
    {
        return Storage::path("public\FUA-$this->IdFuaAtencion.xlsx");
    }

    public function generateExcel()
    {
        $template = base_path('Modules\SISPRO\Resources\views\formatos\FormatoPrueba2.xlsx');

        $spreadsheet = IOFactory::load($template);

        $hoja1 = $spreadsheet->getSheet(0);

        $IdCuenta = $this->IdCuentas[0]?? null;

        $hoja1->setCellValue('NroCuenta', $IdCuenta);

        $hoja1->setCellValue('FuaDisa', $this->FuaDisa);
        $hoja1->setCellValue('FuaLote', $this->FuaLote);
        $hoja1->setCellValue('FuaNumero', $this->FuaNumero);
        $hoja1->setCellValue('FuaDisa2', $this->FuaDisa);
        $hoja1->setCellValue('FuaLote2', $this->FuaLote);
        $hoja1->setCellValue('FuaNumero2', $this->FuaNumero);

        $hoja1->setCellValue('CodigoIpress', $this->IpressRenaes);
        $hoja1->setCellValue('NombreIpress', $this->Ipress->Nombre);

        $hoja1->setCellValue('DeLaIpress', $this->PersonalAtiende==OrigenPersonal::DEL_ESTABLECIMIENTO? 'X' : null);
        $hoja1->setCellValue('Itinerante', $this->PersonalAtiende==OrigenPersonal::ITINERANTE? 'X' : null);
        $hoja1->setCellValue('OfertaFlexible', $this->PersonalAtiende==OrigenPersonal::ORFERTA_FLEXIBLE? 'X' : null);
        $hoja1->setCellValue('CodigoOfertaFlexible', $this->CodigoOfertaFlexible?? null);


        $hoja1->setCellValue('LugarAtencionIntramural', $this->IdLugarAtencion==LugarAtencion::INTRAMURAL? 'X' : null);
        $hoja1->setCellValue('LugarAtencionExtramural', $this->IdLugarAtencion==LugarAtencion::EXTRAMURAL? 'X' : null);


        $hoja1->setCellValue('AtencionAmbulatoria', $this->IdTipoAtencion==TipoAtencion::AMBULATORIA? 'X' : null);
        $hoja1->setCellValue('AtencionReferencia', $this->IdTipoAtencion==TipoAtencion::REFERENCIA? 'X' : null);
        $hoja1->setCellValue('AtencionEmergencia', $this->IdTipoAtencion==TipoAtencion::EMERGENCIA? 'X' : null);

        if($this->IdTipoAtencion==TipoAtencion::REFERENCIA) {
            $hoja1->setCellValue('ReferenciaOrigenCodigo', $this->OrigenRefRenaes);
            $hoja1->setCellValue('ReferenciaOrigenNombre', $this->establecimientoOrigen->Nombre);
            $hoja1->setCellValue('ReferenciaOrigenNumero', $this->OrigenRefNumero);
        }

        $hoja1->setCellValue('TipoDocumento', $this->TipoDocumento->Descripcion);
        $hoja1->setCellValue('NroDocumento', $this->NumeroDocumento);

        $hoja1->setCellValue('FiliacionDisa', $this->AfiliacionDisa);
        $hoja1->setCellValue('FiliacionFormato', $this->AfiliacionTipoFormato);
        $hoja1->setCellValue('FiliacionNumero', $this->AfiliacionNroFormato);

        $hoja1->setCellValue('APaterno', $this->ApellidoPaterno);
        $hoja1->setCellValue('AMaterno', $this->ApellidoMaterno);
        $hoja1->setCellValue('PNombre', $this->PrimerNombre);
        $hoja1->setCellValue('ONombres', $this->OtrosNombres);

        $hoja1->setCellValue('SexoF', $this->IdSexo==Sexo::FEMENINO? 'X': null);
        $hoja1->setCellValue('SexoM', $this->IdSexo==Sexo::MASCULINO? 'X': null);

        $hoja1->setCellValue('FPartoDia', $this->FechaParto? $this->FechaParto->format('d'): null);
        $hoja1->setCellValue('FPartoMes', $this->FechaParto? $this->FechaParto->format('m'): null);
        $hoja1->setCellValue('FPartoAnio', $this->FechaParto? $this->FechaParto->format('Y'): null);

        $hoja1->setCellValue('FNacDia', $this->FechaNacimiento->format('d'));
        $hoja1->setCellValue('FNacMes', $this->FechaNacimiento->format('m'));
        $hoja1->setCellValue('FNacAnio', $this->FechaNacimiento->format('Y'));

        $hoja1->setCellValue('NroHistoria', $this->NumeroHistoria);

        $hoja1->setCellValue('Etnia', $this->Etnia->Descripcion);

        $hoja1->setCellValue('FAteDia', $this->FechaAtencion->format('d'));
        $hoja1->setCellValue('FAteMes', $this->FechaAtencion->format('m'));
        $hoja1->setCellValue('FAteAnio', $this->FechaAtencion->format('Y'));
        $hoja1->setCellValue('FAteHora', $this->FechaAtencion->format('H:i'));

        $hoja1->setCellValue('AteUps', $this->CodigoUps);
        $hoja1->setCellValue('CodPres', $this->CodigoPrestacion);

        $hoja1->setCellValue('DestinoAlta', $this->IdDestinoAsegurado==DestinoAsegurado::ALTA? 'X': null);
        $hoja1->setCellValue('DestinoCita', $this->IdDestinoAsegurado==DestinoAsegurado::CITA? 'X': null);
        $hoja1->setCellValue('DestinoHos', $this->IdDestinoAsegurado==DestinoAsegurado::HOS? 'X': null);
        $hoja1->setCellValue('DestinoRefEmer', $this->IdDestinoAsegurado==DestinoAsegurado::REF_EMER? 'X': null);
        $hoja1->setCellValue('DestinoRefCe', $this->IdDestinoAsegurado==DestinoAsegurado::REF_CE? 'X': null);
        $hoja1->setCellValue('DestinoRefApoyoDx', $this->IdDestinoAsegurado==DestinoAsegurado::REF_APOYO_DX? 'X': null);
        $hoja1->setCellValue('DestinoContraRef', $this->IdDestinoAsegurado==DestinoAsegurado::CONTRA_REF? 'X': null);
        $hoja1->setCellValue('DestinoFallecido', $this->IdDestinoAsegurado==DestinoAsegurado::FALLECIDO? 'X': null);
        $hoja1->setCellValue('DestinoCorteAdmin', $this->IdDestinoAsegurado==DestinoAsegurado::CORTE_ADMIN? 'X': null);


        $responsable = $this->fuaResponsable;

        $hoja1->setCellValue('ResponsableDni', $responsable->NumeroDocumento);
        $hoja1->setCellValue('ResponsableNombre', $responsable->Empleado->ApellidosNombres);
        $hoja1->setCellValue('ResponsableColegiatura', $responsable->Colegiatura);
        $hoja1->setCellValue('ResponsableTipoPersonal', $responsable->IdTipoPersonal);
        $hoja1->setCellValue('ResponsableEspecialidad', $responsable->Especialidad->Descripcion);
        $hoja1->setCellValue('ResponsableRne', $responsable->Rne);
        $hoja1->setCellValue('ResponsableEgresado', $responsable->EsEgresado? 'X': null);

        $this->agregarDiagnosticos($this->FuaAtencionDiagnosticos, $hoja1);
        $this->agregarMedicamentos($this->FuaAtencionMedicamentos, $hoja1);
        $this->agregarInsumos($this->FuaAtencionInsumos, $hoja1);
        $this->agregarProcedimientos($this->FuaAtencionProcedimientos, $hoja1);





        // Guardar cambios en el archivo
        $writer = new Xlsx($spreadsheet);
        // $writer->save( __DIR__. '\\MiFua.xlsx');

        $path = storage_path("app/sis/fuas/FUA-$this->IdFuaAtencion.xlsx");

        $writer->save($path);
        return $path;
    }

    public function agregarDiagnosticos($items, $hoja)
    {
        $inicioDx = $hoja->getCell('InicioDx');
        // Obtener el número de fila y columna de la celda "InicioDx"
        $inicioFila = $inicioDx->getRow();
        $fila = $inicioFila + 2;
        foreach ($items as $key => $dx) {
            $hoja->setCellValue('A'.$fila, $key+1);
            $hoja->setCellValue('C'.$fila, $dx->Diagnostico->Descripcion);

            if( $dx->TipoIE=='I'){
                $hoja->setCellValue('AK'.$fila, $dx->TipoDPR=='P'? 'X': null);
                $hoja->setCellValue('AM'.$fila, $dx->TipoDPR=='D'? 'X': null);
                $hoja->setCellValue('AO'.$fila, $dx->TipoDPR=='R'? 'X': null);
                $hoja->setCellValue('AQ'.$fila, $dx->CodigoDx);
            }

            if($dx->TipoIE=='E') {
                $hoja->setCellValue('AT'.$fila, $dx->TipoDPR=='D'? 'X': null);
                $hoja->setCellValue('AV'.$fila, $dx->TipoDPR=='R'? 'X': null);
                $hoja->setCellValue('AX'.$fila, $dx->CodigoDx);
            }
            $fila++;
        }
    }

    public function agregarProcedimientos($items, $hoja)
    {
        $nroFilas = (int) ceil($items->count()/2);

        $fila = $hoja->getCell('IndexProc')->getRow()+2;

        for ($i=0; $i <$nroFilas-1 ; $i++) {
            $hoja->insertNewRowBefore($fila);

            $hoja->mergeCells("A$fila:C$fila");
            $hoja->mergeCells("D$fila:R$fila");
            $hoja->mergeCells("S$fila:T$fila");
            $hoja->mergeCells("U$fila:V$fila");
            $hoja->mergeCells("W$fila:X$fila");
            $hoja->mergeCells("Y$fila:Z$fila");

            $hoja->mergeCells("AA$fila:AC$fila");
            $hoja->mergeCells("AD$fila:AR$fila");
            $hoja->mergeCells("AS$fila:AT$fila");
            $hoja->mergeCells("AU$fila:AV$fila");
            $hoja->mergeCells("AW$fila:AX$fila");
            $hoja->mergeCells("AY$fila:AZ$fila");
        }

        $index = 0;
        $col = 1; //1 o 2
        $fila = $fila-1;
        foreach($items as $item)
        {
            if($col == 1){
                $hoja->setCellValue('A'.($fila+$index), $item->Codigo);
                $hoja->setCellValue('D'.($fila+$index), $item->Producto->Nombre);
                $hoja->setCellValue('S'.($fila+$index), $item->CantidadPrescrita);
                $hoja->setCellValue('U'.($fila+$index), $item->CantidadEjecutada);
                $hoja->setCellValue('W'.($fila+$index), $item->NumeroDx);
                $hoja->setCellValue('Y'.($fila+$index), $item->Resultado);
            }
            if($col == 2){
                $hoja->setCellValue('AA'.($fila+$index), $item->Codigo);
                $hoja->setCellValue('AD'.($fila+$index), $item->Producto->Nombre);
                $hoja->setCellValue('AS'.($fila+$index), $item->CantidadPrescrita);
                $hoja->setCellValue('AU'.($fila+$index), $item->CantidadEjecutada);
                $hoja->setCellValue('AW'.($fila+$index), $item->NumeroDx);
                $hoja->setCellValue('AY'.($fila+$index), $item->Resultado);
            }

            $index++;
            if($index==$nroFilas){
                $index = 0;
                $col = 2;
            }
        }
    }

    public function agregarMedicamentos($items, $hoja)
    {
        $filasAdicionales = (int) ceil($items->count()/2) - 1;

        $fila = $hoja->getCell('IndexMed')->getRow()+2;

        for ($i=0; $i < $filasAdicionales; $i++) {
            $hoja->insertNewRowBefore($fila);

            $hoja->mergeCells("A$fila:C$fila");
            $hoja->mergeCells("D$fila:T$fila");
            $hoja->mergeCells("U$fila:V$fila");
            $hoja->mergeCells("W$fila:X$fila");
            $hoja->mergeCells("Y$fila:Z$fila");

            $hoja->mergeCells("AA$fila:AC$fila");
            $hoja->mergeCells("AD$fila:AT$fila");
            $hoja->mergeCells("AU$fila:AV$fila");
            $hoja->mergeCells("AW$fila:AX$fila");
            $hoja->mergeCells("AY$fila:AZ$fila");
        }

        $index = 0;
        $col = 1; //1 o 2
        $fila = $fila-1;
        foreach($items as $item)
        {
            if($col == 1){
                $hoja->setCellValue('A'.($fila+$index), $item->Codigo);
                $hoja->setCellValue('D'.($fila+$index), $item->Producto->Nombre);
                $hoja->setCellValue('U'.($fila+$index), $item->CantidadPrescrita);
                $hoja->setCellValue('W'.($fila+$index), $item->CantidadEntregada);
                $hoja->setCellValue('Y'.($fila+$index), $item->NumeroDx);
            }
            if($col == 2){
                $hoja->setCellValue('AA'.($fila+$index), $item->Codigo);
                $hoja->setCellValue('AD'.($fila+$index), $item->Producto->Nombre);
                $hoja->setCellValue('AU'.($fila+$index), $item->CantidadPrescrita);
                $hoja->setCellValue('AW'.($fila+$index), $item->CantidadEntregada);
                $hoja->setCellValue('AY'.($fila+$index), $item->NumeroDx);
            }

            $index++;
            if($index==$filasAdicionales+1){
                $index = 0;
                $col = 2;
            }
        }
    }

    public function agregarInsumos($items, $hoja)
    {
        $filasAdicionales = (int) ceil($items->count()/2) - 1;

        $fila = $hoja->getCell('IndexMed')->getRow()+2;

        for ($i=0; $i < $filasAdicionales; $i++) {
            $hoja->insertNewRowBefore($fila);

            $hoja->mergeCells("A$fila:C$fila");
            $hoja->mergeCells("D$fila:T$fila");
            $hoja->mergeCells("U$fila:V$fila");
            $hoja->mergeCells("W$fila:X$fila");
            $hoja->mergeCells("Y$fila:Z$fila");

            $hoja->mergeCells("AA$fila:AC$fila");
            $hoja->mergeCells("AD$fila:AT$fila");
            $hoja->mergeCells("AU$fila:AV$fila");
            $hoja->mergeCells("AW$fila:AX$fila");
            $hoja->mergeCells("AY$fila:AZ$fila");
        }

        $index = 0;
        $col = 1; //1 o 2
        $fila = $fila-1;
        foreach($items as $item)
        {
            if($col == 1){
                $hoja->setCellValue('B'.($fila+$index), $item->Codigo);
                $hoja->setCellValue('D'.($fila+$index), $item->Producto->Nombre);
                $hoja->setCellValue('U'.($fila+$index), $item->CantidadPrescrita);
                $hoja->setCellValue('V'.($fila+$index), $item->CantidadEntregada);
                $hoja->setCellValue('Y'.($fila+$index), $item->NumeroDx);
            }
            if($col == 2){
                $hoja->setCellValue('AA'.($fila+$index), $item->Codigo);
                $hoja->setCellValue('AD'.($fila+$index), $item->Producto->Nombre);
                $hoja->setCellValue('AU'.($fila+$index), $item->CantidadPrescrita);
                $hoja->setCellValue('AW'.($fila+$index), $item->CantidadEntregada);
                $hoja->setCellValue('AY'.($fila+$index), $item->NumeroDx);
            }

            $index++;
            if($index==$filasAdicionales+1){
                $index = 0;
                $col = 2;
            }
        }
    }
}
