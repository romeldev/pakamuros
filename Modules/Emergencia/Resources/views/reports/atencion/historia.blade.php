@extends('emergencia::layouts.bootstrap')

@section('title')
    Historia
@endsection

@section('content')

@php
    $paciente = $atencion->paciente;
    $triaje = $atencion->triajeIngreso;
    $sv = $triaje->ingreso->signosVitales;

    $sisFiliacion = $atencion->datosAdicionales->sisFiliacion;

    $codigoAsegurado = $sisFiliacion->CodigoAsegurado;

    $blank = '<div style="height:25px; width:100px; background-color:white;"></div>';

    $historia = $atencion->historiaEmergencia;

    $sv = $historia->SignosVitales?? [];
    $diagnosticosIngreso = $historia->DiagnosticosIngreso?? [];
    $diagnosticosEgreso = $historia->DiagnosticosEgreso?? [];
    $prescripcion = $historia->Prescripcion?? [];
    $anamnesis = $historia->Anamnesis?? [];
    $ef = $historia->ExamenFisico?? [];
    $examenesAuxiliares = $historia->ExamenesAuxiliares?? [];
    $tratamiento = $historia->Tratamiento?? [];
    $interconsultas = $historia->Interconsultas?? [];
    $procMedQuir = $historia->ProcMedQuir?? [];
@endphp

<style>

</style>

