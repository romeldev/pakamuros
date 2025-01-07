@php
    // $texto = $esManual? '&nbsp;<br>&nbsp;<br>&nbsp;<br>&nbsp;': '';
    $texto = $fua->Observacion?? '&nbsp;<br>&nbsp;<br>&nbsp;<br>&nbsp;'
@endphp
<table >
    <tr class="table-manual"> 
        <td colspan="1" class="bbrl bt bold dark" style=' font-size: 6.3pt; font-weight: bold !important;'>
            OBSERVACIONES
        </td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl "  class="table-manual" style=' font-size: 8pt; '>
            {!! $texto !!}
        </td>
    </tr>
</table>