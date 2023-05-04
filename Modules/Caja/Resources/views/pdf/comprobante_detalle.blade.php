<!DOCTYPE html>
<html>

<body>
    @foreach ($data as $items)
        @php($header = (object) $items[0])
        {{-- @php(dd($items)) --}}
        <div class="pt-3">{{ $header->NroSerie . '-' . $header->NroDocumento }} {{ $header->RazonSocial }}</div>
        <table width="100%">
            <thead>
                <tr>
                    <th width="10%">Codigo</th>
                    <th width="60%">Nombre</th>
                    <th width="10%">Cantidad</th>
                    <th width="10%">P.Uni.</th>
                    <th width="10%">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    @php($item = (object) $item)
                    <tr>
                        <td class="border-bottom">
                            {{ $item->Codigo ?? $item->CodigoCPT }}
                        </td>
                        <td class="border-bottom">
                            {{ $item->Nombre }}
                        </td>
                        <td class="border-bottom">
                            {{ $item->Cantidad }}
                        </td>
                        <td class="border-bottom">
                            {{ $item->PrecioUnitario }}
                        </td>
                        <td class="border-bottom">
                            {{ $item->Importe }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

</body>
