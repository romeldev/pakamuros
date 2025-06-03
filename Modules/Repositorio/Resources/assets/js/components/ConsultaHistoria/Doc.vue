<template>
    <div :style="`overflow-x: auto; white-space: nowrap; height: ${height}px;`" class="border-left">
        <div style="height: 4px;">
            <v-progress-linear
                indeterminate
                color="repositorio"
                v-if="loading"
            ></v-progress-linear>
        </div>

        <div v-if="!!doc.bundle">
            <v-card flat tile class="pa-3">
                <DocAlergias :items="doc.bundle.allergies || []" />
                <DocCondiciones :items="doc.bundle.conditions || []" />
                <DocMedicamentos :items="doc.bundle.medications || []" />
            </v-card>
        </div>

        <div class="div-ips" :style="`height: ${height-4}px;`" v-else>
            <p>IPS</p>
        </div>
    </div>
</template>

<script>
import DocAlergias from "./DocAlergias.vue";
import DocCondiciones from "./DocCondiciones.vue";
import DocMedicamentos from "./DocMedicamentos.vue";
export default {
    components: {
        DocAlergias,
        DocCondiciones,
        DocMedicamentos,
    },

    props: {
        doc: {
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
