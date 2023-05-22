<!DOCTYPE html>
<html>

<body>
    @foreach ($data as $items)
        @php($header = (object) $items[0])
        {{-- @php(dd($items)) --}}
        <div class="pt-3"><strong>({{ collect($items)->sum('Cantidad') }})</strong>
            {{ $header->CodigoUnificado . ' - ' . $header->Nombre }}</div>
        <table width="100%">
            <thead>
                <tr>
                    <th width="12%">Comprobante</th>
                    <th width="10%">Codigo</th>
                    <th width="54%">Nombre</th>
                    <th width="8%">Cant.</th>
                    <th width="8%">P.Uni.</th>
                    <th width="8%">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    @php($item = (object) $item)
                    <tr>
                        <td class="border-bottom text-center">
                            {{ $item->NroSerie.'-'.$item->NroDocumento }}
                        </td>
                        <td class="border-bottom text-center">
                            {{ $item->CodigoUnificado }}
                        </td>
                        <td class="border-bottom text-center">
                            {{ $item->Nombre }}
                        </td>
                        <td class="border-bottom text-center">
                            {{ $item->Cantidad }}
                        </td>
                        <td class="border-bottom text-center">
                            {{ $item->PrecioUnitario }}
                        </td>
                        <td class="border-bottom text-center">
                            {{ $item->Importe }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

</body>
