<table width="100%">
    <tr>
        <td colspan="3" class="border-top pt-2">
            <strong>3. PROTOCOLO DE SELECCIÓN DEL DONANTE: </strong> PARA SER COMPLETADO CON APOYO DEL
            EXAMINADOR
        </td>
    </tr>
    @foreach ($respuestas as $resp)
        @php
            $sexo_filter = $resp['tipo_sexo_id'] ? $resp['tipo_sexo_id'] == $post_paciente->IdTipoSexo : true;
        @endphp
        @if ($sexo_filter)
            <tr>
                <td class="border-bottom-groove">
                    {{ $resp['pregunta'] }}
                    @if ($resp['tiene_repregunta'] && $resp['respuesta'])
                        <strong>{{ $resp['repregunta'] }}</strong>
                    @endif
                </td>
                @if ($resp['type'] == 'boolean')
                    <td class="border-bottom-groove">
                        @if ($resp['respuesta'])
                            SI
                        @endif
                    </td>
                    <td class="border-bottom-groove">
                        @if (!$resp['respuesta'])
                            NO
                        @endif
                    </td>
                @else
                    @if ($resp['type'] == 'date')
                        <td class="border-bottom-groove" colspan="2">
                            {{ dateFormat($resp['respuesta'], 'd/m/Y') }}
                        </td>
                    @else
                        <td class="border-bottom-groove" colspan="2">
                            {{ $resp['respuesta'] }}
                        </td>
                    @endif
                @endif
            </tr>
            @if ($resp['tiene_repregunta'] && $resp['respuesta'])
                <tr>
                    <td>
                        <strong>
                            {{ implode(
                                ', ',
                                collect($resp['respuestasRePregunta'])->map(function ($item) {
                                        return $item['respuesta'];
                                    })->toArray(),
                            ) }}
                        </strong>
                    </td>
                </tr>
            @endif
        @endif
    @endforeach
</table>
