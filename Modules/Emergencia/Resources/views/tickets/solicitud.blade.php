@extends('emergencia::layouts.ticket2')

@section('content')

    <style>
        ul {
            padding-left: 20px;
            /* list-style-type: none; */
        }
    </style>

    @include('emergencia::tickets.header')

    @php
        $solicitudes = $atencion->solicitudesProcedimientos()->orderBy('IdSolicitudProc', 'desc')->get();
        $fistItem = $solicitudes->first();
        $IdOrden = $fistItem? $fistItem->IdSolicitudProc: null;
    @endphp

    <p class="text-center"><strong>ORDEN MEDICA</strong></p>
    <p class="info">Servicio: PROEDIMIENTOS</p>
    <p class="info">F.Atencion: {{ $atencion->FechaHoraIngreso->format('d/m/Y H:i') }}</p>
    <p class="info">
        <span>Ord.Med: {{ $IdOrden }}</span>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <span>Cuenta: {{ $atencion->IdCuentaAtencion }}</span>
    </p>
    <p class="info">Consultorio: {{ $atencion->servicioIngreso->Nombre }}</p>
    <p class="info">Prof.Salud: {{ $atencion->medicoIngreso->empleado->ApellidosNombres }}</p>
    <p class="info">Paciente: {{ $atencion->paciente->ApellidosNombres }}</p>
    <p class="info">Tipo Plan: {{ $atencion->tipoFinanciamiento->Descripcion }}</p>

    <p class="info">
        <span>Nro.Doc: {{ $atencion->paciente->NroDocumento }}</span>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <span>Edad: {{ $atencion->paciente->EdadText }}</span>
    </p>

    <table class="table table-condensed">
        <thead>
            <tr>
                <th>CONCEPTO</th>
                <th class="text-right">CANT</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($solicitudes as $detalle)
            <tr>
                <td>{{ $detalle->producto->Nombre }}</td>
                <td class="text-right">{{ $detalle->Cantidad }}</td>
            </tr>

            @if (trim($detalle->Observación)!='')
            <tr>
                <td colspan="2">{{ $detalle->Observación }}</td>
            </tr>
            @endif
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" class="text-right">Fecha {{ now()->format('d/m/Y H:i') }}</td>
            </tr>
        </tfoot>
    </table>

    <p class="text-center">
        <b>Conserve su TIKET-CENTRAL</b>
    </p>
@endsection
