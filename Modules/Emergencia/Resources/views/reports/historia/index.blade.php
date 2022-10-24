@extends('emergencia::layouts.ticket')

@section('content')

    @php
        $paciente = $atencion->paciente;
    @endphp
    <div class="row">
        <div class="col-xs-12">
            @include('emergencia::tickets.header')
        </div>
        <div class="col-xs-12">
            @include('emergencia::reports.historia.atencion')
        </div>
        <div class="col-xs-12">
            @include('emergencia::reports.historia.triaje')
        </div>

        <div class="col-xs-12">
            @include('emergencia::reports.historia.diagnosticos')
        </div>
        <div class="col-xs-12">
            @include('emergencia::reports.historia.anamnesis')
        </div>
    </div>

    <style>
        .td-label {
            width: 150px;
            font-weight: bold;
        }

        .td-label-sv {
            width: 60px;
            font-weight: bold;
        }
    </style>
@endsection
