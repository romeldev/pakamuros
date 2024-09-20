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
<body >
    <table>
        <thead>
            <tr>
                <td class="nb">&nbsp;</td>
                <td class="nb" width="10px">&nbsp;</td>
                <td class="nb" width="20px">&nbsp;</td>
                <td class="nb">&nbsp;</td>
                <td class="nb">&nbsp;</td>
                <td class="nb" width="10px">&nbsp;</td>
                <td class="nb" width="20px">&nbsp;</td>
                <td class="nb" width="100px">&nbsp;</td>
                <td class="nb" width="25px">&nbsp;</td>
                <td class="nb" width="25px">&nbsp;</td>
                <td class="nb" width="25px">&nbsp;</td>
                <td class="nb" width="15px">&nbsp;</td>
                <td class="nb" width="15px">&nbsp;</td>
                <td class="nb">&nbsp;</td>
                <td class="nb" width="30px">&nbsp;</td>
                <td class="nb">&nbsp;</td>
                <td class="nb">&nbsp;</td>
                <td class="nb">&nbsp;</td>
                <td class="nb" width="100px">&nbsp;</td>
                <td class="nb" width="20px">&nbsp;</td>
                <td class="nb" width="40px">&nbsp;</td>
                <td class="nb">&nbsp;</td>
                <td class="nb">&nbsp;</td>
                <td class="nb">&nbsp;</td>
                <td class="nb">&nbsp;</td>
                <td class="nb">&nbsp;</td>
                <td class="nb">&nbsp;</td>
                <td class="nb" width="30px">&nbsp;</td>
            </tr>

            @include('consultaexterna::reports.his.his0')
            <tr><td colspan="28" class="nb">&nbsp;</td></tr>

            @include('consultaexterna::reports.his.his1')
            <tr><td colspan="28" class="nb">&nbsp;</td></tr>

            @include('consultaexterna::reports.his.his2')
            <tr><td colspan="28" class="nb">&nbsp;</td></tr>
        </thead>
        @include('consultaexterna::reports.his.his3')
    </table>
</body>
</html>
