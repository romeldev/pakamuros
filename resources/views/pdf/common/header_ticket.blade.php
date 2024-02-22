@php($headerPage = getDatosEncabezadoPdf())
@php($logo = isset($logo) ? $logo : true)
<table width="100%">
    <tr>
        <td class="text-center">
            @if ($logo)
                <img src="{{ asset('img/hosp-logo.jpg') }}" alt='Logo' width="70"><br>
            @endif
            <strong class="font-size-12">{{ $headerPage->nombre_establecimiento }}</strong> <br>
            <span class="font-size-9">RUC: {{ $headerPage->ruc }}</span> <br>
            <span class="font-size-8">{{ $headerPage->direccion }}</span> <br>
            <span class="font-size-9">CENTRAL TEL: {{ $headerPage->telefono }}</span> <br>
        </td>
    </tr>
</table>
