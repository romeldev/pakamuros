<template>
    <div :style="`overflow-x: auto; white-space: nowrap; height: ${height}px;`" class="border-left">
        <div style="height: 4px;">
            <v-progress-linear
                indeterminate
                color="renhice"
                v-if="loading"
            ></v-progress-linear>
        </div>
        <div v-if="!!idBundle">
            <v-card flat tile class="pa-3">
                <ReporteAlergias :items="ips.alergias || []" />
                <ReporteCondiciones :items="ips.condiciones || []" />
                <ReporteMedicamentos :items="ips.medicamentos || []" />
            </v-card>
        </div>

        <div class="div-ips" :style="`height: ${height-4}px;`" v-else>
            <p>IPS</p>
        </div>
    </div>
</template>

<script>
import ReporteAlergias from "./ReporteAlergias.vue";
import ReporteCondiciones from "./ReporteCondiciones.vue";
import ReporteMedicamentos from "./ReporteMedicamentos.vue";
export default {
    components: {
        ReporteAlergias,
        ReporteCondiciones,
        ReporteMedicamentos,
    },

    props: {
        ips: {
            type: Object,
            required: true,
        },
        loading: {
            type: Boolean,
            default: false,
        },
        height: {
            type: Number,
        },
        idBundle: {
            type: String,
        },
    },
};
</script>

<style scoped>
.border-left {
    border-left: 1px solid #e0e0e0;
}

.div-ips {
    /* central verticalmente */

    display: flex;
    justify-content: center;
    align-items: center;
    height: 50px;
    font-size: 64px;
    font-weight: bold;
    color: #afafaf;
}
</style>
