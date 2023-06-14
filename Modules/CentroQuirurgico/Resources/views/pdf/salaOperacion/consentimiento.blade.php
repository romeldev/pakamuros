<html>

<body>
    @php
        $solicitud = needle($solicitud);
        $establecimiento = establecimiento();
        // dd($solicitud);
    @endphp
    <table width="100%">
        <tr>
            <td colspan="12" class="title text-center"> <strong> FORMATO DE CONSENTIMIENTO INFORMADO </strong></td>
        </tr>
    </table>
    <div>
        <p>Establecimiento de salud <strong class="cqx_csnmt_dotted">{{ $establecimiento->nombre }}</strong> Fecha
            <strong class="cqx_csnmt_dotted">{{ \Illuminate\Support\Carbon::now()->format('d-m-Y') }}</strong>.
        </p>
        <p>Yo <strong class="cqx_csnmt_dotted">{{ $solicitud->paciente_text }}</strong> identificado con Documento
            <strong class="cqx_csnmt_dotted">({{ $solicitud->tipoDocIdentidad }})</strong> N° <strong
                class="cqx_csnmt_dotted">{{ $solicitud->NroDocumento }}</strong> he
            sido informado por el <strong class="cqx_csnmt_dotted">Dr. {{ $solicitud->especialista_text }}</strong>
            acerca de mi enfermedad, los
            estudios y tratamientos que ella requiere.
        </p>
        <p>Padezco de
            <span
                class="cqx_csnmt_dotted">{{ $solicitud->diagnosticos->map(function ($item) {return '(' . $item->CodigoCIE10 . ') ' . $item->Descripcion;})->implode(', ') }}
            </span>
            y el tratamiento o procedimiento propuesto consiste en (descripción
            en términos sencillos)
            <span
                class="cqx_csnmt_dotted">{{ $solicitud->intervenciones->map(function ($item) {return '(' . $item->Codigo . ') ' . $item->Descripcion;})->implode(', ') }}
            </span>.
        </p>
        <p>Me ha informado de los riesgos, ventajas y beneficios del procedimiento;

            @if (count($raw->complicacionesMany) > 0)
                <span
                    class="cqx_csnmt_dotted">{{ $solicitud->complicacionesMany->map(function ($item) {return $item->descripcion;})->implode(', ') }}
                </span>
            @elseif (strlen($raw->complicaciones) > 0)
                <span class="cqx_csnmt_dotted">{{ $raw->complicaciones }}
                </span>
            @else
                <span>{{ str_repeat('.', 418) }}
                </span>
            @endif
            , así como sobre la posibilidad de
            tratamientos alternativos
            <span class="cqx_csnmt_dotted">
                {{ $solicitud->tratamientos_alt->map(function ($item) {return '(' . $item->Codigo . ') ' . $item->Descripcion;})->implode(', ') }}
            </span>
        </p>
        <p> y se ha referido a las consecuencias de no tratamiento;
            @if (count($raw->consecuenciasNotratamiento) > 0)
                <span class="cqx_csnmt_dotted">
                    {{ $raw->consecuenciasNotratamiento->map(function ($item) {return $item->descripcion;})->implode(', ') }}
                </span>
            @else
                <span class="cqx_csnmt_dotted">{{ $raw->consecuencias_no_trat }}
                </span>
            @endif
        </p>
        <p>He realizado las preguntas que consideré oportunas, todas las cuales han sido absueltas y con respuestas que
            considero suficiente y aceptables.</p>
        <p>Por lo tanto, <strong>en forma conciente y voluntaria doy mi consentimiento</strong> para que se me realice:
            <br>
            <span
                class="cqx_csnmt_dotted">{{ $solicitud->intervenciones->map(function ($item) {return '(' . $item->Codigo . ') ' . $item->Descripcion;})->implode(', ') }}.
            </span>
        </p>
        <p>teniendo pleno conocimiento de los posibles riesgos, complicaciones y beneficios que podrán desprenderse de
            dicho acto.</p>
    </div>
    <table width="100%">
        <tr>
            <td width="50%">
                @include('common::signature', ['mssg' => 'Firma del paciente o responsable legal'])
                @include('common::fingerprint')
            </td>
            <td width="50%" class="text-center">
                @include('common::signature', ['mssg' => 'Firma del profesional'])
            </td>
        </tr>
        <tr>
            <td>
                @include('common::signature', ['mssg' => 'Firma de un testigo'])
                @include('common::fingerprint')
            </td>
            <td>
            </td>
        </tr>
        <tr>
            <td colspan="2"><strong>REVOCATORIA</strong></td>
        </tr>
        <tr>
            <td>
                @include('common::signature', ['mssg' => 'Firma del paciente o responsable legal'])
                @include('common::fingerprint')
            </td>
            <td width="50%">
            </td>
        </tr>

    </table>
</body>

</html>
<style>
    .cqx_csnmt_dotted {
        border-bottom: 2px dotted black;
    }
</style>
