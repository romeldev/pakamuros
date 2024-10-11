@extends('layouts.pdf')

@section('content')
    <h2 class="text-center mt-6 mb-n2">
        <strong>PAQUETE</strong>
    </h2>
    <table width="100%" class="text-center">
        <tr>
            <td width="30%" height="25px" class="border-box"><h5><strong>CÓDIGO</strong></h5></td>
            <td width="70%" height="25px" class="border-box">{{$paquete->Codigo}}</td>
        </tr>
        <tr>
            <td width="5%" height="25px" class="border-box"><h5><strong>NOMBRE</strong></h5></td>
            <td width="70%" height="25px" class="border-box">{{$paquete->Descripcion}}</td>
        </tr>
        <tr>
            <td width="5%" height="25px" class="border-box"><h5><strong>PUNTO DE CARGA</strong></h5></td>
            <td width="70%" height="25px" class="border-box">{{$paquete->puntoCarga->Descripcion}}</td>
        </tr>
        {{-- <tr>
            <td width="5%" height="25px" class="border-box"><h5><strong>CREADO POR</strong></h5></td>
            <td width="70%" height="25px" class="border-box">
                {{$paquete->usuario->Nombres . ' ' . $paquete->usuario->ApellidoPaterno. ' ' . $paquete->usuario->ApellidoMaterno}}
            </td>
        </tr> --}}
    </table>

    <h3 class="text-center mt-4 mb-2">
        <strong>DETALLES DEL PAQUETE</strong>
    </h3>
    <table width="100%" class="text-center">
        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="10%">CÓDIGO</th>
                <th width="50%">NOMBRE</th>
                <th width="10%">CANTIDAD</th>
                <th width="15%">PRECIO</th>
                <th width="10%">IMPORTE</th>
            </tr>
        </thead>
        <tbody>
            @if ($paquete->IdPuntoCarga == 5)
                @foreach ($paquete->facturacionCatalogoPaquetes as $detalle)
                    <tr>
                        <td height="20px" class="border-box">{{ $loop->iteration }}</td>
                        <td height="20px" class="border-box">{{$detalle->catalogoBienInsumo->Codigo}}</td>
                        <td height="20px" class="border-box">{{$detalle->catalogoBienInsumo->Nombre}}</td>
                        <td height="20px" class="border-box">{{$detalle->Cantidad}}</td>
                        <td height="20px" class="border-box">{{$detalle->Precio}}</td>
                        <td height="20px" class="border-box">{{$detalle->Importe}}</td>
                    </tr>
                @endforeach
            @else
                @foreach ($paquete->facturacionCatalogoPaquetes as $detalle)
                    <tr>
                        <td height="20px" class="border-box">{{ $loop->iteration }}</td>
                        <td height="20px" class="border-box">{{$detalle->catalogoServicio->Codigo}}</td>
                        <td height="20px" class="border-box">{{$detalle->catalogoServicio->Nombre}}</td>
                        <td height="20px" class="border-box">{{$detalle->Cantidad}}</td>
                        <td height="20px" class="border-box">{{$detalle->Precio}}</td>
                        <td height="20px" class="border-box">{{$detalle->Importe}}</td>
                    </tr>
                @endforeach
            @endif
        </tbody>
    </table>
@endsection
