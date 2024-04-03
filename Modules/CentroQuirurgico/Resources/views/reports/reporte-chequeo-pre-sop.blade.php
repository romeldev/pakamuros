@extends('centroquirurgico::layouts.reporte')

@section('content')
    @php
        $items = $reporte->Contenido['Items'];
    @endphp

    @include('centroquirurgico::reports.reporte-header', [
        'title' => 'CHEQUEO PRE SOP',
        'diagnosticos' => $reporte->Contenido['DiagnosticosPreSop'],
        'cirugias' => $reporte->Contenido['CirugiasPropuestas']
    ])

    <br>

    <table class="table">
        {{-- <tr>
            <td>1</td>
            <td>2</td>
            <td>3</td>
            <td>4</td>
        </tr> --}}

        <tr class="grey text-bold">
            <td class="text-center" width="30">N°</td>
            <td class="text-center">ITEMS</td>
            <td class="text-center" width="30">SI</td>
            <td class="text-center" width="30">NO</td>
        </tr>

        @foreach ($items as $key => $item)
            <tr>
                <td class="text-center">{{ $key+1 }}</td>
                <td>{{ $item['Descripcion'] }}</td>
                <td class="text-center">{{ $item['Respuesta']=='SI'? 'X': '' }}</td>
                <td class="text-center">{{ $item['Respuesta']=='NO'? 'X': '' }}</td>
            </tr>
        @endforeach
        @foreach ($items as $key => $item)
            <tr>
                <td class="text-center">{{ $key+1 }}</td>
                <td>{{ $item['Descripcion'] }}</td>
                <td class="text-center">{{ $item['Respuesta']=='SI'? 'X': '' }}</td>
                <td class="text-center">{{ $item['Respuesta']=='NO'? 'X': '' }}</td>
            </tr>
        @endforeach
    </table>
@endsection