<div class="row">
    <div class="col-xs-12 text-center text-bold" style="font-size: 18px; margin-bottom: 20px">
        <span>HISTORIA CLÍNICA DE EMERGENCIA</span>
    </div>

    {{-- Datos Admision --}}
    <div class="col-xs-6">
        <table class="table table-condensed noborder" style="margin-bottom: 0px;">
            <tr>
                <th width="180px;">Cuenta</th>
                <td>{{ $atencion->IdCuenta }}</td>
            </tr>
            <tr>
                <th width="180px;">Financiamiento</th>
                <td>{{ $atencion->FuenteFinanciamiento->Descripcion }}</td>
            </tr>
            <tr>
                <th>Apellidos y Nombres</th>
                <td>{{ $paciente->ApellidosNombres }}</td>
            </tr>
            <tr>
                <th>Fecha Ingreso</th>
                <td>{{ $atencion->FechaIngreso->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <th>Hora Ingreso</th>
                <td>{{ $atencion->HoraIngreso }}</td>
            </tr>
            <tr>
                <th>Consultorio Medico</th>
                <td>{{ $atencion->ServicioIngreso->Nombre }}</td>
            </tr>
            <tr>
                <th>Prioridad</th>
                <td>{{ $atencion->Gravedad->Descripcion }}</td>
            </tr>
            <tr>
                <th>Acompañante</th>
                <td>{{ $atencion->DatosAdicionales->NombreAcompaniante }}</td>
            </tr>
            <tr>
                <th>Codigo del asegurado</th>
                <td>{{ $codigoAsegurado }}</td>
            </tr>
        </table>
    </div>

    {{-- Datos Paciente --}}
    <div class="col-xs-6">
        <table class="table table-condensed noborder" style="margin-bottom: 0px">
            <tr>
                <th width="140px;">Nro Historia</th>
                <td>{{ $paciente->NroHistoriaClinica }}</td>
            </tr>
            <tr>
                <th>{{ $paciente->DocIdentidad->Descripcion }}</th>
                <td>{{ $paciente->NroDocumento }}</td>
            </tr>
            <tr>
                <th>Sexo</th>
                <td>{{ $paciente->Sexo->Descripcion }}</td>
            </tr>
            <tr>
                <th>Edad</th>
                <td>{{ $paciente->EdadText }}</td>
            </tr>
            <tr>
                <th>F.Nacimiento</th>
                <td>{{ $paciente->FechaNacimiento? $paciente->FechaNacimiento->format('d/m/Y'): null }}</td>
            </tr>

            <tr>
                <th>Telefono</th>
                <td>{{ $paciente->Telefono }}</td>
            </tr>

            <tr>
                <th>Ubigeo</th>
                <td>{{ $paciente->UbigeoDomicilio }}</td>
            </tr>
            <tr>
                <th>C.Poblado</th>
                <td>{{ $paciente->CentroPobladoDomicilio->Nombre }}</td>
            </tr>
            <tr>
                <th>Direccion</th>
                <td>{{ $paciente->DireccionDomicilio }}</td>
            </tr>

        </table>
    </div>
</div>

<div class="row page">
    <!-- ANAMNESIS/ENFERMEDAD ACTUAL -->
    <div class="col-xs-12 historia-col">
        <table class="table table-condensed">
            <tr>
                <th colspan="2">ANAMNESIS / ENFERMEDAD ACTUAL</th>
            </tr>
            <tr>
                <th width="160">Motivo de consulta:</th>
                <td>{{ $anamnesis['Motivo']?? '' }}</td>
            </tr>
            <tr>
                <th>Tiempo de enfermedad:</th>
                <td>{{ $anamnesis['TiempoEnfermedad']?? '' }}</td>
            </tr>
            <tr>
                <th>Relato:</th>
                <td>{{ $anamnesis['Relato']?? '' }}</td>
            </tr>
        </table>
    </div>

    <!-- ANTECEDENTES IMPORTANTES -->
    <div class="col-xs-6 historia-col">
        <table class="table table-condensed">
            <tr>
                <th>ANTECEDENTES IMPORTANTES</th>
            </tr>
            <tr>
                <td>{{ $historia->Antecedentes?? '.' }}</td>
            </tr>
        </table>
    </div>
    
    <!-- RAMS/TRANSFUSIONES -->
    <div class="col-xs-6 historia-col">
        <table class="table table-condensed">
            <tr>
                <th width="130">RAMS</th>
                <td>{{$historia->Rams}}</td>
            </tr>
            <tr>
                <th>TRANSFUSIONES</th>
                <td>{{$historia->Transfusiones}}</td>
            </tr>
        </table>
    </div>
    
    <!-- SIGNOS VITALES -->
    <div class="col-xs-12 historia-col">
        <table class="table table-condensed table-bordered">
            <tr>
                <th colspan="7">SIGNOS VITALES</th>
            </tr>
            <tr>
                <th class="text-center">PA</th>
                <th class="text-center">FC</th>
                <th class="text-center">FR</th>
                <th class="text-center">SATO2</th>
                <th class="text-center">TEMP</th>
                <th class="text-center">PESO</th>
                <th class="text-center">TALLA</th>
            </tr>
            <tr class="text-center">
                <td>{{ $sv['Presion']?? '-' }}</td>
                <td>{{ $sv['Fc']?? '-' }}</td>
                <td>{{ $sv['Fr']?? '-' }}</td>
                <td>{{ $sv['Sato2']?? '-' }}</td>
                <td>{{ $sv['Temp']?? '-' }}</td>
                <td>{{ $sv['Peso']?? '-' }}</td>
                <td>{{ $sv['Talla']?? '-' }}</td>
            </tr>
        </table>
    </div>

    <!-- EXAMEN FISICO -->
    <div class="col-xs-12 historia-col">
        <table class="table table-condensed">
            <tr>
                <th colspan="2">EXAMEN FISICO:</th>
            </tr>
            <tr>
                <th width="160">General:</th>
                <td>{{ $ef['EFGeneral']?? '' }}</td>
            </tr>
            <tr>
                <th>Respiratorio:</th>
                <td>{{ $ef['EFRespiratorio']?? '' }}</td>
            </tr>
            <tr>
                <th>Cardiovascular:</th>
                <td>{{ $ef['EFCardiovascular']?? '' }}</td>
            </tr>
            <tr>
                <th>Abdomen:</th>
                <td>{{ $ef['EFAbdomen']?? '' }}</td>
            </tr>
            <tr>
                <th>Neurologico:</th>
                <td>{{ $ef['EFNeurologico']?? '' }}</td>
            </tr>
            <tr>
                <th>Genitourinario:</th>
                <td>{{ $ef['EFGenitourinario']?? '' }}</td>
            </tr>
            <tr>
                <th>Otros:</th>
                <td>{{ $ef['Otros']?? '' }}</td>
            </tr>
        </table>
    </div>
    
    <!-- DIAGNOSTICOS DE INGRESO -->
    <div class="col-xs-12 historia-col">
        <table class="table table-condensed table-bordered">
            <tr>
                <th colspan="5">DIAGNOSTICOS INGRESO</th>
            </tr>
            <tr>
                <th width="80" class="text-center">CIE-10</th>
                <th>DESCRIPCION</th>
                <th width="35" class="text-center">D</th>
                <th width="35" class="text-center">P</th>
                <th width="35" class="text-center">R</th>
            </tr>

            @foreach ($diagnosticosIngreso as $item)
                <tr class="text-center">
                    <td>{{ $item['Codigo'] }}</td>
                    <td class="text-left">{{ $item['Descripcion'] }}</td>
                    <td>
                        {{$item['SubClasificacionCodigo']=='D'? 'X': ''}}
                    </td>
                    <td>
                        {{$item['SubClasificacionCodigo']=='P'? 'X': ''}}
                    </td>
                    <td>
                        {{$item['SubClasificacionCodigo']=='R'? 'X': ''}}
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
</div>

<div class="row page">
    <!-- EXAMENES AUXILIARES -->
    <div class="col-xs-12 historia-col">
        <table class="table table-condensed">
            <tr>
                <th colspan="5">EXAMENES AUXILIARES</th>
            </tr>
            <tr class="text-center">
                <th width="80" class="text-center">CODIGO</th>
                <th>DESCRIPCION</th>
                <th width="200" class="text-center">AREA</th>
                <th width="105" class="text-center">CANTIDAD</th>
            </tr>

            @foreach ($examenesAuxiliares as $item)
                <tr class="text-center">
                    <td>{{ $item['Codigo'] }}</td>
                    <td class="text-left">{{ $item['Descripcion'] }}</td>
                    <td>{{ $item['Area'] }}</td>
                    <td>{{ $item['Cantidad'] }}</td>
                </tr>
            @endforeach
        </table>
    </div>
    
    <!-- TRATAMIENTO -->
    <div class="col-xs-12 historia-col">
        <table class="table table-condensed">
            <tr>
                <th colspan="2">TRATAMIENTO</th>
            </tr>
            @foreach ($tratamiento as $key => $item)
                <tr class="text-center">
                    <td width="35">{{ $key+1 }}</td>
                    <td class="text-left">{{ $item }}</td>
                </tr>
            @endforeach
        </table>
    </div>
    
    <!-- INTERCONSULTAS SOLICITADAS/REALIZADAS -->
    <div class="col-xs-12 historia-col">
        <table class="table table-condensed">
            <tr>
                <th colspan="2">INTERCONSULTAS SOLICITADAS/REALIZADAS</th>
            </tr>
            <tr class="text-center">
                <th>ESPECIALIDAD</th>
                <th width="200">MOTIVO</th>
            </tr>
            @foreach ($interconsultas as $item)
                <tr class="text-center">
                    <td class="text-left">{{ $item['Especialidad'] }}</td>
                    <td class="text-left">{{ $item['Motivo'] }}</td>
                </tr>
            @endforeach
        </table>
    </div>
   
    <!-- PROCEDIMIENTOS MEDICOS - QUIRURGICOS QUE SE REALIZARON -->
    <div class="col-xs-12 historia-col">
        <table class="table table-condensed">
            <tr class="text-center">
                <th colspan="2">
                    PROCEDIMIENTOS MEDICOS - QUIRURGICOS QUE SE REALIZARON
                </th>
            </tr>
            @foreach ($procMedQuir as $key => $item)
                <tr class="text-center" v-for="(item, key) in form.ProcMedQuir" :key="key">
                    <td width="35">{{ $key+1 }}</td>
                    <td class="text-left">{{ $item }}</td>
                </tr>
            @endforeach
        </table>
    </div>
    
    <!-- DIAGNOSTICOS DE EGRESO -->
    <div class="col-xs-12 historia-col">
        <table class="table table-condensed table-bordered">
            <tr>
                <th colspan="5">DIAGNOSTICOS EGRESO</th>
            </tr>
            <tr class="text-center">
                <th width="80" class="text-center">CIE-10</th>
                <th>DESCRIPCION</th>
                <th width="35" class="text-center">D</th>
                <th width="35" class="text-center">P</th>
                <th width="35" class="text-center">R</th>
            </tr>

            @foreach ($diagnosticosEgreso as $item)
                <tr class="text-center">
                    <td>{{ $item['Codigo'] }}</td>
                    <td class="text-left">{{ $item['Descripcion'] }}</td>
                    <td>
                        {{$item['SubClasificacionCodigo']=='D'? 'X': ''}}
                    </td>
                    <td>
                        {{$item['SubClasificacionCodigo']=='P'? 'X': ''}}
                    </td>
                    <td>
                        {{$item['SubClasificacionCodigo']=='R'? 'X': ''}}
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
    
    <!-- DESTINO DE EGRESADO, FECHA ALTA -->
    <div class="col-xs-12 historia-col">
        <table class="table table-condensed">
            <tr>
                <th>DESTINO DE EGRESADO</th>
                <th>FECHA DE ALTA</th>
            </tr>
            <tr>
                <td>{{ $historia->DestinoAtencion->Descripcion?? '-' }}</td>
                <td>{{ $historia->FechaAlta? $historia->FechaAlta->format('Y-m-d h:i A'): '-' }}</td>
            </tr>
        </table>
    </div>


    <div class="col-xs-12 text-center" style="background:none; margin-top: 80px;">
        <span class="text-bold" style="border-top: 1px solid black">
            {{ $historia->Medico->Empleado->ApellidosNombres }} <br>
        </span>
        Médico Responsable
    </div>
</div>

@endsection

<style>
    th, td {
        padding: 2px !important;
    }
    .historia-col {
        margin-top: 20px;
    }
</style>

{{-- <script type="text/javascript">
    window.onload = function() { window.print(); }
</script> --}}
