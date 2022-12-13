{{-- @extends('emergencia::layouts.ticket') --}}
@extends('emergencia::layouts.simple-ticket')

@section('content')

    @include('pdf.common.header_ticket', ['logo' => false])


    @php
        $servicio = $triaje->TipoAtencion==3? 'ALTA DIRECTA': $triaje->servicio->Nombre;
        $usaCama = $triaje->servicio->EsObservacionEmergencia;
    @endphp

    <style>
        .tr-border-bottom td {
            border-bottom: 1px dotted;
        }
        .tr-border-top td {
            border-top: 1px dotted;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }


    </style>

    <br>

    <table border="0" class="table" style="border-collapse: collapse;" >
        <thead>
            <tr class="tr-border-top tr-border-bottom">
                <td colspan="4" class="text-center text-bold">
                    TRIAJE #{{ $triaje->IdTriaje }}
                </td>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td class="text-bold width-80">SERVICIO:</td>
                <td colspan="3">{{ $servicio }}</td>
            </tr>
            <tr>
                <td class="text-bold width-80">ORIGEN:</td>
                <td>{{ $triaje->origenAtencion->Descripcion }}</td>
                <td class="text-bold text-right width-80">GRAVEDAD:</td>
                <td>{{ $triaje->tipoGravedad->Descripcion  }}</td>
            </tr>
            <tr>
                <td class="text-bold width-80">MEDICO:</td>
                <td colspan="3">{{ $triaje->empleado->ApellidosNombres  }}</td>
            </tr>
            <tr>
                <td class="text-bold width-80">PACIENTE:</td>
                <td colspan="3">{{ $triaje->ApellidosNombres  }}</td>
            </tr>
            <tr>
                <td class="text-bold width-80">{{$triaje->docIdentidad->Descripcion}}:</td>
                <td>{{ $triaje->NroDocumento  }}</td>
                @if ($triaje->servicio->EsObservacionEmergencia)
                    <td class="text-bold text-right width-80">CAMA:</td>
                    <td>{{ $triaje->cama->Codigo  }}</td>
                @else
                    <td colspan="2"></td>
                @endif
            </tr>
            <tr>
                <td class="text-bold width-80">EDAD:</td>
                <td>{{ $triaje->EdadText }}</td>
                <td class="text-bold text-right width-80">SEXO:</td>
                <td>{{ $triaje->TipoSexo->Descripcion  }}</td>
            </tr>
            <tr class="tr-border-bottom">
                <td class="text-bold width-80">FECHA:</td>
                <td colspan="3">{{ $triaje->created_at->format('d/m/Y h:i A') }}</td>
            </tr>


        </tbody>
    </table>

    {{-- Diagnosticos --}}
    <table border="0" width="100%" class="table" >
        <thead>
            <tr class="text-left text-bold">
                <td colspan="2">
                    DIANOGSTICOS
                </td>
            </tr>
        </thead>
        <tbody>
            @foreach ($triaje->triajeDiagnosticos as $item)
                <tr>
                    <td class="width-40">{{ $item->diagnostico->codigo }}</td>
                    <td>{{ $item->diagnostico->Descripcion }}</td>
                </tr>
            @endforeach

            <tr class="tr-border-top">
                <td colspan="2" class="text-right">
                    Usuario: {{ ucfirst(auth()->user()->Usuario) }}
                </td>
            </tr>
        </tbody>
    </table>

    {{-- <hr class="dashed">
    <span style="display: block; text-align: right;">
        Usuario: {{ ucfirst(auth()->user()->Usuario) }}
    </span> --}}
@endsection
