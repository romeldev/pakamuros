<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Styles -->
    <title></title>
</head>

<body>
    @php
        $total = 0;
    @endphp
    @foreach ($ordenes as $fecha => $examenes)
        <div class="title">FECHA: {{ $fecha }}</div>
        <div>
            <table class="full-width mt-10 mb-10">
                <thead class="">
                    <tr>
                        <th class="border-top-bottom desc-9 text-left" width="20%">Servicio</th>
                        <th class="border-top-bottom desc-9 text-left" width="25%">Area</th>
                        <th class="border-top-bottom desc-9 text-left" width="30%">Examen</th>
                        <th class="border-top-bottom desc-9 text-left" width="25%">PRUEBA</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $subtotal = 0;
                    @endphp
                    @foreach ($examenes as $examen)
                        <tr>
                            <th class="desc-9 text-left font-none">
                                {{ $examen->Servicio}}
                            </th>
                            <th class="desc-9 text-left font-none">
                                {{ $examen->Area}}
                            </th>
                            <th class="desc-9 text-left font-none">
                                {{ $examen->Examen}}
                            </th>
                            <th class="desc-9 text-left font-none">
                                {{ $examen->Prueba}}
                            </th>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach
    <table class="full-width mt-20">
        <tr>
            <td width="" class="text-center pt-3">
                <p class="desc">.................................................</p>
                <p class="desc">Firma Encargado Turno</p>
            </td>
            <td width="" class="text-center pt-3">
                <p class="desc">.................................................</p>
                <p class="desc">Firma Recepción</p>
            </td>
        </tr>
    </table>
</body>


</html>
