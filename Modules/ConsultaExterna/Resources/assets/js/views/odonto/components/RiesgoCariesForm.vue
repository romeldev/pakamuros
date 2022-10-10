<template>
    <table>
        <tr>
            <table>
                <tbody>
                    <tr>
                        <td rowspan="4">
                            <div class="svg-view">
                                <svg viewBox="0 0 200 160">
                                    <g id="svgdienteone">
                                        <path fill="none"
                                            d="M20,130 L65,130 Q70,130 70,125 C70,0 10,0 10,120 Q10,130 15,130 Z" />
                                    </g>
                                    <g id="svgdientetwo">
                                        <use xlink:href="#svgdienteone" transform="translate(63 0)" />
                                        <path fill="none" stroke-dasharray="2, 5" transform="translate(63 0)"
                                            d="M20,130 L65,130 Q70,130 70,125 C70,30 10,30 10,120 Q10,130 15,130 Z" />
                                    </g>
                                    <g id="svgdientethre">
                                        <use xlink:href="#svgdientetwo" transform="translate(63 0)" />
                                        <path fill="none" stroke-dasharray="2, 5" transform="translate(126 0)"
                                        d="M20,130 L65,130 Q70,130 70,125 C70,80 10,80 10,120 Q10,130 15,130 Z" />
                                    </g>
                                </svg>
                            </div>
                        </td>
                        <td rowspan="2" class="border-box text-center">PLACA BLANCA *</td>
                        <td colspan="2" class="border-box text-center">PIEZAS</td>
                        <td rowspan="2" class="border-box text-center">PLACA CALIFICADA</td>
                    </tr>
                    <tr>
                        <td>D</td>
                        <td>P</td>
                    </tr>
                    <tr>
                        <td>
                            <input type="text" class="form-control" min="0" max="3" />
                        </td>
                        <td class="no-index">5.5(V)</td>
                        <td class="no-index">1.6(V)</td>
                        <td>
                            <input type="text" class="form-control" pattern="[0-3]*" />
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <input type="text" class="form-control" pattern="[0-3]*" />
                        </td>
                        <td class="no-index">5.1(V)</td>
                        <td class="no-index">1.1(V)</td>
                        <td>
                            <input type="text" class="form-control" pattern="[0-3]*" />
                        </td>
                    </tr>
                </tbody>
            </table>
        </tr>
    </table>
</template>

<script>
export default {};
</script>
<style scoped>
.no-index {
    z-index: -1000;
}

input:invalid {
    --colorA: #f24983;
    border: 1px solid red;
    animation: 0.3s linear 0s normal none infinite running shake;
    filter:
        drop-shadow(0 0 2px var(--colorA)) drop-shadow(0 0 5px var(--colorA)) drop-shadow(0 0 10px var(--colorA));
}

@keyframes shake {
    25% {
        transform: translateX(4px);
    }

    50% {
        transform: translateX(-4px);
    }

    75% {
        transform: translateX(4px);
    }
}

.svg-view {
    width: 8rem !important;
    height: 4rem !important;
}

svg * {
    stroke: blue;
}
</style>
