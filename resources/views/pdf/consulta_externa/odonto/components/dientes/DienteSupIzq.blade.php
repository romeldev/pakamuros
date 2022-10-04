@php
$cond = needle($customDiente)->preProcCond;
@endphp
@php
if ($diente->id == 16) {
    //dd(needle($customDiente)->preProcCond, needle($cond)->oclusal_c);
}
@endphp
<svg viewBox="0 0 53 140" class="{{ $diente->transform_svg }}">
    <!--START RAIZ-->
    @switch(needle($diente->tipoRaiz)->clave)
        @case('raiz_tipo_1')
            <g value="raiz_uno">
                <polygon points="15,60 30,25 45,60" class="svg-raiz" />
            </g>
        @break

        @case('raiz_tipo_2')
            <g value="raiz_dos">
                <polygon points="25,60 35,25 50,60" class="svg-raiz" />
                <polygon points="10,60 20,25 35,60" class="svg-raiz" />
            </g>
        @break

        @case('raiz_tipo_2_b')
            <g value="raiz_dos_b">
                <polygon points="30,60 37,25 45,60" class="svg-raiz_dotted" />
                <polygon points="17,60 25,25 35,60" class="svg-raiz" />
            </g>
        @break

        @case('raiz_tipo_2_a')
            <g value="raiz_dos_a">
                <polygon points="17,60 25,25 35,60" class="svg-raiz_dotted" />
                <polygon points="30,60 37,25 45,60" class="svg-raiz" />
            </g>
        @break

        @default
            <g value="raiz_tres">
                <polygon points="15,60 30,25 45,60" class="svg-raiz" />
                <polygon points="10,60 20,25 30,60 40,25 50,60" class="svg-raiz" />
            </g>
    @endswitch
    <!--END RAIZ-->
    <g>
        <polygon points="10,60 20,70 40,70 50,60" value="cara_ves"
            class="svg-diente {{ needle(needle($cond)->cara_ves)->getClasses }}" />
        <text x="28" y="67" class="svg-text-sm">V</text>
    </g>
    <g>
        <polygon points="50,60 50,100 40,90 40,70" value="cara_dis"
            class="svg-diente {{ needle(needle($cond)->cara_dis)->getClasses }}" />
        <text x="43" y="80" class="svg-text-sm">D</text>
    </g>
    <g>
        <polygon points="50,100 10,100 20,90 40,90" value="cara_int"
            class="svg-diente {{ needle(needle($cond)->cara_int)->getClasses }}" />
        <text x="29" y="97" class="svg-text-sm">P</text>
    </g>
    <g>
        <polygon points="10,60 10,100 20,90 20,70" value="cara_med"
            class="svg-diente {{ needle(needle($cond)->cara_med)->getClasses }}" />
        <text x="13" y="80" class="svg-text-sm">M</text>
    </g>
    <!--OCLUSALES-->
    @switch(needle($diente->tipoOclusal)->clave)
        @case('oclusal_tipo_1d1m')
            <g>
                <polygon points="20,70 30,70 30,90 20,90"
                    class="svg-diente {{ needle(needle($cond)->oclusal_a)->getClasses }}" />
                <polygon points="30,70 40,70 40,90 30,90"
                    class="svg-diente {{ needle(needle($cond)->oclusal_b)->getClasses }}" />
            </g>
        @break

        @case('oclusal_tipo_1v1p')
            <g>
                <polygon points="20,70 40,70 40,80 20,80"
                    class="svg-diente {{ needle(needle($cond)->oclusal_a)->getClasses }}" />
                <polygon points="20,80 40,80 40,90 20,90"
                    class="svg-diente {{ needle(needle($cond)->oclusal_b)->getClasses }}" />
            </g>
        @break

        @case('oclusal_tipo_2v1p')
            <g>
                <polygon points="20,70 30,70 30,80 20,80"
                    class="svg-diente {{ needle(needle($cond)->oclusal_a)->getClasses }}" />
                <polygon points="30,70 40,70 40,80 30,80"
                    class="svg-diente {{ needle(needle($cond)->oclusal_b)->getClasses }}" />
                <polygon points="20,80 40,80 40,90 20,90"
                    class="svg-diente {{ needle(needle($cond)->oclusal_c)->getClasses }}" />
            </g>
        @break

        @case('oclusal_tipo_4')
            <g>
                <polygon points="20,70 30,70 30,80 20,80"
                    class="svg-diente {{ needle(needle($cond)->oclusal_a)->getClasses }}" />
                <polygon points="30,70 40,70 40,80 30,80"
                    class="svg-diente {{ needle(needle($cond)->oclusal_b)->getClasses }}" />
                <polygon points="20,80 30,80 30,90 20,90"
                    class="svg-diente {{ needle(needle($cond)->oclusal_c)->getClasses }}" />
                <polygon points="30,80 40,80 40,90 30,90"
                    class="svg-diente {{ needle(needle($cond)->oclusal_d)->getClasses }}" />
            </g>
        @break

        @case('oclusal_tipo_5_2v3p')
            <g>
                <polygon points="20,70 30,70 30,80 20,80"
                    class="svg-diente {{ needle(needle($cond)->oclusal_a)->getClasses }}"></polygon>
                <polygon points="30,70 40,70 40,80 30,80"
                    class="svg-diente {{ needle(needle($cond)->oclusal_b)->getClasses }}" />
                <!--inferior-->
                <polygon points="20,80 26,80 26,90 20,90"
                    class="svg-diente {{ needle(needle($cond)->oclusal_c)->getClasses }}" />
                <polygon points="26,80 34,80 34,90 26,90"
                    class="svg-diente {{ needle(needle($cond)->oclusal_d)->getClasses }}" />
                <polygon points="34,80 40,80 40,90 34,90"
                    class="svg-diente {{ needle(needle($cond)->oclusal_e)->getClasses }}" />
            </g>
        @break

        @case('oclusal_tipo_5_1d_2v2P')
            <g>
                <polygon points="20,70 26,70 26,90 20,90"
                    class="svg-diente {{ needle(needle($cond)->oclusal_a)->getClasses }}" />
                <polygon points="26,70 33,70 33,80 26,80"
                    class="svg-diente {{ needle(needle($cond)->oclusal_d)->getClasses }}" />
                <polygon points="33,70 40,70 40,80 33,80"
                    class="svg-diente {{ needle(needle($cond)->oclusal_e)->getClasses }}" />
                <polygon points="26,80 33,80 33,90 26,90"
                    class="svg-diente {{ needle(needle($cond)->oclusal_b)->getClasses }}" />
                <polygon points="33,80 40,80 40,90 33,90"
                    class="svg-diente {{ needle(needle($cond)->oclusal_c)->getClasses }}" />
            </g>
        @break

        @case('oclusal_tipo_5_2v2P_1m')
            <g>
                <polygon points="20,70 27,70 27,80 20,80"
                    class="svg-diente {{ needle(needle($cond)->oclusal_d)->getClasses }}" />
                <polygon points="27,70 34,70 34,80 27,80"
                    class="svg-diente {{ needle(needle($cond)->oclusal_e)->getClasses }}" />
                <polygon points="34,70 40,70 40,90 34,90"
                    class="svg-diente {{ needle(needle($cond)->oclusal_c)->getClasses }}" />
                <polygon points="20,80 27,80 27,90 20,90"
                    class="svg-diente {{ needle(needle($cond)->oclusal_a)->getClasses }}" />
                <polygon points="27,80 34,80 34,90 27,90"
                    class="svg-diente {{ needle(needle($cond)->oclusal_b)->getClasses }}" />
            </g>
        @break
    @endswitch
    <!--CONDICIONES-->
    @if (needle($cond)->corona)
        <polygon points="10,60 50,60 50,100 10,100"
            class="svg-corona {{ needle(needle($cond)->corona)->getClasses }}" />
    @endif
    @if (needle($cond)->diastema)
        <g>
            <path class="svg-diastema" d="M0 55 C 10 70, 10 95, 0 110"></path>
            <path class="svg-diastema" d="M16 55 C 6 70, 6 95, 16 110"></path>
        </g>
    @endif
    @if (needle($cond)->apa_ort_fijo)
        <g  class="svg-corona {{ needle(needle($cond)->apa_ort_fijo)->getClasses }}">
            <line x1="0" y1="8" x2="53" y2="8"></line>
            <polygon style="fill:#fff!important;" points="20,1 35,1 35,15 20,15" />
            <polygon style="fill:#000!important;" points="27,7 28,7 28,8 27,8" />
        </g>
    @endif
    @if (needle($cond)->apa_ort_removible)
        <g class="svg-corona {{ needle(needle($cond)->apa_ort_removible)->getClasses }}">
            <polyline points="0,20 28,2 53,20" />
        </g>
    @endif
    @if (needle($cond)->fusion)
        <ellipse cx="30" cy="8" rx="10" ry="5"
            class="{{ needle(needle($cond)->fusion)->getClasses }}" />
    @endif
    @if (needle($cond)->pieza_dentaria_ausente)
        <g  class="{{ needle(needle($cond)->pieza_dentaria_ausente)->getClasses }}">
            <line x1="5" y1="55" x2="55" y2="100">
            </line>
            <line x1="55" y1="55" x2="5" y2="100">
            </line>
        </g>
    @endif
</svg>
