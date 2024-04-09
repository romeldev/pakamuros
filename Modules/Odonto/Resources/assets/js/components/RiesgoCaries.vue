<template>
    <svg viewBox="0 0 260 160">
        <g id="svgdienteone">
            <path d="M20,130 L65,130 Q70,130 70,125 C70,0 10,0 10,120 Q10,130 15,130 Z" class="svg-fill-white" />
        </g>
        <text x="35" y="155" class="svg-text-heavy">0</text>
        <g id="svgdientetwo">
            <path transform="translate(63 0)" class="svg-fill-gray"
                d="M20,130 L65,130 Q70,130 70,125 C70,0 10,0 10,120 Q10,130 15,130 Z" />
            <path class="svg-fill-white" stroke-dasharray="2, 5" transform="translate(63 0)"
                d="M20,130 L65,130 Q70,130 70,125 C70,30 10,30 10,120 Q10,130 15,130 Z" />
        </g>
        <text x="35" y="155" class="svg-text-heavy" transform="translate(63 0)">
            1
        </text>
        <g id="svgdientethre">
            <path transform="translate(126 0)" class="svg-diastema" style="stroke-width: 2px; stroke-dasharray: 5, 5"
                d="M60,40 C60,20 20,20 20,40"></path>
            <path transform="translate(126 0)" class="svg-fill-gray"
                d="M20,130 L65,130 Q70,130 70,125 C70,0 10,0 10,120 Q10,130 15,130 Z" />
            <path stroke-dasharray="2, 5" transform="translate(126 0)"
                d="M20,130 L65,130 Q70,130 70,125 C70,30 10,30 10,120 Q10,130 15,130 Z" class="svg-fill-gray" />
            <path stroke-dasharray="2, 5" transform="translate(126 0)"
                d="M20,130 L65,130 Q70,130 70,125 C70,80 10,80 10,120 Q10,130 15,130 Z" class="svg-fill-white" />
        </g>
        <text x="35" y="155" class="svg-text-heavy" transform="translate(126 0)">
            2
        </text>
        <g>
            <use xlink:href="#svgdientethre" transform="translate(63 0)" />
            <path transform="translate(189 0)" class="svg-diastema" d="M60,40 C60,20 20,20 20,40"></path>
            <path class="svg-fill-gray" stroke-dasharray="2, 5" transform="translate(189 0)"
                d="M20,130 L65,130 Q70,130 70,125 C70,80 10,80 10,120 Q10,130 15,130 Z" />
        </g>
        <text x="35" y="155" class="svg-text-heavy" transform="translate(189 0)">
            3
        </text>
    </svg>
</template>
<style scoped>
svg * {
  stroke: black;
}
</style>
