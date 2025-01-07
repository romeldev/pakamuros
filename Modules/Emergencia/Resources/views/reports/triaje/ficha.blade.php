@extends('emergencia::layouts.bootstrap')

@section('content')

    <div class="container-fluid" style="padding: 0">

        {{-- HEADER --}}
        <div class="row">
            <div class="col-xs-3 text-center">
                {{-- <img src="{{url('/img/logo/logo-wab.png')}}" alt="" height="80"> --}}
                <img src="{{imgInLine('/img/logo/logo-wab.png')}}" alt="" height="80">
            </div>
            <div class="col-xs-9">
                <div class="panel panel-default text-center" style="margin-top: 20px">
                    <div class="panel-heading">_TRIAJE DE EMERGENCIA</div>
                </div>
            </div>
        </div>

        {{-- BODY --}}
        <div class="row">
            <div class="col-xs-12">
                <h4>1. DATOS DEL PACIENTE</h4>
                <div class="row-detail">
                    <div class="row-line">
                        Nombres y Apellidos: {{ $triaje->NombresApellidos }}
                    </div>
                    <div class="row-line">
                        FN: {{ $triaje->FechaNacimiento->format('d/m/Y') }} | Edad: {{ $triaje->EdadDescripcion}} | Sexo: {{ $triaje->tipoSexo->Descripcion}} | {{ $triaje->docIdentidad->Descripcion }}: {{ $triaje->NroDocumento }}
                    </div>
                    <div class="row-line">
                        Acompañante: {{ $triaje->Acompaniante }}
                    </div>
                    <div class="row-line">
                        Parentesco: {{ $triaje->AcompanianteParentesco }} | Celular: {{ $triaje->Telefono }}
                    </div>
                </div>
            </div>

            <div class="col-xs-12">
                <h4>2. SIGNOS VITALES</h4>
                <div class="row row-detail">
                    <div class="col-6 col-xs-6">
                        <div class="row-line"> Temp: {{ $triaje->Temp }} °C</div>
                        <div class="row-line"> FC: {{ $triaje->Fc }} l.p.m</div>
                        <div class="row-line"> FR: {{ $triaje->Fr }} r.p.m</div>
                        <div class="row-line"> PA: {{ $triaje->Presion }} mmHg</div>
                    </div>
                    <div class="col-6 col-xs-6">
                        <div class="row-line"> SpO2: {{ $triaje->Sato2 }} l.p.m</div>
                        <div class="row-line"> Peso: {{ $triaje->Peso }} kg</div>
                        <div class="row-line"> Talla: {{ $triaje->Talla }} cm</div>
                    </div>
                </div>
            </div>

            <div class="col-xs-12">
                <h4>3. IMPRESION DIAGNOSTICA</h4>
                <div class="row-detail">
                    PASA AL SERVICIO
                </div>
            </div>

            <div class="col-xs-6">
                <h4>4. PRIORIDAD</h4>
                <div class="row-detail">{{ $triaje->tipoGravedad->Descripcion }}</div>
            </div>

            <div class="col-xs-6">
                <h4>5. CAUSA DE MORBILIDAD</h4>
                <div class="row-detail">{{ $triaje->causaEM->Descripcion }}</div>
            </div>

            <div class="col-xs-12" style="margin-top: 10px;">
                <div class="row-detail text-right">
                    <i>
                        Fecha: {{ $triaje->created_at->format('d/m/Y') }}
                    </i>
                </div>
            </div>

            <div class="col-xs-12 text-center" style="margin-top: 100px;">
                Firma y Sello
            </div>

        </div>

    </div>

    <style>
        .row-line {
            display: block
        }

        .row-detail {
            display: block;
            padding-left: 20px;
        }

        .centered-element {
            margin: 0;
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
        }

    </style>

@endsection
