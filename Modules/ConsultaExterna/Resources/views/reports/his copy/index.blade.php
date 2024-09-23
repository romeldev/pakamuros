<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HIS</title>
    {{-- <link rel="stylesheet" href="{{ asset('his/style.css') }}"> --}}
    {!! cssInLine('his/style.css') !!}
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellidos</th>
                <th>Telefono</th>
                <th>DNI</th>
            </tr>
        </thead>

        <tbody>
            @for ($i = 0; $i < 100; $i++)
                <tr>
                    <td>1</td>
                    <td>Romel Hammerlin</td>
                    <td>Diaz Ramos</td>
                    <td>+51960154036</td>
                    <td>72918104</td>
                </tr>
            @endfor
        </tbody>

    </table>
</body>
</html>
