<table>
    <tr>
        <td colspan="2" class="text-center" style="padding-bottom: 20px">
            <span class="title">
                {{ $title }}
            </span>
        </td>
    </tr>
    <tr>
        <td width="220">
            <div class="card grey">DIANÓSTICOS PRE SOP:</div>
        </td>
        <td>
            <div class="card grey">
                <ul class="custom-list">
                    @foreach ($diagnosticos as $diagnostico)
                        <li>{{ "{$diagnostico['Codigo']} - {$diagnostico['Descripcion']} "}}</li>
                    @endforeach
                </ul>
            </div>
        </td>
    </tr>
    <tr>
        <td width="220">
            <div class="card grey">CIRUGÍA PROPUESTA:</div>
        </td>
        <td>
            <div class="card grey">
                <ul class="custom-list">
                    @foreach ($cirugias as $cirugia)
                        <li>{{ "{$cirugia['Codigo']} - {$cirugia['Nombre']} "}}</li>
                    @endforeach
                </ul>
            </div>
        </td>
    </tr>
</table>