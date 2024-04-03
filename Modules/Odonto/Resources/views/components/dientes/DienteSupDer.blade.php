@php
    $cond = needle($customDiente)->preProcCond;
@endphp
@php
    if ($diente->id == 16) {
        //dd(needle($customDiente)->preProcCond, needle($cond)->oclusal_c);
    }
@endphp
<svg viewBox="0 0 53 160" class="svg-odonto-container {{ $diente->transform_svg }}">
    <text x="23" y="17">
        {{ $diente->Name }}
    </text>
    <!--START RAIZ-->
    @switch(needle($diente->Raiz)->clave)
        @case('raiz_tipo_1')
            <g value="raiz_uno">
                <polygon points="15,80 30,45 45,80" class="svg-raiz" />
            </g>
        @break

        @case('raiz_tipo_2')
            <g value="raiz_dos">
                <polygon points="25,80 35,45 50,80" class="svg-raiz" />
                <polygon points="10,80 20,45 35,80" class="svg-raiz" />
            </g>
        @break

        @case('raiz_tipo_2_a')
            <g value="raiz_dos_b">
                <polygon points="30,80 37,45 45,80" class="svg-raiz_dotted" />
                <polygon points="17,80 25,45 35,80" class="svg-raiz" />
            </g>
        @break

        @case('raiz_tipo_2_b')
            <g value="raiz_dos_a">
                <polygon points="17,80 25,45 35,80" class="svg-raiz_dotted" />
                <polygon points="30,80 37,45 45,80" class="svg-raiz" />
            </g>
        @break

        @default
            <g value="raiz_tres">
                <polygon points="15,80 30,45 45,80" class="svg-raiz" />
                <polygon points="10,80 20,45 30,80 40,45 50,80" class="svg-raiz" />
            </g>
    @endswitch
    <!--END RAIZ-->
    <g>
        <polygon points="10,80 20,90 40,90 50,80" value="cara_ves"
            class="svg-diente {{ needle(needle($cond)->cara_ves)->getClasses }}" />
        <text x="28" y="87" class="svg-text-sm">V</text>
    </g>
    <g>
        <polygon points="50,80 50,120 40,110 40,90" value="cara_med"
            class="svg-diente {{ needle(needle($cond)->cara_med)->getClasses }}" />
        <text x="43" y="100" class="svg-text-sm">M</text>
    </g>
    <g>
        <polygon points="50,120 10,120 20,110 40,110" value="cara_int"
            class="svg-diente {{ needle(needle($cond)->cara_int)->getClasses }}" />
        <text x="29" y="117" class="svg-text-sm">P</text>
    </g>
    <g>
        <polygon points="10,80 10,120 20,110 20,90" value="cara_dis"
            class="svg-diente {{ needle(needle($cond)->cara_dis)->getClasses }}" />
        <text x="13" y="100" class="svg-text-sm">D</text>
    </g>
    <!--OCLUSALES-->
    @switch(needle($diente->Oclusal)->clave)
        @case('oclusal_tipo_1d1m')
            <g>
                <polygon points="20,90 30,90 30,110 20,110"
                    class="svg-diente {{ needle(needle($cond)->oclusal_a)->getClasses }}" />
                <polygon points="30,90 40,90 40,110 30,110"
                    class="svg-diente {{ needle(needle($cond)->oclusal_b)->getClasses }}" />
            </g>
        @break

        @case('oclusal_tipo_1v1p')
            <g>
                <polygon points="20,90 40,90 40,100 20,100"
                    class="svg-diente {{ needle(needle($cond)->oclusal_a)->getClasses }}" />
                <polygon points="20,100 40,100 40,110 20,110"
                    class="svg-diente {{ needle(needle($cond)->oclusal_b)->getClasses }}" />
            </g>
        @break

        @case('oclusal_tipo_2v1p')
            <g>
                <polygon points="20,90 30,90 30,100 20,100"
                    class="svg-diente {{ needle(needle($cond)->oclusal_a)->getClasses }}" />
                <polygon points="30,90 40,90 40,100 30,100"
                    class="svg-diente {{ needle(needle($cond)->oclusal_b)->getClasses }}" />
                <polygon points="20,100 40,100 40,110 20,110"
                    class="svg-diente {{ needle(needle($cond)->oclusal_c)->getClasses }}" />
            </g>
        @break

        @case('oclusal_tipo_4')
            <g>
                <polygon points="20,90 30,90 30,100 20,100"
                    class="svg-diente {{ needle(needle($cond)->oclusal_a)->getClasses }}" />
                <polygon points="30,90 40,90 40,100 30,100"
                    class="svg-diente {{ needle(needle($cond)->oclusal_b)->getClasses }}" />
                <polygon points="20,100 30,100 30,110 20,110"
                    class="svg-diente {{ needle(needle($cond)->oclusal_c)->getClasses }}" />
                <polygon points="30,100 40,100 40,110 30,110"
                    class="svg-diente {{ needle(needle($cond)->oclusal_d)->getClasses }}" />
            </g>
        @break

        @case('oclusal_tipo_5_2v3p')
            <g>
                <polygon points="20,90 30,90 30,100 20,100"
                    class="svg-diente {{ needle(needle($cond)->oclusal_a)->getClasses }}"></polygon>
                <polygon points="30,90 40,90 40,100 30,100"
                    class="svg-diente {{ needle(needle($cond)->oclusal_b)->getClasses }}" />
                <!--inferior-->
                <polygon points="20,100 26,100 26,110 20,110"
                    class="svg-diente {{ needle(needle($cond)->oclusal_c)->getClasses }}" />
                <polygon points="26,100 34,100 34,110 26,110"
                    class="svg-diente {{ needle(needle($cond)->oclusal_d)->getClasses }}" />
                <polygon points="34,100 40,100 40,110 34,110"
                    class="svg-diente {{ needle(needle($cond)->oclusal_e)->getClasses }}" />
            </g>
        @break

        @case('oclusal_tipo_5_1d_2v2P')
            <g>
                <polygon points="20,90 26,90 26,110 20,110"
                    class="svg-diente {{ needle(needle($cond)->oclusal_a)->getClasses }}" />
                <polygon points="26,90 33,90 33,100 26,100"
                    class="svg-diente {{ needle(needle($cond)->oclusal_d)->getClasses }}" />
                <polygon points="33,90 40,90 40,100 33,100"
                    class="svg-diente {{ needle(needle($cond)->oclusal_e)->getClasses }}" />
                <polygon points="26,100 33,100 33,110 26,110"
                    class="svg-diente {{ needle(needle($cond)->oclusal_b)->getClasses }}" />
                <polygon points="33,100 40,100 40,110 33,110"
                    class="svg-diente {{ needle(needle($cond)->oclusal_c)->getClasses }}" />
            </g>
        @break

        @case('oclusal_tipo_5_2v2P_1m')
            <g>
                <polygon points="20,90 27,90 27,100 20,100"
                    class="svg-diente {{ needle(needle($cond)->oclusal_d)->getClasses }}" />
                <polygon points="27,90 34,90 34,100 27,100"
                    class="svg-diente {{ needle(needle($cond)->oclusal_e)->getClasses }}" />
                <polygon points="34,90 40,90 40,110 34,110"
                    class="svg-diente {{ needle(needle($cond)->oclusal_c)->getClasses }}" />
                <polygon points="20,100 27,100 27,110 20,110"
                    class="svg-diente {{ needle(needle($cond)->oclusal_a)->getClasses }}" />
                <polygon points="27,100 34,100 34,110 27,110"
                    class="svg-diente {{ needle(needle($cond)->oclusal_b)->getClasses }}" />
            </g>
        @break
    @endswitch
    <!--CONDICIONES-->
    @if (needle($cond)->corona)
        <polygon points="10,80 50,80 50,120 10,120"
            class="svg-corona {{ needle(needle($cond)->corona)->getClasses }}" />
    @endif
    @if (needle($cond)->diastema)
        <g>
            <path class="svg-diastema" d="M0 75 C 10 90, 10 115, 0 130"></path>
            <path class="svg-diastema" d="M16 75 C 6 90, 6 115, 16 130"></path>
        </g>
    @endif
    @if (needle($cond)->apa_ort_fijo)
        <g class="{{ needle(needle($cond)->apa_ort_fijo)->getClasses }}">
            <line x1="0" y1="28" x2="53" y2="28"></line>
            <polygon style="fill:#fff!important;" points="20,21 35,21 35,35 20,35" />
            <polygon style="fill:#000!important;" points="27,27 28,27 28,28 27,28" />
        </g>
    @endif
    @if (needle($cond)->apa_ort_removible)
        <g class="{{ needle(needle($cond)->apa_ort_removible)->getClasses }}">
            <polyline points="0,40 28,22 53,40" />
        </g>
    @endif
    @if (needle($cond)->fusion)
        <ellipse cx="25" cy="12" rx="23" ry="10"
            class="{{ needle(needle($cond)->fusion)->getClasses }}" />
    @endif
    @if (needle($cond)->geminacion)
        <ellipse cx="30" cy="12" rx="15" ry="10"
            class="{{ needle(needle($cond)->geminacion)->getClasses }}" />
    @endif
    @if (needle($cond)->pieza_dentaria_ausente)
        <g class="{{ needle(needle($cond)->pieza_dentaria_ausente)->getClasses }}">
            <line x1="5" y1="75" x2="55" y2="120">
            </line>
            <line x1="55" y1="75" x2="5" y2="120">
            </line>
        </g>
    @endif
    @if (needle($cond)->espigo_munon)
        <g class="{{ needle(needle($cond)->espigo_munon)->getClasses }}">
            <polygon points="20,90 40,90 40,110 20,110" />
            <line x1="30" y1="90" x2="20" y2="45"></line>
            <line x1="30" y1="90" x2="30" y2="45"></line>
            <line x1="30" y1="90" x2="40" y2="45"></line>
        </g>
    @endif
    @if (needle($cond)->edentulos)
        <g class="{{ needle(needle($cond)->edentulos)->getClasses }}">
            <line x1="0" y1="100" x2="53" y2="100" class="svg-blue"></line>
        </g>
    @endif
    @if (needle($cond)->pieza_dentaria_erupcion)
        <g class="svg-blue {{ needle(needle($cond)->pieza_dentaria_erupcion)->getClasses }}">
            <polyline points="30,50 25,60 40,65 20,70 45,80 15,90 50,100 30,110 30,100" />
            <polyline points="30,110 40,115" />
        </g>
    @endif
    @if (needle($cond)->pieza_dentaria_extruida)
        <g class="svg-blue {{ needle(needle($cond)->pieza_dentaria_extruida)->getClasses }}">
            <line x1="30" y1="120" x2="30" y2="150"></line>
            <polyline points="20,140 30,150 40,140"></polyline>
        </g>
    @endif
    @if (needle($cond)->pieza_dentaria_intruida)
        <g class="svg-blue {{ needle(needle($cond)->pieza_dentaria_intruida)->getClasses }}">
            <line x1="30" y1="120" x2="30" y2="150"></line>
            <polyline points="20,130 30,120 40,130"></polyline>
        </g>
    @endif
    @if (needle($cond)->pieza_dentaria_clavija)
        <g class="svg-blue {{ needle(needle($cond)->pieza_dentaria_clavija)->getClasses }}">
            <polygon points="18,40 30,20 42,40" />
        </g>
    @endif
    @if (needle($cond)->pieza_dentaria_supernumeraria)
        <g class="svg-blue {{ needle(needle($cond)->pieza_dentaria_supernumeraria)->getClasses }}">
            <circle cx="10" cy="60" r="10" />
            <text x="5" y="65">
                S
            </text>
        </g>
    @endif
    @if (needle($cond)->pulpotomia)
        <g class="{{ needle(needle($cond)->pulpotomia)->getClasses }}">
            <polygon points="20,90 40,90 40,110 20,110" />
        </g>
    @endif
    @if (needle($cond)->tratamiento_conducto)
        <g class="{{ needle(needle($cond)->tratamiento_conducto)->getClasses }}">
            <line x1="30" y1="50" x2="30" y2="100"></line>
        </g>
    @endif
    @if (needle($cond)->frac_dental_corona)
        <g class="{{ needle(needle($cond)->frac_dental_corona)->getClasses }}">
            <line x1="10" y1="100" x2="50" y2="80"></line>
        </g>
    @endif
    @if (needle($cond)->frac_dental_raiz)
        <g class="{{ needle(needle($cond)->frac_dental_raiz)->getClasses }}">
            <line x1="10" y1="90" x2="30" y2="50"></line>
        </g>
    @endif
    @if (needle($cond)->protesis_dental_parcial_fija)
        <g class="{{ needle(needle($cond)->protesis_dental_parcial_fija)->getClasses }}">
            <line x1="0" y1="24" x2="53" y2="24"></line>
            <line x1="30" y1="24" x2="30" y2="35"></line>
        </g>
    @endif
    @if (needle($cond)->protesis_dental_completa)
        <g class="{{ needle(needle($cond)->protesis_dental_completa)->getClasses }}">
            <line x1="0" y1="24" x2="53" y2="24"></line>
            <line x1="0" y1="32" x2="53" y2="32"></line>
        </g>
    @endif
    @if (needle($cond)->protesis_dental_parcial_removible)
        <g class="{{ needle(needle($cond)->protesis_dental_parcial_removible)->getClasses }}">
            <line x1="0" y1="24" x2="53" y2="24"></line>
            <line x1="0" y1="32" x2="53" y2="32"></line>
        </g>
    @endif
    @if (needle($cond)->sellantes)
        <g class="{{ needle(needle($cond)->sellantes)->getClasses }}">
            <line x1="20" y1="100" x2="40" y2="100"></line>
            <line x1="30" y1="90" x2="30" y2="110"></line>
        </g>
    @endif
    @if (needle($cond)->giroversion_der)
        <g class="svg-blue">
            <path fill="none" stroke-width="3" d="M10 125 C 20 145, 40 145, 50 125"></path>
            <path fill="none" stroke-width="3" d="M40 125 L 50 125 L 50 135"></path>
        </g>
    @endif
    @if (needle($cond)->giroversion_izq)
        <g class="svg-blue">
            <path fill="none" stroke-width="3" d="M10 125 C 20 145, 40 145, 50 125"></path>
            <path fill="none" stroke-width="3" d="M20 125 L 10 125 L 10 135"></path>
        </g>
    @endif
</svg>
