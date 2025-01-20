<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Module Enfermeria</title>
    <link href="{{ mix('css/style_pdf_print.css') }}" rel="stylesheet">

    {{-- Laravel Mix - CSS File --}}
    {{-- <link rel="stylesheet" href="{{ mix('css/enfermeria.css') }}"> --}}

</head>

<body>
    <table width="100%">
        <tbody>
            <tr>
                <td class="border-box">APELLIDO PATERNO</td>
                <td class="border-box">APELLIDO MATERNO</td>
                <td class="border-box">NOMBRES</td>
                <td class="border-box">EDAD</td>
                <td class="border-box">PESO</td>
                <td class="border-box">GRUPO SANGUINEO Y FACTOR</td>
                <td class="border-box">FECHA INGRESO</td>
                <td class="border-box">HORA INGRESO</td>
            </tr>
            <tr>
                <td class="border-box" style="text-transform: uppercase;">{{$kardex->Empleado->ApellidoPaterno}}</td>
                <td class="border-box" style="text-transform: uppercase;">{{$kardex->Empleado->ApellidoMaterno}}</td>
                <td class="border-box" style="text-transform: uppercase;">NOMBRES</td>
                <td class="border-box" style="text-transform: uppercase;">EDAD</td>
                <td class="border-box" style="text-transform: uppercase;">PESO</td>
                <td class="border-box" style="text-transform: uppercase;">GRUPO SANGUINEO Y FACTOR</td>
                <td class="border-box" style="text-transform: uppercase;">FECHA INGRESO</td>
                <td class="border-box" style="text-transform: uppercase;">HORA INGRESO</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
