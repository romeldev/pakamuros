@php
    $usuarioImprime = getUserAuth()->ApellidosNombres ?? 'Desconocido';
@endphp
<!DOCTYPE html>
<html lang="en">

<body>
    <div class="text-center text-bold" style="font-size: 22px;">
        <div>@yield('documento')</div>
        <div class="documentosc">@yield('documentoSc')</div>
    </div>
    @yield('body')
</body>

</html>
<style>
    .documentosc {
        border: 1px solid #ffffff;
        background-color: #f2f2f2;
    }

    table.with-bg th {
        border: 1px solid #ddd;
    }

    .with-bg tr th, 
    .with-bg tr td {
        border: 1px solid #ddd;
        padding: 2px;
    }

    .with-bg tr:nth-child(even) {
        background-color: #f2f2f2;
    }
</style>
