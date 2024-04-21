<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/4a/Minsa.png/800px-Minsa.png" alt="" height="60">
    <table width="100%" border="1">
        @foreach ($diagnosticos as $item)
            <tr>
                <td width="50">{{ 'DX '.$item->NumeroDx }}</td>
                <td>{{ $item->Codigo.' - '.$item->Diagnostico->Descripcion }}</td>
                <td width="150">{{ 'TIPO: '.$item->TipoDx->Descripcion }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>
