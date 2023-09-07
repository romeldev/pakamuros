@extends('emergencia::layouts.ticket')

@section('content')

    <style>
        ul {
            padding-left: 20px;
            /* list-style-type: none; */
        }
    </style>


    @php
        // dd($receta->toArray());
    @endphp

    @include('emergencia::tickets.header')

    <p class="text-center"><strong>{{ $title }}</strong></p>
    <p class="info">Servicio: {{ $receta->servicio->Nombre }}</p>
    <p class="info">F.Atencion: {{ $receta->atencion->FechaHoraIngreso->format('d/m/Y H:i') }}</p>
    <p class="info">
        <span>{{ $subTitle }}: {{ $receta->idReceta }}</span>
        &nbsp;&nbsp;&nbsp;
        <span>Cuenta: {{ $receta->idCuentaAtencion }}</span>
        &nbsp;&nbsp;&nbsp;
        <span>H: {{ $receta->atencion->paciente->NroHistoriaClinica }}</span>
    </p>
    <p class="info">Consultorio: {{ $receta->servicio->Nombre }}</p>
    <p class="info">Prof.Salud: {{ $receta->medico->empleado->ApellidosNombres }}</p>
    <p class="info">Paciente: {{ $receta->atencion->paciente->ApellidosNombres }}</p>
    <p class="info">Tipo Plan: {{ $receta->atencion->tipoFinanciamiento->Descripcion }}</p>

    <p class="info">
        <span>Nro.Doc: {{ $receta->atencion->paciente->NroDocumento }}</span>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <span>Edad: {{ $receta->atencion->paciente->EdadText }}</span>
    </p>

    <ul>
        @foreach ($receta->atencion->diagnosticos()->with('diagnostico')->get() as $item)
            <li>{{ $item->diagnostico->Descripcion }}</li>
        @endforeach
    </ul>

    <table class="table table-condensed">
        <thead>
            <tr>
                <th>CONCEPTO</th>
                <th class="text-right">CANT</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($receta->detalles as $detalle)
            <tr>
                <td>{{ $detalle->item->Nombre }}</td>
                <td class="text-right">{{ $detalle->CantidadPedida }}</td>
            </tr>

            @if (trim($detalle->observaciones)!='')
            <tr>
                <td colspan="2">{{ $detalle->observaciones }}</td>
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
