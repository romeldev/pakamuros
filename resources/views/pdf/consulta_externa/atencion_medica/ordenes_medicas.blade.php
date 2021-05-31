<html>

<body>
<table class="mt-10" style="border: 0px solid #000000!important;" width="100%">
    <thead>
    <tr width='100%'>
        <th width="100%" class="text-left">
            <div class="">ÓRDENES MÉDICAS:</div>
        </th>
    </tr>
    </thead>

    <tbody>
    @foreach($recetasOutput as $key => $recetaDetalles)
        <tr>
            <td width="100%">
                <table width="100%">
                    <thead>
                    <tr>
                        <td class="border-bottom font-size-10">{{ $key }} (N° Receta: {{ $recetaDetalles[0]->idReceta }})</td>
                    </tr>
                    </thead>

                    <tbody>
                    <tr>
                        <td class="font-size-10">
                            <ul>
                                @foreach($recetaDetalles as $recetaDetalle)
                                    <li>(Cantidad: {{$recetaDetalle->CantidadPedida}}) {{ $recetaDetalle->Producto }}</li>
                                @endforeach
                            </ul>
                        </td>
                    </tr>
                    </tbody>

                </table>
            </td>
        </tr>


    @endforeach

    </tbody>

</table>
</body>

</html>
