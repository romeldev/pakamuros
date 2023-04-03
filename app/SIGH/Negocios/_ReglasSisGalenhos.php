<?php

namespace App\SIGH\Negocios;

use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\AtencionDatosAdicionales;
use App\SIGH\Models\SIS\SISFuaAtencion;
use App\SIGH\Models\SIS\SisFuaAtencionDIA;
use App\SIGH\Models\SIS\SisFuaAtencionINS;
use App\SIGH\Models\SIS\SisFuaAtencionMED;
use App\SIGH\Models\SIS\SisFuaAtencionPRO;
use App\SIGH\Models\SIS\SisFuaAtencionSMI;

class _ReglasSisGalenhos {

    Function FuaModificar(
        SISFuaAtencion $oDoSisFuaAtencion,
        array $oRsVacunasSp,
        array $oRsCpt,
        array $oRsFarmacia,
        array $ORSDX,
        String $lcInsumo,
        String $lcMedicamento,
        int $lnIdUsuario,
        int $mo_lnIdTablaLISTBARITEMS,
        String $mo_lcNombrePc,
        String $lcObservacion,
        int $lnIdAtencion
    ){
        $oDoSisFuaAtencionDIA = new SisFuaAtencionDIA();
        $oDoSisFuaAtencionINS = new SisFuaAtencionINS();
        $oDoSisFuaAtencionMED = new SisFuaAtencionMED();
        $oDoSisFuaAtencionPRO = new SisFuaAtencionPRO();
        $oDoSisFuaAtencionSMI = new SisFuaAtencionSMI();


        $sghModificar = true;

        // $oDoAtencionDatosAdicionales = New DoAtencionDatosAdicionales;

        // oConexionExterna.Open lcBuscaParametro.SeleccionaFilaParametro(sghBaseDatosExterna.sghJamo);

        Auditoria::AgregarV($lnIdUsuario, "M", $oDoSisFuaAtencion->IdCuentaAtencion, "FUA", $mo_lnIdTablaLISTBARITEMS, $mo_lcNombrePc, $lcObservacion);

        $oDoSisFuaAtencion->save();
        // if($oSisFuaAtencion->Modificar($oDoSisFuaAtencion){
        //     dd('error: $oSisFuaAtencion.Modificar');
        // }

        // 'Dx,Insumos,Medicamentos,Vacunas, Dx
        $this->FUAgrabaServIntermEnTablas(
            $oDoSisFuaAtencion,
            $oDoSisFuaAtencionDIA,
            $ORSDX,
            $oDoSisFuaAtencionINS,
            $oRsFarmacia,
            $oDoSisFuaAtencionMED,
            $oDoSisFuaAtencionSMI,
            $oRsVacunasSp,
            $oDoSisFuaAtencionPRO,
            $oRsCpt,
            $sghModificar,
            $lcInsumo,
            $lcMedicamento
        );
        // 'Actualiza DAtos Adicionales
        if($lnIdAtencion > 0){
            $oDoAtencionDatosAdicionales = AtencionDatosAdicionales::find($lnIdAtencion);
            $oDoAtencionDatosAdicionales->FuaCodigoPrestacion = $oDoSisFuaAtencion->FuaCodigoPrestacion;
            $oDoAtencionDatosAdicionales->save();
        }
        return true;
    }


