@php
    // $texto = $esManual? '&nbsp;<br>&nbsp;<br>&nbsp;<br>&nbsp;': '';
    $texto = $fua->Observacion?? '&nbsp;<br>&nbsp;<br>&nbsp;<br>&nbsp;'
@endphp
<table>
    <tr>
        <td colspan="1" class="bbrl bt bold dark">
            OBSERVACIONES
        </td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl">
            {!! $texto !!}
        </td>
    </tr>
</table>