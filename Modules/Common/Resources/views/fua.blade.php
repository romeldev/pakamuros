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
                            <text x="510" y="1654" font-size="14" class="text-bold">R.N. PREMATURO</text>
                        </g>
                        <g>
                            <text x="745" y="1654" font-size="14" class="text-bold">TAP/EEDO O TEPSI</text>
                        </g>
                    </g>
                    <g>
                        <use xlink:href="#apo-grna-row" transform="translate(0 108)" />
                        <g>
                            <text x="490" y="1708" font-size="14" class="text-bold">BAJO PESO AL NACER</text>
                        </g>
                        <g>
                            <text x="760" y="1700" font-size="14" class="text-bold">CONSEJERIA</text>
                            <text x="755" y="1720" font-size="14" class="text-bold">NUTRUCIONAL</text>
                        </g>
                    </g>
                    <g>
                        <use xlink:href="#apo-grna-row" transform="translate(0 162)" />
                        <g>
                            <text x="500" y="1750" font-size="14" class="text-bold">ENFER. CONGENITA/</text>
                            <text x="498" y="1770" font-size="14" class="text-bold">SECUELA AL NACER</text>
                        </g>
                        <g>
                            <text x="760" y="1754" font-size="14" class="text-bold">CONSEJERIA</text>
                            <text x="770" y="1776" font-size="14" class="text-bold">INTEGRAL</text>
                        </g>
                    </g>
                    <g>
                        <use xlink:href="#apo-grna-row" transform="translate(0 216)" />
                        <g>
                            <text x="500" y="1800" font-size="14" class="text-bold">N° FAMILIARES DE</text>
                            <text x="488" y="1820" font-size="14" class="text-bold">GEST/PERP. CASA MAT.</text>
                        </g>
                        <g>
                            <text x="760" y="1810" font-size="14" class="text-bold">IMC (Kg/M )</text>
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
                    <text x="970" y="1600" font-size="14" class="text-bold">EVALUCIÓN INTEGRAL</text>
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
                    <text x="1470" y="1770" font-size="14">GRUPO DE RIESGO HVB: 1.TRABAJADOR DE SALUD</text>
                    <text x="1470" y="1785" font-size="14">2.TRABAJADOR SEXUAL 3.HSH 4.PRIVADO LIBERTAD 5.FF.AA.</text>
                    <text x="1470" y="1800" font-size="14">6.POLICIA NACIONAL 7.ESTUDIANTES DE SALUD</text>
                    <text x="1470" y="1815" font-size="14">8.POLITRANFUNDIDOSL 9.DROGO PRENDIENTES</text>
                </g>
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
