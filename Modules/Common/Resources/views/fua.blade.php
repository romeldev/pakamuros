<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body class="svg-container">
    {{-- <svg xmlns='http://www.w3.org/2000/svg'> --}}
    {{-- <svg xmlns='http://www.w3.org/2000/svg'> --}}
        <svg xmlns='http://www.w3.org/2000/svg' viewBox="0 0 2040 2700" preserveAspectRatio="none">
            <rect width="2040" height="2600" fill="#ffffff" />
            <g transform="translate(50 0)">
                <style>
                    .box-gris {
                        fill: #e9e9e9;
                        stroke: #000000;
                        stroke-width: 2;
                    }

                    .box-white {
                        fill: #ffffff;
                        stroke: #000000;
                        stroke-width: 2;
                    }

                    .text-bold {
                        font-weight: bold;
                    }
                </style>
                <g>
                    <g>
                        <rect y="1460" width="1210" height="380" class="box-white" />
                        <rect y="1460" width="1210" height="30" class="box-gris" />
                        <text x="390" y="1480" font-size="20" class="text-bold">ACTIVIDADES
                            PREVENTIVAS Y OTROS</text>
                        <g>
                            <g>
                                <rect y="1490" width="270" height="30" class="box-gris" />
                                <text x="90" y="1510" font-size="20" class="text-bold">PESO
                                    (Kg)</text>
                                <rect x="270" y="1490" width="120" height="30" class="box-white" />
                            </g>
                            <g>
                                <rect x="390" y="1490" width="270" height="30" class="box-gris" />
                                <text x="480" y="1510" font-size="20" class="text-bold">TALLA
                                    (cm)</text>
                                <rect x="660" y="1490" width="120" height="30" class="box-white" />
                            </g>
                            <g>
                                <rect x="780" y="1490" width="270" height="30" class="box-gris" />
                                <text x="870" y="1510" font-size="20" class="text-bold">P.A.(mmHg)</text>
                                <rect x="1050" y="1490" width="160" height="30" class="box-white" />
                            </g>
                        </g>
                        <!-- DE LA GESTANTE -->
                        <g>
                            <rect id="ges-head" y="1520" width="220" height="45" class="box-gris" />
                            <text x="10" y="1550" font-size="20" class="text-bold">DE LA GESTANTE</text>
                            <g>
                                <g id="apo-gest-lblval">
                                    <rect y="1565" width="170" height="40" class="box-gris" />
                                    <rect x="170" y="1565" width="50" height="40" class="box-white" />
                                </g>
                                <text x="10" y="1590" font-size="14" class="text-bold">CPN (N°)</text>
                            </g>
                            <g>
                                <use xlink:href="#apo-gest-lblval" transform="scale(1 1) translate(0 40)" />
                                <text x="10" y="1630" font-size="14" class="text-bold">EDAD GEST</text>
                            </g>
                            <g>
                                <use xlink:href="#apo-gest-lblval" transform="scale(1 1) translate(0 80)" />
                                <text x="10" y="1670" font-size="14" class="text-bold">ALTURA
                                    UTERINA</text>
                            </g>
                            <g>
                                <use xlink:href="#apo-gest-lblval" transform="scale(1 1) translate(0 120)" />
                                <text x="10" y="1710" font-size="14" class="text-bold">PARTO
                                    VERTICAL</text>
                            </g>
                            <g>
                                <use xlink:href="#apo-gest-lblval" transform="scale(1 1) translate(0 160)" />
                                <text x="10" y="1750" font-size="14" class="text-bold">CONTROL PUERP
                                    (N°)</text>
                            </g>
                        </g>
                        <!-- DEL RECIEN NACIDO -->
                        <g>
                            <g>
                                <use xlink:href="#ges-head" transform="scale(1.18 1) translate(189 0)" />
                                <text x="260" y="1550" font-size="20" class="text-bold">DEL RECIEN
                                    NACIDO</text>
                            </g>
                            <g>
                                <g id="apo-rn-lblval">
                                    <rect x="223" y="1565" width="170" height="40" class="box-gris" />
                                    <rect x="393" y="1565" width="90" height="40" class="box-white" />
                                </g>
                                <text x="233" y="1590" font-size="14" class="text-bold">EDAD GEST RN
                                    (SEM)</text>
                            </g>
                            <g>
                                <rect id="rn-apgar-lbl" x="223" y="1605" width="70" height="80" class="box-white" />
                                <text x="230" y="1650" font-size="14" class="text-bold">APGAR</text>
                                <rect id="rn-apgar" x="293" y="1605" width="40" height="80" class="box-gris" />
                                <text x="310" y="1650" font-size="14" class="text-bold">1°</text>
                                <use xlink:href="#rn-apgar" transform="translate(40 0)" class="box-white" />
                                <use xlink:href="#rn-apgar" transform="translate(80 0)" />
                                <text x="390" y="1650" font-size="14" class="text-bold">5°</text>
                                <use xlink:href="#rn-apgar-lbl" transform="translate(190 0)" />
                            </g>
                            <g>
                                <use xlink:href="#apo-rn-lblval" transform="translate(0 120)" />
                                <text x="245" y="1700" font-size="14" class="text-bold">CORTE TARDIO
                                    DE</text>
                                <text x="240" y="1715" font-size="14" class="text-bold">CORDON (2 A 3
                                    MIN)</text>
                            </g>
                        </g>
                        <!-- GEST/RN/NIÑO/ADOLESCENTE/JOVEN/ADULT -->
                        <g>
                            <g>
                                <rect x="486" y="1520" width="480" height="45" class="box-gris" />
                                <defs>
                                    <!-- define lines for text lies on -->
                                    <path id="path1" d="M500,1535 H950 M500,1555 H950" stroke="blue" stroke-width="1"></path>
                                </defs>
                                <use xlink:href="#path1" x="0" y="35" stroke="blue" stroke-width="1" />
                                <text transform="translate(500,1535)" fill="red" font-size="20">
                                    <textPath xlink:href="#path1">GESTANTE/RN/NIÑO/ADOLESCENTE/JOVEN Y ADULTO/ ADULTO MAYOR
                                    </textPath>
                                </text>
                                <!-- <text x="490" y="1550" font-size="20" class="text-bold">GESTANTE/RN/NIÑO/ADOLESCENTE/JOVEN Y
                                    ADULTO/ ADULTO MAYOR</text> -->
                            </g>

                        </g>

                    </g>
                </g>
                <!-- VACUNAS Y N° DE DOSIS -->
                <g>
                    <rect x="1220" y="1460" width="710" height="380" class="box-white" />
                </g>

            </g>
        </svg>




</body>

</html>
<style>
    html,
    body,
    * {
        margin: 0;
        padding: 0;
    }

    /* set svg fill page */
    svg {
        top: 0;
        left: 0;
        bottom: 0;
        width: 62rem;
        height: 87rem;
    }
</style>
