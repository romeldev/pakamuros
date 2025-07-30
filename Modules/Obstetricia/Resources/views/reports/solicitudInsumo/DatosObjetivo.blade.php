<body>

    @php
        $objetivos = $reporteEnfermeria->Objetivos;

    @endphp

    <table border="1">
        <tr>
            <th class="datos-generales" colspan="12">DATOS OBJETIVOS</th>
        </tr>

        <tr>
            <td colspan="3">
                @if ($objetivos->CondicionMaterna == 0)
                    <b>(X)</b>
                @else
                    <b>(&nbsp;)</b>
                @endif
                GESTANTE
            </td>
            <td colspan="2">
                @if ($objetivos->CondicionMaterna == 1)
                    <b>(X)</b>
                @else
                    <b>( )</b>
                @endif
                PUERPERA
            </td>
            <td colspan="3">
                @if ($objetivos->CondicionMaterna == 2)
                    <b>(X)</b>
                @else
                    <b>( )</b>
                @endif
                NO GESTANTE
            </td>
        </tr>


        @if ($objetivos->CondicionMaterna == 0)
            <table border="1">

                <tr>
                    <th class="datos-generales" colspan="3">Estado G. y S.</th>
                    <th class="datos-generales" colspan="4">Piel y Mucosas</th>
                    <th class="datos-generales" colspan="1">Mamas</th>
                    <th class="datos-generales">Abdomen</th>
                    <th class="datos-generales">A. U.</th>
                    <th class="datos-generales">Grado de Enc.</th>
                    <th class="datos-generales">Peso Fetal</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;" colspan="3">
                        {{ $objetivos->EstadoGeneral ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;" colspan="4">
                        {{ $objetivos->PielMucosas ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;" colspan="1">{{ $objetivos->Mamas ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->Abdomen ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->AlturaUterina ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">
                        {{ $objetivos->gradoEncajamiento->Descripcion ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->PF ?? '' }}</td>
                </tr>
                <tr>
                    <th class="datos-generales">M. F.</th>
                    <th class="datos-generales">Tono Uterino</th>
                    <th class="datos-generales" colspan="2">D. U.</th>
                    <th class="datos-generales" colspan="4">Genitales Exter.</th>
                    <th class="datos-generales" colspan="4">Vagina</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->MF ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->TonoUterino ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="2">{{ $objetivos->DU ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="4">
                        {{ $objetivos->GenitalesExternos }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="4">{{ $objetivos->Vagina ?? '' }}
                    </td>
                </tr>

                <tr>
                    <th class="datos-generales" colspan="6">SPP</th>
                    <th class="datos-generales" colspan="6">FCF</th>
                </tr>

                @foreach ($objetivos->Fetos as $feto)
                    <tr>
                        <td class="items-desc" style="text-align: center;" colspan="6">
                            {{ $feto->Spp }}
                        </td>
                        <td class="items-desc" style="text-align: center;" colspan="6">
                            {{ $feto->Fcf }}
                        </td>
                    </tr>
                @endforeach


                <tr>
                    <th class="datos-generales">Cervix</th>
                    <th class="datos-generales">Tamaño</th>
                    <th class="datos-generales">Posición</th>
                    <th class="datos-generales">Orificios</th>
                    <th class="datos-generales" colspan="2">Consistencia</th>
                    <th class="datos-generales" colspan="3">Dilatación</th>
                    <th class="datos-generales" colspan="3">Borramiento</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->Cervix ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->Tamaño ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->Posicion ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->Orificios ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="2">
                        {{ $objetivos->Consistencia ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">
                        {{ $objetivos->Dilatacion ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;" colspan="3">
                        {{ $objetivos->Borramiento ?? '' }}
                    </td>
                </tr>


                <tr>
                    <th class="datos-generales">Altura P.</th>
                    <th class="datos-generales">Membranas O.</th>
                    <th class="datos-generales">Variedad P.</th>
                    <th class="datos-generales" colspan="3">Pérdidad T. M.</th>
                    <th class="datos-generales" colspan="3">Pérdida S. V.</th>
                    <th class="datos-generales" colspan="3">Prolapso C. </th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->AlturaP ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->MembranasO ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->VariedadP ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">
                        {{ $objetivos->PerdidaTM ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">
                        {{ $objetivos->PerdidaSV ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">
                        {{ $objetivos->ProlapsoCU ?? '' }}</td>
                </tr>


                <tr>
                    <th class="datos-generales">Liquido</th>
                    <th class="datos-generales">Color</th>
                    <th class="datos-generales" colspan="3">Olor</th>
                    <th class="datos-generales" colspan="3">Extremidades</th>
                    <th class="datos-generales" colspan="4">Descricpción Edema</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->liquido->Descripcion ?? '' }}
                    </td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->Color ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">
                        {{ $objetivos->Olor->Descripcion ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">
                        {{ $objetivos->Extremidades->Descripcion ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="4">{{ $objetivos->Edema ?? '' }}
                    </td>
                </tr>
            </table>
        @endif

        {{-- Tabla para PUÉRPERA (CondicionMaterna = 1) --}}
        @if ($objetivos->CondicionMaterna == 1)
            <table border="1">
                <tr>
                    <th class="datos-generales">Estado G . S.</th>
                    <th class="datos-generales">Piel y Muc.</th>
                    <th class="datos-generales" colspan="3">Mamas</th>
                    <th class="datos-generales" colspan="4">Abdomen</th>
                    <th class="datos-generales" colspan="3">Utero</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->EstadoGeneral ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->PielMucosas ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->Mamas ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="4">{{ $objetivos->Abdomen ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->Utero ?? '' }}
                    </td>
                </tr>

                <tr>
                    <th class="datos-generales" colspan="3">Herida Operatoia</th>
                    <th class="datos-generales" colspan="3">Genitales Externos</th>
                    <th class="datos-generales" colspan="3">Extremidades</th>
                    <th class="datos-generales" colspan="3">Descripción Edema</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->HeridaOperatoria ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->GenitalesExternos ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3"> {{ $objetivos->Extremidades->Descripcion ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->Edema ?? '' }}</td>
                    </td>
                </tr>
            </table>
        @endif

        {{-- Tabla para NO GESTANTE (CondicionMaterna = 2) --}}
        @if ($objetivos->CondicionMaterna == 2)
            <table border="1">
                  <tr>
                    <th class="datos-generales">Estado G . S.</th>
                    <th class="datos-generales">Piel y Muc.</th>
                    <th class="datos-generales" colspan="3">Mamas</th>
                    <th class="datos-generales" colspan="4">Abdomen</th>
                    <th class="datos-generales" colspan="3">Genitales Externos</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->EstadoGeneral ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;">{{ $objetivos->PielMucosas ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->Mamas ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="4">{{ $objetivos->Abdomen ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->GenitalesExternos ?? '' }}
                    </td>
                </tr>

                <tr>
                    <th class="datos-generales" colspan="1">Vagina</th>
                    <th class="datos-generales" colspan="1">Cervix</th>
                    <th class="datos-generales" colspan="4">Observaciones</th>
                    <th class="datos-generales" colspan="3">Extremidades</th>
                    <th class="datos-generales" colspan="3">Descripción Edema</th>
                </tr>
                <tr>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->Vagina ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->Cervix ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->Observaciones ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3"> {{ $objetivos->Extremidades->Descripcion ?? '' }}</td>
                    <td class="items-desc" style="text-align: center;" colspan="3">{{ $objetivos->Edema ?? '' }}</td>
                    </td>
                </tr>

            </table>
        @endif
    </table>

</body>
<style scoped>
    tr {
        page-break-inside: avoid;
    }
</style>
