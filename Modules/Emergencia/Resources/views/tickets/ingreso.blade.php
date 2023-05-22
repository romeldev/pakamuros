{{-- @extends('emergencia::layouts.ticket') --}}
@extends('emergencia::layouts.simple-ticket')

@section('content')

    @include('pdf.common.header_ticket', ['logo' => false])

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
                    INGRESO #{{ $ingreso->IdIngreso }}
                </td>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td class="text-bold width-80">SERVICIO:</td>
                <td colspan="3">{{ $ingreso->servicioTriaje->Nombre }}</td>
            </tr>
            <tr>
                <td class="text-bold width-80">ORIGEN:</td>
                <td colspan="3">{{ $ingreso->origenAtencion->Descripcion }}</td>
            </tr>
            <tr>
                <td class="text-bold width-80">PACIENTE:</td>
                <td colspan="3">{{ $ingreso->ApellidosNombres  }}</td>
            </tr>
            <tr>
                <td class="text-bold width-80">
                    {{ $ingreso->DocIdentidad->Descripcion }}
                </td>
                <td colspan="3">{{ $ingreso->NroDocumento?? 'S/N' }}</td>
            </tr>
            <tr>
                <td class="text-bold width-80">EDAD:</td>
                <td>{{ $ingreso->EdadDescripcion }}</td>
                <td class="text-bold text-right width-80">SEXO:</td>
                <td>{{ $ingreso->TipoSexo->Descripcion  }}</td>
            </tr>
            <tr class="tr-border-bottom">
                <td class="text-bold width-80">FECHA:</td>
                <td colspan="3">{{ $ingreso->FechaCreacion->format('d/m/Y h:i A') }}</td>
            </tr>

            <tr class="tr-border-top">
                <td colspan="4" class="text-right">
                    Usuario: {{ ucfirst(auth()->user()->Usuario) }}
                </td>
            </tr>
        </tbody>
    </table>
@endsection
