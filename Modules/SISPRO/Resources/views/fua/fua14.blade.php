@php
    $texto = $esManual? '&nbsp;<br>&nbsp;<br>&nbsp;<br>&nbsp;': '';
@endphp
<table>
    <tr>
        <td colspan="1" class="bbrl bt bold dark">
            OBSERVACIONES
        </td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl">
            {{-- <div style="min-height: 30px; !important" class="text-left">
                
            </div> --}}

            {!! $texto !!}
        </td>
    </tr>
</table>