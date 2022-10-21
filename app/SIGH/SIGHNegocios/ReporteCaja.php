<?php

namespace App\SIGH\SIGHNegocios;

use App\Services\Procedure;
use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHCommon\Cita;
use App\SIGH\SIGHCommon\Medico;
use App\SIGH\SIGHCommon\Parametro;

class ReporteCaja {

    public function ImpresionPreCuenta($IdAtencion, $lcTipoServicio)
    {
        $atencion = Atencion::find($IdAtencion);
        $paciente = $atencion->paciente;
        $servicio = $atencion->servicioIngreso;
        $factOrdenServicio = $atencion->factOrdenServicio;
        


        // dd($atencion->toArray());

        $parametros = Parametro::all();

        $lcNombreHospital = $parametros->firstWhere('IdParametro', 205)->ValorTexto;
        $lcRUC = $parametros->firstWhere('IdParametro', 339)->ValorTexto;
        $lcDireccion = $parametros->firstWhere('IdParametro', 206)->ValorTexto;
        $lcTlefono = $parametros->firstWhere('IdParametro', 207)->ValorTexto;
        $lcImpresora = trim($parametros->firstWhere('IdParametro', 336)->ValorTexto);

        $medico = $atencion->medicoIngreso;

        $lcProfesionMedico = $medico->empleado->tipoEmpleado->Descripcion;


        $lcTurno = "";

        $rsreporte = Cita::where('IdMedico', $medico->IdMedico)->whereDate('Fecha', $atencion->FechaIngreso)->get();
        // rsreporte.Filter = "horaInicio='" & HoraIngreso & "'"
        if($rsreporte->count()){
            dd('obtener el turno del medico');
            // lnIdprograma = rsreporte!idProgramacion
            // rsreporte.Close
            // Set rsreporte = mo_ReglasDeProgMedica.ProgramacionMedicaSeleccionarXidentificador(lnIdprograma)
            // If rsreporte.RecordCount > 0 Then
            //     lnIdTurno = rsreporte.Fields!IdTurno
            //     rsreporte.Close
            //     Set rsreporte = mo_ReglasDeProgMedica.TurnosSeleccionarPorIdentificador(lnIdTurno)
            //     If rsreporte.RecordCount > 0 Then
            //         lcTurno = " (" & Trim(rsreporte!Descripcion) & ")"
            //     End If
            // End If
        }

        $mrs_Tmp = [];

        if(Parametro::select(336) == "x"){  //'solo el HRA
            // '**** Programa: se agrego campo Turno que ya no esta concatenado con la fecha  (sale en la siguiente linea)
            // '**** Programado por:Eder Yamill Palomino Espinoza
            // '**** Fecha: 06102014
            $mrs_Tmp['FechaIngreso'] = "Fecha: ".$atencion->FechaIngreso->format('d/m/Y'); //'& lcTurno
        }else{
            $mrs_Tmp['FechaIngreso'] = "Fecha: ".$atencion->FechaIngreso->format('d/m/Y')." Hr: ".$atencion->HoraIngreso; //'& lcTurno
        }


        $mrs_Tmp['Paciente'] = "Paciente: ".$paciente->ApellidosNombres;

        $mrs_Tmp['Usuario'] = "Usuario: ".auth()->user()->Nombres;

        // 'debb-09/09/2015 (inicio)
        if( Parametro::select(306) == "S"){
            $mrs_Tmp['FechaHoraImp'] = "Fecha y Hora de Impresion: ".now()->format('d/m/Y H:i');
        }else{
           $mrs_Tmp['FechaHoraImp'] = "Fecha Impres: ".now()->format('d/m/Y H:i');
        }

        $lcFichaFamiliar = "";

        // 'debb-09/09/2015 (fin)
        if( Parametro::select(277) == "S" && trim($lcFichaFamiliar) != "") {
            $mrs_Tmp['NroHistoriaClinica'] = "Ficha Familiar: ".$lcFichaFamiliar;
        }else{
            $historiaEsNueva = Procedure::HistoriaClinicaEsNueva($paciente->NroHistoriaClinica, $paciente->IdTipoNumeracion);
            if( Parametro::select(306) == "S" ){
                $mrs_Tmp['NroHistoriaClinica'] = "N° Historia: ".$paciente->NroHistoriaClinica." ".$historiaEsNueva;
            }else{
                $mrs_Tmp['NroHistoriaClinica'] = "N° Historia: ".$paciente->NroHistoriaClinica." ".$historiaEsNueva."     No Cuenta: ".$atencion->IdCuentaAtencion;
            }
        }
        $mrs_Tmp['Servicio'] = "Servicio: ".$servicio->Nombre;

        // '**** Programa: se agrego campo Especialidad que ya no esta concatenado con medico (sale en la siguiente linea)
        // '**** Programado por:Eder Yamill Palomino Espinoza
        // '**** Fecha: 06102014
        $mrs_Tmp['Medico'] = $lcProfesionMedico." - ".$medico->empleado->ApellidosNombres; //'& lcProfesionMedico
        $lcNroCola = "";
        if( $lcNroCola == ""){
            if( IsNumeric($factOrdenServicio->IdOrden)){
                $mrs_Tmp['Interconsulta'] = "Ord. Pago: ".$factOrdenServicio->IdOrden;
            }else {
                $mrs_Tmp['Interconsulta'] = "";
            }
            $mrs_Tmp['ColaTipoS'] = $lcTipoServicio;
        }else{
            if( Parametro::select(306, true) == "S"){
                $mrs_Tmp['Interconsulta'] = "Interconsulta: Si (   )             No (  )";
            }else{
                $mrs_Tmp['Interconsulta'] = "Interconsulta:           Si (   )             No (  )";
            }
            $mrs_Tmp['ColaTipoS'] = "Cupo:     ".$lcNroCola;
        }

        dd($mrs_Tmp);



        dd([
            'lcNombreHospital' => $lcNombreHospital,
            'lcRUC' => $lcRUC,
            'lcDireccion' => $lcDireccion,
            'lcTlefono' => $lcTlefono,
            'lcImpresora' => $lcImpresora,
            'lcProfesionMedico' => $lcProfesionMedico,
            'lcTurno' => $lcTurno,
        ]);

    }

}