@extends('emergencia::layouts.blank')

@section('content')

<style>
    body {
        /* font-size: 16px;
        line-height: 2; */

        /* font-size: 24px !important;
        line-height: 1.4 !important; */


        /* font-size: 12px !important;
        line-height: 1.4 !important; */

    }

    .bordered {
        border: 2px black solid;
    }

    .table {
        width: 100% !important;
        border-collapse: collapse;
    }

    .text-italic { font-style: italic; }

    .text-bold { font-weight: bold !important; }

    .text-center { text-align: center }

    .text-right { text-align: right }

</style>
@php
    $ingreso = $triaje->ingreso;
    $sv = $ingreso->signosVitales;

    $filiacion = $ingreso->sisFiliacion;


@endphp


<div class="container-fluid">
    <table class="table" width="100%">
        <tr>
            <td class="text-bold text-center">
                {{-- <img src="{{asset('/img/logo/logo-ticket.png')}}" height="80"> --}}
                <img src="{{imgInLine('/img/logo/logo-ticket.png')}}" height="80">
            </td>
        </tr>
        <tr>
            <td class="text-bold text-center">TRIAJE DE EMERGENCIA N°{{$triaje->IdTriaje}}</td>
        </tr>
        <tr>
            <td class="text-bold" style="padding-top: 10px;">1. DATOS DEL PACIENTE</td>
        </tr>
        <tr>
            <td>{{$ingreso->NombresApellidos}}</td>
        </tr>
        <tr>
            <td>F.Nacimiento: {{ $ingreso->FechaNacimiento? $ingreso->FechaNacimiento->format('d/m/Y'): null }}</td>
        </tr>
        <tr>
            <td>Edad: {{$ingreso->EdadDescripcion }}</td>
        </tr>
        <tr>
            <td>Sexo: {{$ingreso->tipoSexo->Descripcion }}</td>
        </tr>
        <tr>
            <td>{{ $ingreso->docIdentidad->Descripcion }}: {{ $ingreso->NroDocumento }}</td>
        </tr>

        @if ($filiacion->idSiasis)
            <tr>
                <td>SIS: {{ $filiacion->AfiliacionTipoFormato }} - {{ $filiacion->AfiliacionNroFormato }}</td>
            </tr>
        @endif

        <tr>
            <td class="text-bold" style="padding-top: 10px;">2. SIGNOS VITALES</td>
        </tr>
        <tr>
            <td>
                <table class="table">
                    <tr>
                        <td>
                            Temp: {{ $sv->Temp }} °C <br>
                            FC: {{ $sv->Fc }} l.p.m <br>
                            FR: {{ $sv->Fr }} r.p.m <br>
                            PA: {{ $sv->Presion }} mmHg <br>
                        </td>
                        <td>
                            SpO2: {{ $sv->Sato2 }} % <br>
                            Peso: {{ $sv->Peso }} kg <br>
                            Talla: {{ $sv->Talla }} cm <br>
                            <br>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td class="text-bold" style="padding-top: 10px;">3. DIAGNÓSTICO</td>
        </tr>
        @foreach ($triaje->triajeDiagnosticos as $item)
            <tr>
                <td>
                    {{ $item->diagnostico->Codigo }}:
                    {{ $item->diagnostico->Descripcion }}
                    ({{ $item->subclasificacionDx->Descripcion }})
                </td>
            </tr>
        @endforeach

        <tr>
            <td class="text-bold" style="padding-top: 10px;">5. GRAVEDAD</td>
        </tr>
        <tr>
            <td>{{ $triaje->tipoGravedad->Descripcion }}</td>
        </tr>
        <tr>
            <td class="text-bold" style="padding-top: 10px;">6. CAUSA DE MORBILIDAD</td>
        </tr>
        <tr>
            <td>{{ $triaje->causaEM->Descripcion }}</td>
        </tr>

        <tr>
            <td class="text-bold" style="padding-top: 10px;">7. SERVICIO DE ATENCION</td>
        </tr>
        <tr>
            <td>{{ $triaje->servicio->Nombre }}</td>
        </tr>

        <tr class="text-right text-italic">
            <td>Fecha: {{ $triaje->FechaCreacion->format('d/m/Y') }}</td>
        </tr>

        <tr class="text-center text-italic">
            <td style="height: 100px" valign="bottom">Firma y Sello</td>
        </tr>
    </table>
</div>

@endsection
