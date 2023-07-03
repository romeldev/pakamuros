<?php

namespace Modules\SISPRO\Traits;

use App\SIGH\Models\Maestra\Sexo;
use Illuminate\Support\Facades\Storage;
use Modules\SISPRO\Models\FuaAtencion;
use Modules\SISPRO\Models\Maestra\DestinoAsegurado;
use Modules\SISPRO\Models\Maestra\LugarAtencion;
use Modules\SISPRO\Models\Maestra\TipoAtencion;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

trait FuaGenerateExcel
{
    public function fileExcel()
    {
        return Storage::path("public\FUA-$this->IdFuaAtencion.xlsx");
    }

    public function generateExcel()
    {
        $spreadsheet = IOFactory::load('C:/laragon/www/FormatoPrueba.xlsx');

        $hoja1 = $spreadsheet->getSheet(0);

        $hoja1->setCellValue('NroCuenta', $this->Atencion->IdCuenta);

        $hoja1->setCellValue('FuaDisa', $this->FuaDisa);
        $hoja1->setCellValue('FuaLote', $this->FuaLote);
        $hoja1->setCellValue('FuaNumero', $this->FuaNumero);

        $hoja1->setCellValue('CodigoIpress', $this->IpressRenaes);
        $hoja1->setCellValue('NombreIpress', $this->Ipress->Nombre);

        $hoja1->setCellValue('DeLaIpress', $this->PersonalAtiende==FuaAtencion::PA_IPRESS? 'X' : null);
        $hoja1->setCellValue('Itinerante', $this->PersonalAtiende==FuaAtencion::PA_ITINERANTE? 'X' : null);
        $hoja1->setCellValue('OfertaFlexible', $this->PersonalAtiende==FuaAtencion::PA_OFERTAFLEX? 'X' : null);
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
        $hoja1->setCellValue('Etnia', $this->Etnia->Nombre);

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
        

        // $hoja1->setCellValue('MedicoDni', $fuaAtencion->FuaMedicoDNI);
        // $hoja1->setCellValue('MedicoNombre', $fuaAtencion->FuaMedico);
        // $hoja1->setCellValue('MedicoColegiatura', $fuaAtencion->medicoAtiende->Colegiatura);
        // $hoja1->setCellValue('PersonaAtiende', $fuaAtencion->FuaPersonalQatiende);


        $this->agregarDiagnosticos($this->FuaAtencionDiagnosticos, $hoja1);
        $this->agreagarInsumos($this->fuaAtencionMedicamentos, $hoja1);
        $this->agreagarProcedimientos($this->FuaAtencionProcedimientos, $hoja1);


        // $hoja2 = $spreadsheet->getSheet(1);
        // $procedimientos = $atencion->FuaAtencionPros;
        // $insumos = $atencion->FuaAtencionInss;
        // $this->agreagarInsumos($insumos, $hoja2);
        // $this->agreagarProcedimientos($procedimientos, $hoja2);


        // Guardar cambios en el archivo
        $writer = new Xlsx($spreadsheet);
        // $writer->save( __DIR__. '\\MiFua.xlsx');

        $path = storage_path("app/public/FUA-$this->IdFuaAtencion.xlsx");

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
            $hoja->setCellValue('B'.$fila, $key+1);
            $hoja->setCellValue('D'.$fila, $dx->Diagnostico->Descripcion);

            if( $dx->DxTipoIE=='I'){
                $hoja->setCellValue('AM'.$fila, $dx->TipoDPR=='P'? 'X': null);
                $hoja->setCellValue('AO'.$fila, $dx->TipoDPR=='D'? 'X': null);
                $hoja->setCellValue('AQ'.$fila, $dx->TipoDPR=='R'? 'X': null);
                $hoja->setCellValue('AS'.$fila, $dx->CodigoDx);
            }

            if($dx->DxTipoIE=='E') {
                $hoja->setCellValue('AV'.$fila, $dx->TipoDPR=='D'? 'X': null);
                $hoja->setCellValue('AX'.$fila, $dx->TipoDPR=='R'? 'X': null);
                $hoja->setCellValue('AZ'.$fila, $dx->CodigoDx);
            }
            $fila++;
        }
    }

    public function agreagarProcedimientos($items, $hoja)
    {
        $nroFilas = (int) ceil($items->count()/2);

        $fila = $hoja->getCell('IndexProc')->getRow()+2;

        for ($i=0; $i <$nroFilas-1 ; $i++) {
            $hoja->insertNewRowBefore($fila);

            $hoja->mergeCells("B$fila:D$fila");
            $hoja->mergeCells("E$fila:S$fila");
            $hoja->mergeCells("T$fila:U$fila");
            $hoja->mergeCells("V$fila:W$fila");
            $hoja->mergeCells("X$fila:Y$fila");
            $hoja->mergeCells("Z$fila:AA$fila");

            $hoja->mergeCells("AB$fila:AD$fila");
            $hoja->mergeCells("AE$fila:AS$fila");
            $hoja->mergeCells("AT$fila:AU$fila");
            $hoja->mergeCells("AV$fila:AW$fila");
            $hoja->mergeCells("AX$fila:AY$fila");
            $hoja->mergeCells("AZ$fila:BA$fila");
        }

        $index = 0;
        $col = 1; //1 o 2
        $fila = $fila-1;
        foreach($items as $item)
        {
            if($col == 1){
                $hoja->setCellValue('B'.($fila+$index), $item->Codigo);
                $hoja->setCellValue('E'.($fila+$index), $item->Producto->Nombre);
                $hoja->setCellValue('T'.($fila+$index), $item->CantidadPrescrita);
                $hoja->setCellValue('X'.($fila+$index), $item->DxNumero);
            }
            if($col == 2){
                $hoja->setCellValue('AB'.($fila+$index), $item->Codigo);
                $hoja->setCellValue('AE'.($fila+$index), $item->Producto->Nombre);
                $hoja->setCellValue('AT'.($fila+$index), $item->CantidadPrescrita);
                $hoja->setCellValue('AX'.($fila+$index), $item->DxNumero);
            }

            $index++;
            if($index==$nroFilas){
                $index = 0;
                $col = 2;
            }
        }
    }

    public function agreagarInsumos($items, $hoja)
    {
        $nroFilas = (int) ceil($items->count()/2);

        $fila = $hoja->getCell('IndexIns')->getRow()+2;

        for ($i=0; $i <$nroFilas-1 ; $i++) {
            $hoja->insertNewRowBefore($fila);

            $hoja->mergeCells("B$fila:D$fila");
            $hoja->mergeCells("E$fila:U$fila");
            $hoja->mergeCells("V$fila:W$fila");
            $hoja->mergeCells("X$fila:Y$fila");
            $hoja->mergeCells("Z$fila:AA$fila");

            $hoja->mergeCells("AB$fila:AD$fila");
            $hoja->mergeCells("AE$fila:AU$fila");
            $hoja->mergeCells("AV$fila:AW$fila");
            $hoja->mergeCells("AX$fila:AY$fila");
            $hoja->mergeCells("AZ$fila:BA$fila");
        }

        $index = 0;
        $col = 1; //1 o 2
        $fila = $fila-1;
        foreach($items as $item)
        {
            if($col == 1){
                $hoja->setCellValue('B'.($fila+$index), $item->Codigo);
                $hoja->setCellValue('E'.($fila+$index), $item->Producto->Nombre);
                $hoja->setCellValue('V'.($fila+$index), $item->CantidadPrescrita);
                $hoja->setCellValue('X'.($fila+$index), $item->CantidadEntregada);
                $hoja->setCellValue('Z'.($fila+$index), $item->DxNumero);
            }
            if($col == 2){
                $hoja->setCellValue('AB'.($fila+$index), $item->Codigo);
                $hoja->setCellValue('AE'.($fila+$index), $item->Producto->Nombre);
                $hoja->setCellValue('AV'.($fila+$index), $item->CantidadPrescrita);
                $hoja->setCellValue('AX'.($fila+$index), $item->CantidadEntregada);
                $hoja->setCellValue('AZ'.($fila+$index), $item->DxNumero);
            }

            $index++;
            if($index==$nroFilas){
                $index = 0;
                $col = 2;
            }
        }
    }
}
