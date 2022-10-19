@php
    $datosGenerales = parametroClass()::where('Tipo', 'DATOS_GENERALES')->get();
    $nombre = $datosGenerales->firstWhere('Codigo', 'NOMBRE')->ValorTexto;
    $direccion = $datosGenerales->firstWhere('Codigo', 'DIRECCION')->ValorTexto;
    $telefono = $datosGenerales->firstWhere('Codigo', 'TELEFONO')->ValorTexto;
    $ruc = $datosGenerales->firstWhere('Codigo', 'RUC_EESS')->ValorTexto;
@endphp

<div class="panel panel-default">
    <div class="panel-body text-center">
        <span>{{$nombre}}</span> <br>
        <span>{{$ruc}}</span> <br>
        <span>{{$direccion}}</span> <br>
        <span>Telf: {{$telefono}}</span>
    </div>
</div>
