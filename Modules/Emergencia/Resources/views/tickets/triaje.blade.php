@extends('emergencia::layouts.simple-ticket')
{{-- @extends('emergencia::layouts.ticket') --}}

@section('content')
    @php
        $servicio = $triaje->TipoAtencion==3? 'ALTA DIRECTA': $triaje->servicio->Nombre;
        $usaCama = $triaje->servicio->EsObservacionEmergencia;
    @endphp

    <table border="0" width="100%" class="table">
        <thead>
            <tr class="text-center text-bold text-size-18">
                <td colspan="4">
                    TRIAJE #{{ $triaje->IdTriaje }}
                    <hr class="dashed">
                </td>
            </tr>
        </thead>
        
        <tbody>
            <tr>
                <td class="text-bold width-80">SERVICIO:</td>
                <td colspan="3">{{ $servicio }}</td>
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
            <tr>
                <td class="text-bold width-80">FECHA:</td>
                <td colspan="3">{{ $triaje->created_at->format('d/m/Y h:i A') }}</td>
            </tr>
            <tr>
                <td colspan="4">
                    <hr class="dashed">
                </td>
            </tr>
        </tbody>
    </table>

    {{-- Diagnosticos --}}
    <table border="0" width="100%" class="table">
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

            <tr>
                <td colspan="2">
                    <hr class="dashed">
                </td>
            </tr>

            <tr>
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
