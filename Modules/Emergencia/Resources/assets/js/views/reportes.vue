<template>
    <v-row>
        <v-col cols="12">
            <ReporteIngresosEM />
        </v-col>
        <!-- <v-col cols="12">
            <ReporteAltasEM />
        </v-col> -->
    </v-row>
</template>

<script>

import ReporteIngresosEM from '../components/Reporte/ReporteIngresosEM.vue'
import ReporteAltasEM from '../components/Reporte/ReporteAltasEM.vue'

export default {
    components: {
        ReporteIngresosEM,
        ReporteAltasEM,
    },
}
</script>
