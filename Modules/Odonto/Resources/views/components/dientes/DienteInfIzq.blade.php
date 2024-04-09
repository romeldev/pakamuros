@php
    $cond = needle($customDiente)->preProcCond;
@endphp
<svg viewBox="0 0 53 160" class="svg-odonto-container {{ $diente->transform_svg }}">
    <text x="23" y="152">
        {{ $diente->Name }}
    </text>
    <!--START RAIZ-->
    @switch(needle($diente->Raiz)->clave)
        @case('raiz_tipo_1')
            <g value="raiz_uno">
                <polygon points="15,80 30,115 45,80" class="svg-raiz" />
            </g>
        @break

        @case('raiz_tipo_2')
            <g value="raiz_dos">
                <polygon points="25,80 35,115 50,80" class="svg-raiz" />
                <polygon points="10,80 20,115 35,80" class="svg-raiz" />
            </g>
        @break

        @case('raiz_tipo_2_a')
            <g value="raiz_dos_a">
                <polygon points="30,80 37,115 45,80" class="svg-raiz_dotted" />
                <polygon points="17,80 25,115 35,80" class="svg-raiz" />
            </g>
        @break

        @default
            <g value="raiz_tres">
                <polygon points="15,80 30,115 45,80" class="svg-raiz" />
                <polygon points="10,80 20,115 30,80 40,115 50,80" class="svg-raiz" />
            </g>
    @endswitch
    <!--DIENTE-->
    <g>
        <polygon points="10,40 50,40 40,50 20,50" value="cara_int"
            class="svg-diente {{ needle(needle($cond)->cara_int)->getClasses }}" />
        <text x="28" y="47" class="svg-text-sm">L</text>
    </g>
    <g>
        <polygon points="50,40 50,80 40,70 40,50" value="cara_dis"
            class="svg-diente {{ needle(needle($cond)->cara_dis)->getClasses }}" />
        <text x="43" y="62" class="svg-text-sm">D</text>
    </g>
    <g>
        <polygon points="50,80 10,80 20,70 40,70" value="cara_ves"
            class="svg-diente {{ needle(needle($cond)->cara_ves)->getClasses }}" />
        <text x="28" y="77" class="svg-text-sm">V</text>
    </g>
    <g>
        <polygon points="10,80 20,70 20,50 10,40" value="cara_med"
            class="svg-diente {{ needle(needle($cond)->cara_med)->getClasses }}" />
        <text x="12" y="63" class="svg-text-sm">M</text>
    </g>
    <!--OCLUSALES-->
    @switch(needle($diente->Oclusal)->clave)
        @case('oclusal_tipo_1d1m')
            <g>
                <polygon points="20,50 30,50 30,70 20,70"
                    class="svg-diente {{ needle(needle($cond)->oclusal_a)->getClasses }}" />
                <polygon points="30,50 40,50 40,70 30,70"
                    class="svg-diente {{ needle(needle($cond)->oclusal_b)->getClasses }}" />
            </g>
        @break

        @case('oclusal_tipo_1v1p')
            <g>
                <polygon points="20,50 40,50 40,60 20,60"
                    class="svg-diente {{ needle(needle($cond)->oclusal_a)->getClasses }}" />
                <polygon points="20,60 40,60 40,70 20,70"
                    class="svg-diente {{ needle(needle($cond)->oclusal_b)->getClasses }}" />
            </g>
        @break

        @case('oclusal_tipo_2v1p')
            <g>
                <polygon points="20,50 30,50 30,60 20,60"
                    class="svg-diente {{ needle(needle($cond)->oclusal_a)->getClasses }}" />
                <polygon points="30,50 40,50 40,60 30,60"
                    class="svg-diente {{ needle(needle($cond)->oclusal_b)->getClasses }}" />
                <polygon points="20,60 40,60 40,70 20,70"
                    class="svg-diente {{ needle(needle($cond)->oclusal_c)->getClasses }}" />
            </g>
        @break

        @case('oclusal_tipo_4')
            <g>
                <polygon points="20,50 30,50 30,60 20,60"
                    class="svg-diente {{ needle(needle($cond)->oclusal_a)->getClasses }}" />
                <polygon points="30,50 40,50 40,60 30,60"
                    class="svg-diente {{ needle(needle($cond)->oclusal_b)->getClasses }}" />
                <polygon points="20,60 30,60 30,70 20,70"
                    class="svg-diente {{ needle(needle($cond)->oclusal_c)->getClasses }}" />
                <polygon points="30,60 40,60 40,70 30,70"
                    class="svg-diente {{ needle(needle($cond)->oclusal_d)->getClasses }}" />
            </g>
        @break

        @case('oclusal_tipo_5_2v3p')
            <g>
                <polygon points="20,50 30,50 30,60 20,60"
                    class="svg-diente {{ needle(needle($cond)->oclusal_a)->getClasses }}"></polygon>
                <polygon points="30,50 40,50 40,60 30,60"
                    class="svg-diente {{ needle(needle($cond)->oclusal_b)->getClasses }}" />
                <!--inferior-->
                <polygon points="20,60 26,60 26,70 20,70"
                    class="svg-diente {{ needle(needle($cond)->oclusal_c)->getClasses }}" />
                <polygon points="26,60 34,60 34,70 26,70"
                    class="svg-diente {{ needle(needle($cond)->oclusal_d)->getClasses }}" />
                <polygon points="34,60 40,60 40,70 34,70"
                    class="svg-diente {{ needle(needle($cond)->oclusal_e)->getClasses }}" />
            </g>
        @break

        @case('oclusal_tipo_5_2v2P_1m')
            <g>
                <polygon points="20,50 26,50 26,70 20,70"
                    class="svg-diente {{ needle(needle($cond)->oclusal_a)->getClasses }}" />
                <polygon points="26,50 33,50 33,60 26,60"
                    class="svg-diente {{ needle(needle($cond)->oclusal_d)->getClasses }}" />
                <polygon points="33,50 40,50 40,60 33,60"
                    class="svg-diente {{ needle(needle($cond)->oclusal_e)->getClasses }}" />
                <polygon points="26,60 33,60 33,70 26,70"
                    class="svg-diente {{ needle(needle($cond)->oclusal_b)->getClasses }}" />
                <polygon points="33,60 40,60 40,70 33,70"
                    class="svg-diente {{ needle(needle($cond)->oclusal_c)->getClasses }}" />
            </g>
        @break

        @case('oclusal_tipo_5_1d_2v2P')
            <g>
                <polygon points="20,50 27,50 27,60 20,60"
                    class="svg-diente {{ needle(needle($cond)->oclusal_d)->getClasses }}" />
                <polygon points="27,50 34,50 34,60 27,60"
                    class="svg-diente {{ needle(needle($cond)->oclusal_e)->getClasses }}" />
                <polygon points="34,50 40,50 40,70 34,70"
                    class="svg-diente {{ needle(needle($cond)->oclusal_c)->getClasses }}" />
                <polygon points="20,60 27,60 27,70 20,70"
                    class="svg-diente {{ needle(needle($cond)->oclusal_a)->getClasses }}" />
                <polygon points="27,60 34,60 34,70 27,70"
                    class="svg-diente {{ needle(needle($cond)->oclusal_b)->getClasses }}" />
            </g>
        @break
    @endswitch
    <!--CONDICIONES-->
    @if (needle($cond)->corona)
        <polygon points="10,40 50,40 50,80 10,80" class="svg-corona {{ needle(needle($cond)->corona)->getClasses }}" />
    @endif
    @if (needle($cond)->diastema)
        <g>
            <path class="svg-diastema" d="M0 35 C 10 50, 10 75, 0 90"></path>
            <path class="svg-diastema" d="M16 35 C 6 50, 6 75, 16 90"></path>
        </g>
    @endif
    @if (needle($cond)->apa_ort_fijo)
        <g class="{{ needle(needle($cond)->apa_ort_fijo)->getClasses }}">
            <line x1="0" y1="128" x2="53" y2="128"></line>
            <polygon style="fill:#fff!important;" points="20,121 35,121 35,135 20,135" />
            <polygon style="fill:#000!important;" points="27,127 28,127 28,128 27,128" />
        </g>
    @endif
    @if (needle($cond)->apa_ort_removible)
        <g class="{{ needle(needle($cond)->apa_ort_removible)->getClasses }}">
            <polyline points="0,115 28,137 53,115" />
        </g>
    @endif
    @if (needle($cond)->fusion)
        <ellipse cx="30" cy="148" rx="23" ry="10"
            class="{{ needle(needle($cond)->fusion)->getClasses }}" />
    @endif
    @if (needle($cond)->geminacion)
        <ellipse cx="30" cy="148" rx="15" ry="10"
            class="{{ needle(needle($cond)->geminacion)->getClasses }}" />
    @endif
    @if (needle($cond)->pieza_dentaria_ausente)
        <g class="{{ needle(needle($cond)->pieza_dentaria_ausente)->getClasses }}">
            <polyline points="5,35 55,80" />
            <polyline points="55,35 5,80" />
        </g>
    @endif
    @if (needle($cond)->espigo_munon)
        <g class="{{ needle(needle($cond)->espigo_munon)->getClasses }}">
            <polygon points="20,50 40,50 40,70 20,70" />
            <line x1="30" y1="70" x2="20" y2="115"></line>
            <line x1="30" y1="70" x2="30" y2="115"></line>
            <line x1="30" y1="70" x2="40" y2="115"></line>
        </g>
    @endif
    @if (needle($cond)->edentulos)
        <g class="{{ needle(needle($cond)->edentulos)->getClasses }}">
            <line x1="0" y1="60" x2="53" y2="60" class="svg-blue"></line>
        </g>
    @endif
    @if (needle($cond)->pieza_dentaria_erupcion)
        <g class="svg-blue {{ needle(needle($cond)->pieza_dentaria_erupcion)->getClasses }}">
            <polyline points="25,100 40,90 20,85 45,80 15,70 50,60 30,50 30,60" />
            <polyline points="30,50 40,45" />
        </g>
    @endif
    @if (needle($cond)->pieza_dentaria_extruida)
        <g class="svg-blue {{ needle(needle($cond)->pieza_dentaria_extruida)->getClasses }}">
            <line x1="30" y1="10" x2="30" y2="40"></line>
            <polyline points="20,20 30,10 40,20"></polyline>
        </g>
    @endif
    @if (needle($cond)->pieza_dentaria_intruida)
        <g class="svg-blue {{ needle(needle($cond)->pieza_dentaria_intruida)->getClasses }}">
            <line x1="30" y1="10" x2="30" y2="40"></line>
            <polyline points="20,30 30,40 40,30"></polyline>
        </g>
    @endif
    @if (needle($cond)->pieza_dentaria_clavija)
        <g class="svg-blue {{ needle(needle($cond)->pieza_dentaria_clavija)->getClasses }}">
            <polygon points="18,120 30,140 42,120" />
        </g>
    @endif
    @if (needle($cond)->pieza_dentaria_supernumeraria)
        <g class="svg-blue {{ needle(needle($cond)->pieza_dentaria_supernumeraria)->getClasses }}">
            <circle cx="10" cy="100" r="10" />
            <text x="5" y="105">
                S
            </text>
        </g>
    @endif
    @if (needle($cond)->pulpotomia)
        <g class="{{ needle(needle($cond)->pulpotomia)->getClasses }}">
            <polygon points="20,50 40,50 40,70 20,70" />
        </g>
    @endif
    @if (needle($cond)->tratamiento_conducto)
        <g class="{{ needle(needle($cond)->tratamiento_conducto)->getClasses }}">
            <line x1="30" y1="60" x2="30" y2="110"></line>
        </g>
    @endif
    @if (needle($cond)->frac_dental_corona)
        <g class="{{ needle(needle($cond)->frac_dental_corona)->getClasses }}">
            <line x1="10" y1="80" x2="50" y2="60"></line>
        </g>
    @endif
    @if (needle($cond)->frac_dental_raiz)
        <g class="{{ needle(needle($cond)->frac_dental_raiz)->getClasses }}">
            <line x1="30" y1="110" x2="50" y2="70"></line>
        </g>
    @endif

    @if (needle($cond)->protesis_dental_parcial_fija)
        <g class="{{ needle(needle($cond)->protesis_dental_parcial_fija)->getClasses }}">
            <line x1="0" y1="130" x2="53" y2="130"></line>
            <line x1="30" y1="130" x2="30" y2="120"></line>
        </g>
    @endif
    @if (needle($cond)->protesis_dental_completa)
        <g class="{{ needle(needle($cond)->protesis_dental_completa)->getClasses }}">
            <line x1="0" y1="130" x2="53" y2="130"></line>
            <line x1="0" y1="124" x2="53" y2="124"></line>
        </g>
    @endif
    @if (needle($cond)->protesis_dental_parcial_removible)
        <g class="{{ needle(needle($cond)->protesis_dental_parcial_removible)->getClasses }}">
            <line x1="0" y1="130" x2="53" y2="130"></line>
            <line x1="0" y1="124" x2="53" y2="124"></line>
        </g>
    @endif
    @if (needle($cond)->sellantes)
        <g class="{{ needle(needle($cond)->sellantes)->getClasses }}">
            <line x1="20" y1="60" x2="40" y2="60"></line>
            <line x1="30" y1="50" x2="30" y2="70"></line>
        </g>
    @endif
    @if (needle($cond)->giroversion_der)
        <g class="svg-blue">
            <path fill="none" stroke-width="3" d="M10 35 C 20 15, 40 15, 50 35"></path>
            <path fill="none" stroke-width="3" d="M40 35 L 50 35 L 50 20"></path>
        </g>
    @endif
    @if (needle($cond)->giroversion_izq)
        <g class="svg-blue">
            <path fill="none" stroke-width="3" d="M10 35 C 20 15, 40 15, 50 35"></path>
            <path fill="none" stroke-width="3" d="M20 35 L 10 35 L 10 20"></path>
        </g>
    @endif
</svg>
