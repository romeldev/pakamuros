@extends('emergencia::layouts.bootstrap2')

@section('content')

<style>
    body {
        /* font-size: 16px;
        line-height: 2; */

        font-size: 24px !important;
        line-height: 1.4 !important;
    }

    .bordered {
        border: 2px black solid;
    }
</style>

<div class="container-fluid bordered">

    @php
        // $logo = imgB64(public_path('img/logo/logo-wab.png'));


    @endphp

    @php
        $ingreso = $triaje->ingreso;
        $sv = $ingreso->signosVitales;

    @endphp

    <div style="row">
        <div class="col-6 text-center">
            {{-- <img src="{{public_path('/img/logo/logo-wab.png')}}" alt="" height="200"> --}}
            {{-- <img src="{{$logo}}" alt="" height="200"> --}}
        </div>
        <div class="col-6">
            <div class="panel panel-default text-center">
                <div style="background-color: #F5F5F5">TRIAJE DE EMERGENCIA N°{{$triaje->IdTriaje}}</div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xs-12">
            <b style="font-weight: bold">1. DATOS DEL PACIENTE</b>
        </div>
        <div class="col-xs-12">
            {{$ingreso->NombresApellidos}}
        </div>
        <div class="col-xs-12">
            F.Nacimiento: {{ $ingreso->FechaNacimiento? $ingreso->FechaNacimiento->format('d/m/Y'): null }}
        </div>
        <div class="col-xs-12">
            Edad: {{$ingreso->EdadDescripcion }}
        </div>
        <div class="col-xs-12">
            Sexo: {{$ingreso->tipoSexo->Descripcion }}
        </div>
        <div class="col-xs-12">
            {{ $ingreso->docIdentidad->Descripcion }}: {{ $ingreso->NroDocumento }}
        </div>
    </div>

    <div class="row">
        <div class="col-xs-12">
            <b style="font-weight: bold">2. SIGNOS VITALES</b>
        </div>
        <div class="col-xs-12">
            <table width="100%">
                <tr>
                    <td>
                        <div class="row">
                            <div class="col-xs-12"> Temp: {{ $sv->Temp }} °C</div>
                            <div class="col-xs-12"> FC: {{ $sv->Fc }} l.p.m</div>
                            <div class="col-xs-12"> FR: {{ $sv->Fr }} r.p.m</div>
                            <div class="col-xs-12"> PA: {{ $sv->Presion }} mmHg</div>
                        </div>
                    </td>
                    <td>
                        <div class="row">
                            <div class="col-xs-12"> SpO2: {{ $sv->Sato2 }} %</div>
                            <div class="col-xs-12"> Peso: {{ $sv->Peso }} kg</div>
                            <div class="col-xs-12"> Talla: {{ $sv->Talla }} cm</div>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="row">
        <div class="col-xs-12">
            <b style="font-weight: bold">3. IMPRESION DIAGNOSTICA</b>
        </div>
        <div class="col-xs-12">
            <ul style="padding-left: 20px; margin: 0px">
                @foreach ($triaje->triajeDiagnosticos as $item)
                    <li>
                        {{ $item->diagnostico->Codigo }}:
                        {{ $item->diagnostico->Descripcion }}
                        ({{ $item->subclasificacionDx->Descripcion }})
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="row">
        <div class="col-xs-12">
            <b style="font-weight: bold">4. PRIORIDAD</b>
        </div>
        <div class="col-xs-12">
            {{ $triaje->tipoGravedad->Descripcion }}
        </div>
    </div>

    <div class="row">
        <div class="col-xs-12">
            <b style="font-weight: bold">5. CAUSA DE MORBILIDAD</b>
        </div>
        <div class="col-xs-12">
            {{ $triaje->causaEM->Descripcion }}
        </div>
    </div>

    <div class="row">
        <div class="col-xs-12">
            <b style="font-weight: bold">6. SERVICIO</b>
        </div>
        <div class="col-xs-12">
            {{ $triaje->servicio->Nombre }}
        </div>
        @if ($triaje->IdCama)
            <div class="col-xs-12">
                <b>Cama: </b>{{ $triaje->cama->Codigo }}
            </div>
        @endif
    </div>

    <div class="row">
        <div class="col-xs-12 text-right">
            <i>
                Fecha: {{ $triaje->FechaCreacion->format('d/m/Y') }}
            </i>
        </div>
        <div class="col-xs-12 text-center" style="padding-top: 80px">
            Firma y Sello
        </div>
    </div>
</div>

@endsection
