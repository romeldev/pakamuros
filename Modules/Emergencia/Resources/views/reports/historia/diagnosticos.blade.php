@php
    $aDiagnosticos = $atencion->diagnosticos()->with('diagnostico')->get();
@endphp

<table class="table table-condensed table-bordered">
    <thead>
        <tr>
            <th>PROBLEMAS DIAGNOSTICOS</th>
            <th>TIPO</th>
            <th>CODIGO</th>
        </tr>
    </thead>
    <tbody>

        @foreach ($aDiagnosticos as $item)
            <tr>
                <td>{{ $item->diagnostico->Descripcion }}</td>
                <td>
                    {{ $item->subClasificacionDx->Descripcion }}
                </td>
                <td>{{ $item->diagnostico->CodigoCIE10 }}</td>
            </tr>
        @endforeach
    </tbody>
</table>