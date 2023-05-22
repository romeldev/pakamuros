@extends('emergencia::layouts.simple-ticket')

@section('content')

    <style>
        body {
            margin: 0 !important;
            padding: 0 !important;
        }
    </style>
    <table border="0" style="width: 100%; border-collapse: collapse;" >
        <tr>
            <td width="50%" style="vertical-align: top;">
                @include('emergencia::reports.recetaFarm.receta')

            </td>
            <td>
                <span style="width: 20px; heigth: 50px; display: block"></span>
            </td>
            <td width="50%" style="vertical-align: top;">
                @include('emergencia::reports.recetaFarm.receta', ['esPrescripcion' => true])
            </td>
        </tr>
    </table>

@endsection
