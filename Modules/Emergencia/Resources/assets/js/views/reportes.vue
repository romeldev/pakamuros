<template>
    <div>
        <ReporteOcupacionCamas />
        <ReporteIngresosEM />
        <ReporteAltasEM />
    </div>
</template>

<script>

import ReporteOcupacionCamas from './../components/Reporte/ReporteOcupacionCamas.vue'
import ReporteIngresosEM from '../components/Reporte/ReporteIngresosEM.vue'
import ReporteAltasEM from '../components/Reporte/ReporteAltasEM.vue'

export default {
    components: {
        ReporteOcupacionCamas,
        ReporteIngresosEM,
        ReporteAltasEM,
    },
}
</script>