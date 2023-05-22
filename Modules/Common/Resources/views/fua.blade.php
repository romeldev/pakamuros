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
        <svg xmlns='http://www.w3.org/2000/svg' viewBox="0 0 2040 2700" preserveAspectRatio="none"
        xmlns:xlink="http://www.w3.org/1999/xlink">
        <rect width="2040" height="2600" fill="#ffffff" />
        <g transform="translate(50 50)">
            <style>
                text {
                    font-family: Arial;
                    letter-spacing: 1;
                }

                tspan {
                    font-family: Arial;
                    letter-spacing: 1;
                }

                .line-black-2 {
                    stroke: #000000;
                    stroke-width: 2;
                }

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

                .text-bold-15 {
                    font-weight: bold;
                    font-size: 15px;
                }

                .text-bold-20 {
                    font-weight: bold;
                    font-size: 30px;
                }

                .text-bold-30 {
                    font-weight: bold;
                    font-size: 30px;
                }
            </style>
            <g>
                <g>
                    <rect width="1940" height="70" class="box-white" />
                    <use xlink:href="#escudo" transform="scale(1.5 1) translate(10 10)" />
                    <rect x="100" width="100" height="70" fill="#000000" />
                    <rect x="200" width="200" height="70" fill="#4C4C4C" />
                    <rect x="400" width="350" height="70" fill="#B2B2B2" />
                    <text x="105" y="45" font-size="30" fill="#ffffff" class="text-bold">PERÚ</text>
                    <text x="250" y="30" font-size="20" fill="#ffffff" class="text-bold">MINISTERIO</text>
                    <text x="250" y="50" font-size="20" fill="#ffffff" class="text-bold">DE SALUD</text>
                    <text x="410" y="45" font-size="20" fill="#ffffff" class="text-bold">SEGURO INTEGRAL
                        DE SALUD</text>
                    <text x="1800" y="60" font-size="17">Cta:</text>
                </g>
                <g>
                    <rect y="70" width="1940" height="30" class="box-gris" />
                    <text x="800" y="90" font-size="20" class="text-bold">FORMATO UNICO DE ATENCIÓN -
                        FUA</text>
                </g>
                <g>
                    <rect x="445" y="100" width="1050" height="20" class="box-gris" />
                    <text x="900" y="117" font-size="15" class="text-bold">NUMERO DE FORMATO</text>
                    <!-- GRILLA N° FORMATO -->
                    <rect id="nf-val" x="445" y="120" width="350" height="50" class="box-white" />
                    <use xlink:href="#nf-val" transform="translate(350 0)" />
                    <use xlink:href="#nf-val" transform="translate(700 0)" />
                    <!-- LABELS AND VALUE -->
                    <text>
                        <tspan x="550" y="155" font-size="30" class="text-bold">00004210</tspan>
                        <tspan x="950" y="155" font-size="30" class="text-bold">22</tspan>
                        <tspan x="1280" y="155" font-size="30" class="text-bold">163901</tspan>
                    </text>
                </g>
            </g>
            <!-- DATOS DE LA INSTITUCION -->
            <g>
                <!-- GRILLA -->
                <g>
                    <rect y="180" width="1940" height="30" class="box-gris" />
                    <text x="700" y="200" font-size="20" class="text-bold">DE LA INSTITUCIÓN PRESTADORA DE SERVICIOS DE
                        SALUD</text>
                    <rect y="210" width="1940" height="40" class="box-gris" />
                    <text>
                        <tspan x="150" y="235" font-size="20" class="text-bold">CÓDIGO RENAES DE LA IPRESS</tspan>
                        <tspan x="1000" y="235" font-size="20" class="text-bold">NOMBRE DE LA IPRESS QUE REALIZA LA ATENCIÓN
                        </tspan>
                    </text>
                    <rect y="250" width="1940" height="40" class="box-white" />
                    <line x1="550" x2="550" y1="180" y2="290" class="line-black-2" />
                </g>
                <!-- VALUES -->
                <text>
                    <tspan x="250" y="280" font-size="30" class="text-bold">04210</tspan>
                    <tspan x="1000" y="280" font-size="30" class="text-bold">HOSPITAL GENERAL JAÉN
                    </tspan>
                </text>
            </g>
            <!-- PERSONAL ATIENDE | LUGAR ATENCION | ATENCION | REFERENCIA REALIZADA POR -->
            <g>
                <g>
                    <rect y="290" width="1940" height="160" class="box-white" />
                    <rect y="290" width="1940" height="40" class="box-gris" />
                    <line id="dips-line" x1="550" x2="550" y1="290" y2="450" class="line-black-2" />
                    <use xlink:href="#dips-line" transform="translate(225 0)" />
                    <use xlink:href="#dips-line" transform="translate(450 0)" />
                    <text>
                        <tspan x="150" y="320" font-size="20" class="text-bold">PERSONAL QUE ATIENDE</tspan>
                        <tspan x="570" y="320" font-size="20" class="text-bold">LUGAR ATENCIÓN</tspan>
                        <tspan x="830" y="320" font-size="20" class="text-bold">ATENCIÓN</tspan>
                        <tspan x="1300" y="320" font-size="20" class="text-bold">REFERENCIA REALIZADA POR</tspan>
                    </text>
                </g>
                <def>
                    <g id="dips-pa-lblval">
                        <rect y="330" width="220" height="40" class="box-gris" />
                        <rect x="220" y="330" width="55" height="40" class="box-white" />
                    </g>
                </def>
                <!-- PERSONA QUE ATIENDE -->
                <g>
                    <use xlink:href="#dips-pa-lblval" transform="translate(0 0)" />
                    <use xlink:href="#dips-pa-lblval" transform="translate(0 40)" />
                    <use xlink:href="#dips-pa-lblval" transform="translate(0 80)" />
                    <rect x="275" y="330" width="275" height="40" class="box-gris" />
                    <text>
                        <tspan x="10" y="355" font-size="14">DE LA IPRESS</tspan>
                        <tspan x="10" y="395" font-size="14">ITINERANTE</tspan>
                        <tspan x="10" y="435" font-size="14">OFERTA FLEXIBLE</tspan>
                        <tspan x="280" y="355" font-size="14">CÓDIGO DE LA OFERTA FLEXIBLE</tspan>
                    </text>
                    <!-- VALUES -->
                    <text>
                        <tspan x="240" y="355" font-size="20" class="text-bold"></tspan>
                        <tspan x="240" y="395" font-size="20" class="text-bold"></tspan>
                        <tspan x="240" y="435" font-size="20" class="text-bold"></tspan>
                        <tspan x="280" y="400" font-size="20" class="text-bold"></tspan>
                    </text>
                </g>
                <!-- LUGAR DE ATENCION -->
                <g>
                    <use xlink:href="#dips-pa-lblval" transform="scale(0.815 1) translate(675 0)" />
                    <use xlink:href="#dips-pa-lblval" transform="scale(0.815 1) translate(675 40)" />
                    <text>
                        <tspan x="560" y="355" font-size="14">INTRAMURAL</tspan>
                        <tspan x="560" y="395" font-size="14">EXTRAMURAL</tspan>
                    </text>
                    <!-- VALUES -->
                    <text>
                        <tspan x="745" y="355" font-size="20" class="text-bold"></tspan>
                        <tspan x="745" y="395" font-size="20" class="text-bold"></tspan>
                    </text>
                </g>
                <!-- ATENCION -->
                <g>
                    <use xlink:href="#dips-pa-lblval" transform="scale(0.815 1) translate(951 0)" />
                    <use xlink:href="#dips-pa-lblval" transform="scale(0.815 1) translate(951 40)" />
                    <use xlink:href="#dips-pa-lblval" transform="scale(0.815 1) translate(951 80)" />
                    <text>
                        <tspan x="785" y="355" font-size="14">AMBULATORIA</tspan>
                        <tspan x="785" y="395" font-size="14">REFERENCIA</tspan>
                        <tspan x="785" y="435" font-size="14">EMERGENCIA</tspan>
                    </text>
                    <!-- VALUES -->
                    <text>
                        <tspan x="970" y="355" font-size="20" class="text-bold"></tspan>
                        <tspan x="970" y="395" font-size="20" class="text-bold"></tspan>
                        <tspan x="970" y="435" font-size="20" class="text-bold"></tspan>
                    </text>
                </g>
                <!-- REFERENCIA REALIZADA POR -->
                <g>
                    <rect x="1000" y="330" width="940" height="40" class="box-gris" />
                    <line id="rrp-line" x1="1235" x2="1235" y1="330" y2="450" class="line-black-2" />
                    <use xlink:href="#rrp-line" transform="translate(470 0)" />
                    <text>
                        <tspan x="1010" y="355" font-size="14">CÓD.RENAES</tspan>
                        <tspan x="1300" y="355" font-size="14">NOMBRE DE LA IPRESS U OFERTA FLEXIBLE</tspan>
                        <tspan x="1730" y="355" font-size="14">N° HOJA DE REFERENCIA</tspan>
                    </text>
                    <!-- VALUES -->
                    <text>
                        <tspan x="1040" y="420" font-size="20" class="text-bold"></tspan>
                        <tspan x="1330" y="420" font-size="20" class="text-bold"></tspan>
                        <tspan x="1760" y="420" font-size="20" class="text-bold"></tspan>
                    </text>
                </g>
            </g>
            <!-- DEL ASEGURADO/USUARIO -->
            <g>
                <rect id="dau-head" y="450" width="1940" height="30" class="box-gris" />
                <use xlink:href="#dau-head" transform="translate(0 30)" />
                <rect y="510" width="970" height="30" class="box-gris" />
                <rect id="dau-value" y="540" width="1940" height="40" class="box-white" />
                <rect x="970" y="510" width="180" height="30" class="box-gris" />
                <rect x="970" y="540" width="180" height="40" class="box-gris" />
                <use xlink:href="#dau-head" transform="translate(0 130)" />
                <use xlink:href="#dau-value" transform="translate(0 70)" />
                <use xlink:href="#dau-head" transform="translate(0 200)" />
                <use xlink:href="#dau-value" transform="translate(0 140)" />

                <line id="dau-line" x1="400" x2="400" y1="480" y2="580" class="line-black-2" />
                <use xlink:href="#dau-line" transform="translate(570 0)" />
                <use xlink:href="#dau-line" transform="scale(1 2) translate(570 -220)" />
                <line id="dau-subline" x1="105" x2="105" y1="510" y2="580" class="line-black-2" />
                <use xlink:href="#dau-subline" transform="translate(450 0)" />
                <use xlink:href="#dau-subline" transform="translate(1045 0)" />
                <use xlink:href="#dau-subline" transform="translate(1835 0)" />
                <line x1="700" x2="700" y1="540" y2="580" class="line-black-2" />
                <text>
                    <tspan x="800" y="470" font-size="20" class="text-bold">DEL ASEGURADO/USUARIO</tspan>
                    <tspan x="130" y="500" class="text-bold-15">IDENTIFICACIÓN</tspan>
                    <tspan x="600" y="500" class="text-bold-15">CODIGO DEL ASEGURADO SIS</tspan>
                    <tspan x="40" y="530" font-size="15">TDI</tspan>
                    <tspan x="120" y="530" font-size="15">N° DOCUMENTO DE IDENTIDAD</tspan>
                    <tspan x="420" y="530" font-size="15">DIRESA/OTROS</tspan>
                    <tspan x="730" y="530" font-size="15">NÚMERO</tspan>
                    <tspan x="1000" y="530" font-size="15">INSTITUCIÓN</tspan>
                    <tspan x="1000" y="565" font-size="15">COD.SEGURO</tspan>
                    <tspan x="350" y="605" font-size="20" class="text-bold">APELLIDO PATERNO</tspan>
                    <tspan x="1350" y="605" font-size="20" class="text-bold">APELLIDO MATERNO</tspan>
                    <tspan x="350" y="675" font-size="20" class="text-bold">PRIMER NOMBRE</tspan>
                    <tspan x="1350" y="675" font-size="20" class="text-bold">OTROS NOMBRES</tspan>
                </text>
                <!-- VALUES -->
                <text>
                    <tspan x="20" y="565" class="text-bold-15">D.N.I.</tspan>
                    <tspan x="200" y="565" class="text-bold-15">74436568</tspan>
                    <tspan x="460" y="565" class="text-bold-15">160</tspan>
                    <tspan x="620" y="565" class="text-bold-15">2</tspan>
                    <tspan x="800" y="565" class="text-bold-15">74436568</tspan>
                    <tspan x="1170" y="530" class="text-bold-15">HOSPITAL GENERAL JAEN</tspan>
                    <tspan x="1170" y="565" class="text-bold-15">0001</tspan>
                    <tspan x="400" y="640" class="text-bold-30">TORRES</tspan>
                    <tspan x="1400" y="640" class="text-bold-30">FARRO</tspan>
                    <tspan x="400" y="710" class="text-bold-30">DENIS</tspan>
                    <tspan x="1400" y="710" class="text-bold-30">JOEL</tspan>
                </text>

            </g>
            <g>
                <rect y="720" width="1940" height="180" class="box-white" />
                <rect y="720" width="1940" height="30" class="box-gris" />
                <line id="dau-line-2" x1="250" x2="250" y1="720" y2="900" class="line-black-2" />
                <use xlink:href="#dau-line-2" transform="translate(300 0)" />
                <use xlink:href="#dau-line-2" transform="translate(440 0)" />
                <use xlink:href="#dau-line-2" transform="translate(580 0)" />
                <use xlink:href="#dau-line-2" transform="translate(720 0)" />
                <use xlink:href="#dau-line-2" transform="translate(1205 0)" />
                <g>
                    <rect y="750" width="200" height="150" class="box-gris" />
                    <line x2="250" y1="780" y2="780" class="line-black-2" />
                    <line x2="250" y1="810" y2="810" class="line-black-2" />
                    <rect y="810" width="250" height="30" class="box-gris" />
                    <line x2="250" y1="870" y2="870" class="line-black-2" />
                </g>
                <g>
                    <rect x="250" y="750" width="300" height="150" class="box-gris" />
                    <line x1="250" x2="970" y1="810" y2="810" class="line-black-2" />
                    <line x1="250" x2="970" y1="855" y2="855" class="line-black-2" />
                </g>
                <g>
                    <rect x="970" y="750" width="485" height="150" class="box-gris" />
                    <line x1="970" x2="1940" y1="810" y2="810" class="line-black-2" />
                    <line x1="970" x2="1940" y1="840" y2="840" class="line-black-2" />
                    <line x1="970" x2="1940" y1="870" y2="870" class="line-black-2" />
                </g>
                <text>
                    <tspan x="100" y="740" class="text-bold-15">SEXO</tspan>
                    <tspan x="50" y="770" font-size="15">MASCULINO</tspan>
                    <tspan x="50" y="800" font-size="15">FEMENINO</tspan>
                    <tspan x="370" y="740" class="text-bold-15">FECHA</tspan>
                    <tspan x="600" y="740" class="text-bold-15">DIA</tspan>
                    <tspan x="750" y="740" class="text-bold-15">MES</tspan>
                    <tspan x="880" y="740" class="text-bold-15">AÑO</tspan>
                </text>
            </g>
            <!-- ACTIVIDADES PREVENTIVAS Y OTROS -->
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
                        <rect id="ges-head" y="1520" width="223" height="45" class="box-gris" />
                        <text x="10" y="1550" font-size="20" class="text-bold">DE LA GESTANTE</text>
                        <g>
                            <g id="apo-gest-lblval">
                                <rect y="1565" width="170" height="54" class="box-gris" />
                                <rect x="170" y="1565" width="53" height="54" class="box-white" />
                            </g>
                            <text x="10" y="1600" font-size="14" class="text-bold">CPN (N°)</text>
                        </g>
                        <g>
                            <use xlink:href="#apo-gest-lblval" transform="scale(1 1) translate(0 54)" />
                            <text x="10" y="1650" font-size="14" class="text-bold">EDAD GEST</text>
                        </g>
                        <g>
                            <use xlink:href="#apo-gest-lblval" transform="scale(1 1) translate(0 108)" />
                            <text x="10" y="1710" font-size="14" class="text-bold">ALTURA
                                UTERINA</text>
                        </g>
                        <g>
                            <use xlink:href="#apo-gest-lblval" transform="scale(1 1) translate(0 162)" />
                            <text x="10" y="1760" font-size="14" class="text-bold">PARTO
                                VERTICAL</text>
                        </g>
                        <g>
                            <use xlink:href="#apo-gest-lblval" transform="scale(1 1) translate(0 216)" />
                            <text x="10" y="1810" font-size="14" class="text-bold">CONTROL PUERP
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
                                <rect x="223" y="1565" width="170" height="54" class="box-gris" />
                                <rect x="393" y="1565" width="93" height="54" class="box-white" />
                            </g>
                            <text x="233" y="1600" font-size="14" class="text-bold">EDAD GEST RN
                                (SEM)</text>
                        </g>
                        <g>
                            <rect id="rn-apgar-lbl" x="223" y="1619" width="73" height="100" class="box-white" />
                            <text x="230" y="1670" font-size="14" class="text-bold">APGAR</text>
                            <rect id="rn-apgar" x="293" y="1619" width="40" height="100" class="box-gris" />
                            <text x="310" y="1670" font-size="14" class="text-bold">1°</text>
                            <use xlink:href="#rn-apgar" transform="translate(40 0)" class="box-white" />
                            <use xlink:href="#rn-apgar" transform="translate(80 0)" />
                            <text x="390" y="1670" font-size="14" class="text-bold">5°</text>
                            <use xlink:href="#rn-apgar-lbl" transform="translate(190 0)" />
                        </g>
                        <g>
                            <use xlink:href="#apo-rn-lblval" transform="translate(0 154)" />
                            <text x="245" y="1740" font-size="14" class="text-bold">CORTE TARDIO
                                DE</text>
                            <text x="240" y="1755" font-size="14" class="text-bold">CORDON (2 A 3
                                MIN)</text>
                        </g>
                    </g>
                    <!-- GEST/RN/NIÑO/ADOLESCENTE/JOVEN/ADULT -->
                    <g>
                        <g>
                            <rect x="486" y="1520" width="480" height="45" class="box-gris" />
                            <text x="490" y="1540" font-size="20" class="text-bold">GESTANTE/RN/NIÑO/ADOLESCENTE/JOVEN Y
                            </text>
                            <text x="650" y="1560" font-size="20" class="text-bold">ADULTO MAYOR</text>
                        </g>
                        <g>
                            <g id="apo-grna-row">
                                <g id="apo-grna-lblval">
                                    <rect x="486" y="1565" width="165" height="54" class="box-gris" />
                                    <rect x="651" y="1565" width="75" height="54" class="box-white" />
                                </g>
                                <use xlink:href="#apo-grna-lblval" transform="translate(240 0)" />
                            </g>
                            <g>
                                <text x="540" y="1600" font-size="14" class="text-bold">CRED N°</text>
                            </g>
                            <g>
                                <text x="780" y="1600" font-size="14" class="text-bold">PAB(cm)</text>
                            </g>
                        </g>
                        <g>
                            <use xlink:href="#apo-grna-row" transform="translate(0 54)" />
                            <g>
                                <text x="510" y="1654" font-size="14" class="text-bold">R.N.
                                    PREMATURO</text>
                            </g>
                            <g>
                                <text x="745" y="1654" font-size="14" class="text-bold">TAP/EEDO O
                                    TEPSI</text>
                            </g>
                        </g>
                        <g>
                            <use xlink:href="#apo-grna-row" transform="translate(0 108)" />
                            <g>
                                <text x="490" y="1708" font-size="14" class="text-bold">BAJO PESO AL
                                    NACER</text>
                            </g>
                            <g>
                                <text x="760" y="1700" font-size="14" class="text-bold">CONSEJERIA</text>
                                <text x="755" y="1720" font-size="14" class="text-bold">NUTRUCIONAL</text>
                            </g>
                        </g>
                        <g>
                            <use xlink:href="#apo-grna-row" transform="translate(0 162)" />
                            <g>
                                <text x="500" y="1750" font-size="14" class="text-bold">ENFER.
                                    CONGENITA/</text>
                                <text x="498" y="1770" font-size="14" class="text-bold">SECUELA AL
                                    NACER</text>
                            </g>
                            <g>
                                <text x="760" y="1754" font-size="14" class="text-bold">CONSEJERIA</text>
                                <text x="770" y="1776" font-size="14" class="text-bold">INTEGRAL</text>
                            </g>
                        </g>
                        <g>
                            <use xlink:href="#apo-grna-row" transform="translate(0 216)" />
                            <g>
                                <text x="500" y="1800" font-size="14" class="text-bold">N° FAMILIARES
                                    DE</text>
                                <text x="488" y="1820" font-size="14" class="text-bold">GEST/PERP. CASA
                                    MAT.</text>
                            </g>
                            <g>
                                <text x="760" y="1810" font-size="14" class="text-bold">IMC (Kg/M
                                    )</text>
                                <text x="832" y="1805" font-size="10" class="text-bold">2</text>
                            </g>
                        </g>
                    </g>
                    <!--JOVEN Y ADULTO-->
                    <g>
                        <rect x="966" y="1520" width="244" height="45" class="box-gris" />
                        <text x="1000" y="1550" font-size="20" class="text-bold">JOVEN Y ADULTO</text>
                    </g>
                    <g>
                        <g id="apo-ja-lbl-value">
                            <rect x="966" y="1565" width="164" height="54" class="box-gris" />
                            <rect x="1130" y="1565" width="80" height="54" class="box-white" />
                        </g>
                        <text x="970" y="1600" font-size="14" class="text-bold">EVALUCIÓN
                            INTEGRAL</text>
                    </g>
                    <g>
                        <rect x="966" y="1619" width="244" height="54" class="box-gris" />
                        <text x="1000" y="1650" font-size="20" class="text-bold">ADULTO MAYOR</text>
                    </g>
                    <g>
                        <use xlink:href="#apo-ja-lbl-value" transform="translate(0 108)" />
                        <text x="1025" y="1700" font-size="14" class="text-bold">VACAM</text>
                    </g>
                    <g>
                        <use xlink:href="#apo-ja-lbl-value" transform="translate(0 162)" />
                        <text x="1000" y="1750" font-size="14" class="text-bold">TAMIZAJE DE</text>
                        <text x="993" y="1770" font-size="14" class="text-bold">SALUD MENTAL</text>
                    </g>
                    <text x="1120" y="1795" font-size="14">PAT. O NOR.</text>
                </g>
                <!-- VACUNAS Y N° DE DOSIS -->
                <g>
                    <rect x="1220" y="1460" width="708" height="380" class="box-white" />
                    <rect x="1220" y="1460" width="708" height="30" class="box-gris" />
                    <text x="1450" y="1480" font-size="20" class="text-bold">VACUNAS N° DE DOSIS</text>
                    <!-- VACUNAS GRILLA -->
                    <g>
                        <g id="vd-row">
                            <g id="vd-lblval">
                                <rect x="1220" y="1490" width="140" height="38" class="box-gris" />
                                <rect x="1360" y="1490" width="96" height="38" class="box-white" />
                            </g>
                            <use xlink:href="#vd-lblval" transform="translate(236 0)" />
                            <use xlink:href="#vd-lblval" transform="translate(472 0)" />
                        </g>
                        <use xlink:href="#vd-row" transform="translate(0 38)" />
                        <use xlink:href="#vd-row" transform="translate(0 76)" />
                        <use xlink:href="#vd-row" transform="translate(0 114)" />
                        <use xlink:href="#vd-row" transform="translate(0 152)" />
                        <use xlink:href="#vd-row" transform="translate(0 190)" />
                        <use xlink:href="#vd-row" transform="translate(0 228)" />
                        <rect x="1220" y="1756" width="140" height="84" class="box-gris" />
                        <rect x="1360" y="1756" width="96" height="84" class="box-white" />
                    </g>
                    <!-- VACUNAS LABELS -->
                    <g>
                        <!-- 1° FILA -->
                        <text x="1270" y="1515" font-size="14" class="text-bold">BCG</text>
                        <text x="1490" y="1515" font-size="14" class="text-bold">INFLUENZA</text>
                        <text x="1710" y="1515" font-size="14" class="text-bold">ANTIAMARILICA</text>
                        <!-- 2° FILA -->
                        <text x="1270" y="1553" font-size="14" class="text-bold">DPT</text>
                        <text x="1490" y="1553" font-size="14" class="text-bold">PAROTID</text>
                        <text x="1710" y="1553" font-size="14" class="text-bold">ANTINEUMOC</text>
                        <!-- 3° FILA -->
                        <text x="1270" y="1591" font-size="14" class="text-bold">APO</text>
                        <text x="1490" y="1591" font-size="14" class="text-bold">RUBEOLA</text>
                        <text x="1710" y="1591" font-size="14" class="text-bold">ANTITETANICA</text>
                        <!-- 4° FILA -->
                        <text x="1270" y="1629" font-size="14" class="text-bold">ASA</text>
                        <text x="1490" y="1629" font-size="14" class="text-bold">ROTAVIRUS</text>
                        <text x="1710" y="1620" font-size="14" class="text-bold">COMPLETAS</text>
                        <text x="1710" y="1635" font-size="14" class="text-bold">PARA LA EDAD</text>
                        <!-- 5° FILA -->
                        <text x="1270" y="1667" font-size="14" class="text-bold">SPR</text>
                        <text x="1490" y="1660" font-size="14" class="text-bold">DT ADULTO</text>
                        <text x="1490" y="1675" font-size="14" class="text-bold">(N°DOSIS)</text>
                        <text x="1710" y="1667" font-size="14" class="text-bold">VPH</text>
                        <!-- 6° FILA -->
                        <text x="1270" y="1705" font-size="14" class="text-bold">SR</text>
                        <text x="1490" y="1705" font-size="14" class="text-bold">IPV</text>
                        <text x="1710" y="1705" font-size="14" class="text-bold">OTRA VACUNA</text>
                        <!-- 7° FILA -->
                        <text x="1270" y="1743" font-size="14" class="text-bold">HVB</text>
                        <text x="1490" y="1743" font-size="14" class="text-bold">PENTAVAL</text>
                        <!-- 8° FILA -->
                        <text x="1225" y="1791" font-size="14" class="text-bold">GRUPO DE RIESGO</text>
                        <text x="1270" y="1806" font-size="14" class="text-bold">HVB</text>
                        <text x="1470" y="1770" font-size="14">GRUPO DE RIESGO HVB: 1.TRABAJADOR DE
                            SALUD</text>
                        <text x="1470" y="1785" font-size="14">2.TRABAJADOR SEXUAL 3.HSH 4.PRIVADO
                            LIBERTAD 5.FF.AA.</text>
                        <text x="1470" y="1800" font-size="14">6.POLICIA NACIONAL 7.ESTUDIANTES DE
                            SALUD</text>
                        <text x="1470" y="1815" font-size="14">8.POLITRANFUNDIDOSL 9.DROGO
                            PRENDIENTES</text>
                    </g>
                </g>
            </g>
            <!-- ESCUDO DEL PERU -->
            <g>
                <def>
                </def>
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
