<html>

<svg height="100" width="100" viewBox="0 0 53 140" class="{{ $diente->transform_svg }}">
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

        @case('raiz_tipo_2_a')
            <g value="raiz_dos_a">
                <polygon points="30,60 37,25 45,60" class="svg-raiz_dotted" />
                <polygon points="17,60 25,25 35,60" class="svg-raiz" />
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
        <polygon points="10,60 20,70 40,70 50,60" value="cara_ves" class="svg-diente" />
        <text x="28" y="67" class="svg-text-sm">V</text>
    </g>
    <g>
        <polygon points="50,60 50,100 40,90 40,70" value="cara_med" class="svg-diente" />
        <text x="43" y="80" class="svg-text-sm">M</text>
    </g>
    <g>
        <polygon points="50,100 10,100 20,90 40,90" value="cara_int" class="svg-diente" />
        <text x="29" y="97" class="svg-text-sm">I</text>
    </g>
    <g>
        <polygon points="10,60 10,100 20,90 20,70" value="cara_dis" class="svg-diente" />
        <text x="13" y="80" class="svg-text-sm">D</text>
    </g>
    <polygon points="10,60 50,60 50,100 10,100" class="svg-corona svg-blue" />
</svg>

</html>
