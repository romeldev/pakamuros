@php($headerPage = getDatosEncabezadoPdf())
@php($logo = isset($logo) ? $logo : true)
<table width="100%">
    <tr>
        <td class="text-center">
            @if ($logo)
                {{-- <img src="{{ asset('img/hosp-svg.jpg') }}" alt='Logo' width="150"> --}}
                <img src="{{imgInLine('img/hosp-svg.jpg')}}" alt='Logo' width="150"><br>
            @endif
            <strong class="font-size-12">{{ $headerPage->nombre_establecimiento }}</strong> <br>
            <span class="font-size-9">RUC2: {{ $headerPage->ruc }}</span> <br>
            <span class="font-size-9">CENTRAL TELF: {{ $headerPage->telefono }}</span> <br>
            <span class="font-size-8">{{ $headerPage->direccion }}</span> <br>
        </td>
    </tr>
</table>