    public function FUAgrabaServIntermEnTablas(
        SisFuaAtencion $oDoSisFuaAtencion,
        SisFuaAtencionDIA $oDoSisFuaAtencionDIA,
        array $ORSDX,
        SisFuaAtencionINS $oDoSisFuaAtencionINS,
        array $oRsFarmacia,
        SisFuaAtencionMED $oDoSisFuaAtencionMED,
        SisFuaAtencionSMI $oDoSisFuaAtencionSMI,
        array $oRsVacunasSp,
        SisFuaAtencionPRO $oDoSisFuaAtencionPRO,
        array $oRsCpt,
        String $mi_opcion,
        String $lcInsumo,
        String $lcMedicamento
    ){

        // 'Dx
        if($mi_opcion != 'sghAgregar') {
            // $oSisFuaAtencionDIA->SisFuaAtencionDIAeliminarPorCuenta($oDoSisFuaAtencion->IdCuentaAtencion, auth()->id());
            // ms_MensajeError = "DIA: " & oSisFuaAtencionDIA.MensajeError: GoTo ErrFuaMod
        }

        if( count($ORSDX) > 0){
            // 'oDoSisFuaAtencionDIA.ID
            $detalles = collect($ORSDX)->map(function($row) use($oDoSisFuaAtencion) {
                if( $row['DxIngreso'] != "" || $row['DxEgreso'] != ""){
                    $body = [
                        'IdCuentaAtencion' => $oDoSisFuaAtencion->IdCuentaAtencion,
                        'CabDniUsuarioRegistra' => $oDoSisFuaAtencion->CabDniUsuarioRegistra,
                        'CabFechaFuaPrimeraVez' => $oDoSisFuaAtencion->CabFechaFuaPrimeraVez,
                        'CabEstado' => $oDoSisFuaAtencion->CabEstado,
                        'CabNroEnvioAlSIS' => $oDoSisFuaAtencion->CabNroEnvioAlSIS,
                        'CabCodigoPuntoDigitacion' => $oDoSisFuaAtencion->CabCodigoPuntoDigitacion,
                        'CabCodigoUDR' => $oDoSisFuaAtencion->CabCodigoUDR,
                        'FuaDisa' => $oDoSisFuaAtencion->FuaDisa,
                        'FuaLote' => $oDoSisFuaAtencion->FuaLote,
                        'FuaNumero' => $oDoSisFuaAtencion->FuaNumero,
                        'CabOrigenDelRegistro' => $oDoSisFuaAtencion->CabOrigenDelRegistro,
                        'CabVersionAplicativo' => $oDoSisFuaAtencion->CabVersionAplicativo,
                        'CabIdentificacionPaquete' => $oDoSisFuaAtencion->CabIdentificacionPaquete,
                        'DxNumero' => $row['dxNro'],
                        'DxTipoIE' => $row['DxIngreso'] != ""? "I": ($row['DxEgreso'] != ""? "E": "T"),
                        'DxCodigo' => $row['DxEgreso'] != ""? $row['DxEgreso']: $row['DxIngreso'],
                        'DxTipoDPR' => $row['DxTipoDPR'],
                    ];
                    return new SisFuaAtencionDIA($body);
                }
            });

            dd('detalles', $detalles);

            // oDoSisFuaAtencionDIA.IdCuentaAtencion = oDoSisFuaAtencion.IdCuentaAtencion
            // oDoSisFuaAtencionDIA.CabDniUsuarioRegistra = oDoSisFuaAtencion.CabDniUsuarioRegistra
            // oDoSisFuaAtencionDIA.CabFechaFuaPrimeraVez = oDoSisFuaAtencion.CabFechaFuaPrimeraVez
            // oDoSisFuaAtencionDIA.CabEstado = oDoSisFuaAtencion.CabEstado
            // oDoSisFuaAtencionDIA.CabNroEnvioAlSIS = oDoSisFuaAtencion.CabNroEnvioAlSIS
            // oDoSisFuaAtencionDIA.CabCodigoPuntoDigitacion = oDoSisFuaAtencion.CabCodigoPuntoDigitacion
            // oDoSisFuaAtencionDIA.CabCodigoUDR = oDoSisFuaAtencion.CabCodigoUDR
            // oDoSisFuaAtencionDIA.FuaDisa = oDoSisFuaAtencion.FuaDisa
            // oDoSisFuaAtencionDIA.FuaLote = oDoSisFuaAtencion.FuaLote
            // oDoSisFuaAtencionDIA.FuaNumero = oDoSisFuaAtencion.FuaNumero
            // oDoSisFuaAtencionDIA.CabOrigenDelRegistro = oDoSisFuaAtencion.CabOrigenDelRegistro
            // oDoSisFuaAtencionDIA.CabVersionAplicativo = oDoSisFuaAtencion.CabVersionAplicativo
            // oDoSisFuaAtencionDIA.CabIdentificacionPaquete = oDoSisFuaAtencion.CabIdentificacionPaquete
            // ORSDX.MoveFirst
            // Do While Not ORSDX.EOF
            //     If $row['DxIngreso <> "" Or $row['DxEgreso <> "" Then
            //             oDoSisFuaAtencionDIA.DxNumero = $row['dxNro
            //             oDoSisFuaAtencionDIA.DxTipoIE = IIf($row['DxIngreso <> "", "I", IIf($row['DxEgreso <> "", "E", "T"))
            //             oDoSisFuaAtencionDIA.DxCodigo = Left(Trim(IIf($row['DxEgreso <> "", $row['DxEgreso, $row['DxIngreso)), 5)
            //             oDoSisFuaAtencionDIA.DxTipoDPR = IIf($row['DxIngresoDefinitivo = True, "D", IIf($row['DxEgresoDefinitivo = True, "D", _
            //                                             IIf($row['DxIngresoPresuntivo = True, "P", IIf($row['DxIngresoRepetido = True, "R", _
            //                                             IIf($row['DxEgresoRepetido = True, "R", " ")))))
            //             If Not oSisFuaAtencionDIA.Insertar(oDoSisFuaAtencionDIA) Then
            //                 ms_MensajeError = "DIA: " & oSisFuaAtencionDIA.MensajeError: GoTo ErrFuaMod
            //             End If
            //             $row['id = oDoSisFuaAtencionDIA.id
            //             ORSDX.Update
            //     End If
            //     ORSDX.MoveNext
            // Loop
        }

        // 'Insumos
        // If mi_opcion <> sghAgregar Then
        //     If oSisFuaAtencionINS.SisFuaAtencionINSeliminarPorCuenta(oDoSisFuaAtencion.IdCuentaAtencion, oDoSisFuaAtencion.IdUsuarioAuditoria) = False Then
        //     ms_MensajeError = "INS: " & oSisFuaAtencionINS.MensajeError: GoTo ErrFuaMod
        //     End If
        // End If

        // oRsFarmacia.Filter = "tipo='" & lcInsumo & "'"
        if( count($oRsFarmacia) > 0){
            // 'oDoSisFuaAtencionins.ID
            // oDoSisFuaAtencionINS.IdCuentaAtencion = oDoSisFuaAtencion.IdCuentaAtencion
            // oDoSisFuaAtencionINS.CabDniUsuarioRegistra = oDoSisFuaAtencion.CabDniUsuarioRegistra
            // oDoSisFuaAtencionINS.CabFechaFuaPrimeraVez = oDoSisFuaAtencion.CabFechaFuaPrimeraVez
            // oDoSisFuaAtencionINS.CabEstado = oDoSisFuaAtencion.CabEstado
            // oDoSisFuaAtencionINS.CabNroEnvioAlSIS = oDoSisFuaAtencion.CabNroEnvioAlSIS
            // oDoSisFuaAtencionINS.CabCodigoPuntoDigitacion = oDoSisFuaAtencion.CabCodigoPuntoDigitacion
            // oDoSisFuaAtencionINS.CabCodigoUDR = oDoSisFuaAtencion.CabCodigoUDR
            // oDoSisFuaAtencionINS.FuaDisa = oDoSisFuaAtencion.FuaDisa
            // oDoSisFuaAtencionINS.FuaLote = oDoSisFuaAtencion.FuaLote
            // oDoSisFuaAtencionINS.FuaNumero = oDoSisFuaAtencion.FuaNumero
            // oDoSisFuaAtencionINS.CabOrigenDelRegistro = oDoSisFuaAtencion.CabOrigenDelRegistro
            // oDoSisFuaAtencionINS.CabVersionAplicativo = oDoSisFuaAtencion.CabVersionAplicativo
            // oDoSisFuaAtencionINS.CabIdentificacionPaquete = oDoSisFuaAtencion.CabIdentificacionPaquete
            // oDoSisFuaAtencionINS.IdUsuarioAuditoria = oDoSisFuaAtencion.IdUsuarioAuditoria
            // oRsFarmacia.MoveFirst
            // Do While Not oRsFarmacia.EOF
            //     ORSDX.MoveFirst
            //     ORSDX.Find "DxNro=" & oRsFarmacia.Fields!dxNro
            //     oDoSisFuaAtencionINS.idTablaDx = $row['id
            //     oDoSisFuaAtencionINS.Codigo = Left(oRsFarmacia.Fields!Codigo, 5)
            //     oDoSisFuaAtencionINS.DxNumero = oRsFarmacia.Fields!dxNro
            //     oDoSisFuaAtencionINS.CantidadPrescrita = oRsFarmacia.Fields!Recetado
            //     oDoSisFuaAtencionINS.CantidadEntregada = oRsFarmacia.Fields!Cantidad
            //     oDoSisFuaAtencionINS.PrecioUnitario = oRsFarmacia.Fields!Precio
            //     If Not oSisFuaAtencionINS.Insertar(oDoSisFuaAtencionINS) Then
            //             ms_MensajeError = "INS: " & oSisFuaAtencionINS.MensajeError: GoTo ErrFuaMod
            //     End If
            //     oRsFarmacia.MoveNext
            // Loop
        }

        // 'Medicamentos
        // If oSisFuaAtencionMED.SisFuaAtencionMEDeliminarPorCuenta(oDoSisFuaAtencion.IdCuentaAtencion, oDoSisFuaAtencion.IdUsuarioAuditoria) = False Then
        //     ms_MensajeError = "INS: " & oSisFuaAtencionMED.MensajeError
        //     GoTo ErrFuaMod
        // End If
        // oRsFarmacia.Filter = "tipo='" & lcMedicamento & "'"

        if( count($oRsFarmacia) > 0){
            // 'oDoSisFuaAtencionMED.ID
            // oDoSisFuaAtencionMED.IdCuentaAtencion = oDoSisFuaAtencion.IdCuentaAtencion
            // oDoSisFuaAtencionMED.CabDniUsuarioRegistra = oDoSisFuaAtencion.CabDniUsuarioRegistra
            // oDoSisFuaAtencionMED.CabFechaFuaPrimeraVez = oDoSisFuaAtencion.CabFechaFuaPrimeraVez
            // oDoSisFuaAtencionMED.CabEstado = oDoSisFuaAtencion.CabEstado
            // oDoSisFuaAtencionMED.CabNroEnvioAlSIS = oDoSisFuaAtencion.CabNroEnvioAlSIS
            // oDoSisFuaAtencionMED.CabCodigoPuntoDigitacion = oDoSisFuaAtencion.CabCodigoPuntoDigitacion
            // oDoSisFuaAtencionMED.CabCodigoUDR = oDoSisFuaAtencion.CabCodigoUDR
            // oDoSisFuaAtencionMED.FuaDisa = oDoSisFuaAtencion.FuaDisa
            // oDoSisFuaAtencionMED.FuaLote = oDoSisFuaAtencion.FuaLote
            // oDoSisFuaAtencionMED.FuaNumero = oDoSisFuaAtencion.FuaNumero
            // oDoSisFuaAtencionMED.CabOrigenDelRegistro = oDoSisFuaAtencion.CabOrigenDelRegistro
            // oDoSisFuaAtencionMED.CabVersionAplicativo = oDoSisFuaAtencion.CabVersionAplicativo
            // oDoSisFuaAtencionMED.CabIdentificacionPaquete = oDoSisFuaAtencion.CabIdentificacionPaquete
            // oRsFarmacia.MoveFirst
            // Do While Not oRsFarmacia.EOF
            //     ORSDX.MoveFirst
            //     ORSDX.Find "DxNro=" & oRsFarmacia.Fields!dxNro
            //     oDoSisFuaAtencionMED.idTablaDx = $row['id
            //     oDoSisFuaAtencionMED.Codigo = Left(oRsFarmacia.Fields!Codigo, 5)
            //     oDoSisFuaAtencionMED.DxNumero = oRsFarmacia.Fields!dxNro
            //     oDoSisFuaAtencionMED.CantidadPrescrita = oRsFarmacia.Fields!Recetado
            //     oDoSisFuaAtencionMED.CantidadEntregada = oRsFarmacia.Fields!Cantidad
            //     oDoSisFuaAtencionMED.PrecioUnitario = oRsFarmacia.Fields!Precio
            //     If Not oSisFuaAtencionMED.Insertar(oDoSisFuaAtencionMED) Then
            //             ' ms_MensajeError = "MED: " & oSisFuaAtencionMED.MensajeError: GoTo ErrFuaMod
            //     End If
            //     oRsFarmacia.MoveNext
            // Loop
        }

        // 'SMI - Vacunas y  SP
        // If oSisFuaAtencionSMI.SisFuaAtencionSMIeliminarPorCuenta(oDoSisFuaAtencion.IdCuentaAtencion, oDoSisFuaAtencion.IdUsuarioAuditoria) = False Then
        //     ms_MensajeError = "SMI: " & oSisFuaAtencionSMI.MensajeError: GoTo ErrFuaMod
        // End If

        if( count($oRsVacunasSp) > 0){
            // 'oDoSisFuaAtencionSMI.ID
            // oDoSisFuaAtencionSMI.IdCuentaAtencion = oDoSisFuaAtencion.IdCuentaAtencion
            // oDoSisFuaAtencionSMI.CabDniUsuarioRegistra = oDoSisFuaAtencion.CabDniUsuarioRegistra
            // oDoSisFuaAtencionSMI.CabFechaFuaPrimeraVez = oDoSisFuaAtencion.CabFechaFuaPrimeraVez
            // oDoSisFuaAtencionSMI.CabEstado = oDoSisFuaAtencion.CabEstado
            // oDoSisFuaAtencionSMI.CabNroEnvioAlSIS = oDoSisFuaAtencion.CabNroEnvioAlSIS
            // oDoSisFuaAtencionSMI.CabCodigoPuntoDigitacion = oDoSisFuaAtencion.CabCodigoPuntoDigitacion
            // oDoSisFuaAtencionSMI.CabCodigoUDR = oDoSisFuaAtencion.CabCodigoUDR
            // oDoSisFuaAtencionSMI.FuaDisa = oDoSisFuaAtencion.FuaDisa
            // oDoSisFuaAtencionSMI.FuaLote = oDoSisFuaAtencion.FuaLote
            // oDoSisFuaAtencionSMI.FuaNumero = oDoSisFuaAtencion.FuaNumero
            // oDoSisFuaAtencionSMI.CabOrigenDelRegistro = oDoSisFuaAtencion.CabOrigenDelRegistro
            // oDoSisFuaAtencionSMI.CabVersionAplicativo = oDoSisFuaAtencion.CabVersionAplicativo
            // oDoSisFuaAtencionSMI.CabIdentificacionPaquete = oDoSisFuaAtencion.CabIdentificacionPaquete
            // oRsVacunasSp.MoveFirst
            // Do While Not oRsVacunasSp.EOF
            //     oDoSisFuaAtencionSMI.IntervencionesPreventivas = Left(oRsVacunasSp.Fields!intervencionP, 3)
            //     oDoSisFuaAtencionSMI.Valor = oRsVacunasSp.Fields!Valor
            //     If Not oSisFuaAtencionSMI.Insertar(oDoSisFuaAtencionSMI) Then
            //             ms_MensajeError = "SMI: " & oSisFuaAtencionSMI.MensajeError: GoTo ErrFuaMod
            //     End If
            //     oRsVacunasSp.MoveNext
            // Loop
        }

        // 'Cpt
        // If oSisFuaAtencionPRO.SisFuaAtencionPROeliminarPorCuenta(oDoSisFuaAtencion.IdCuentaAtencion, oDoSisFuaAtencion.IdUsuarioAuditoria) = False Then
        //     ms_MensajeError = "CPT: " & oSisFuaAtencionPRO.MensajeError: GoTo ErrFuaMod
        // End If

        if( count($oRsCpt) > 0){
        //     'oDoSisFuaAtencionPRO.ID
        //     oDoSisFuaAtencionPRO.IdCuentaAtencion = oDoSisFuaAtencion.IdCuentaAtencion
        //     oDoSisFuaAtencionPRO.CabDniUsuarioRegistra = oDoSisFuaAtencion.CabDniUsuarioRegistra
        //     oDoSisFuaAtencionPRO.CabFechaFuaPrimeraVez = oDoSisFuaAtencion.CabFechaFuaPrimeraVez
        //     oDoSisFuaAtencionPRO.CabEstado = oDoSisFuaAtencion.CabEstado
        //     oDoSisFuaAtencionPRO.CabNroEnvioAlSIS = oDoSisFuaAtencion.CabNroEnvioAlSIS
        //     oDoSisFuaAtencionPRO.CabCodigoPuntoDigitacion = oDoSisFuaAtencion.CabCodigoPuntoDigitacion
        //     oDoSisFuaAtencionPRO.CabCodigoUDR = oDoSisFuaAtencion.CabCodigoUDR
        //     oDoSisFuaAtencionPRO.FuaDisa = oDoSisFuaAtencion.FuaDisa
        //     oDoSisFuaAtencionPRO.FuaLote = oDoSisFuaAtencion.FuaLote
        //     oDoSisFuaAtencionPRO.FuaNumero = oDoSisFuaAtencion.FuaNumero
        //     oDoSisFuaAtencionPRO.CabOrigenDelRegistro = oDoSisFuaAtencion.CabOrigenDelRegistro
        //     oDoSisFuaAtencionPRO.CabVersionAplicativo = oDoSisFuaAtencion.CabVersionAplicativo
        //     oDoSisFuaAtencionPRO.CabIdentificacionPaquete = oDoSisFuaAtencion.CabIdentificacionPaquete
        // '       oDoSisFuaAtencionPRO.Resultado                                  'Falta preguntar el dato que se enviar�
        //     oRsCpt.MoveFirst
        //     Do While Not oRsCpt.EOF
        //         ORSDX.MoveFirst
        //         ORSDX.Find "DxNro=" & oRsCpt.Fields!dxNro
        //         oDoSisFuaAtencionPRO.idTablaDx = $row['id
        //         oDoSisFuaAtencionPRO.Codigo = Left(oRsCpt.Fields!Codigo, 15)
        //         oDoSisFuaAtencionPRO.DxNumero = oRsCpt.Fields!dxNro
        //         oDoSisFuaAtencionPRO.CantidadPrescrita = oRsCpt.Fields!Indicado
        //         oDoSisFuaAtencionPRO.CantidadEjecutada = oRsCpt.Fields!ejecutado
        //         oDoSisFuaAtencionPRO.PrecioUnitario = oRsCpt.Fields!Precio
        //         If Not oSisFuaAtencionPRO.Insertar(oDoSisFuaAtencionPRO) Then
        //                 ms_MensajeError = "MED: " & oSisFuaAtencionPRO.MensajeError: GoTo ErrFuaMod
        //         End If
        //         oRsCpt.MoveNext
        //     Loop
        }
    }
}
