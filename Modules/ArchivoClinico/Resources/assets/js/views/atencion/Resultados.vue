<template>
    <v-row dense>
        <template v-for="(row, index) in puntosCarga">
            <v-col cols="12" sm="6" :key="index">
                <ResultadosList :atencion="atencion" :items="atencion.Files" :idPuntoCarga="row.id" :title="row.title"
                    :icon="row.icon" />
            </v-col>
        </template>
    </v-row>
</template>

<script>
import { mapState } from 'vuex'
import AnatomiaPatologica from '@moduleCommon/components/Resultados/AnatomiaPatologica/Index.vue'
import Ecografia from '@moduleCommon/components/Resultados/Ecografia/Index.vue'
import ResultadosList from '@moduleCommon/components/Resultados/Index.vue'
export default {
    components: {
        ResultadosList
    },
    data: () => ({
        puntosCarga: [
            { id: 3, title: 'ANATOMIA PATOLOGICA', icon: "mdi-biohazard" },
            { id: 20, title: 'ECOGRAFÍA GENERAL', icon: "mdi-human-male-height" },
            { id: 21, title: 'RAYOS X', icon: "mdi-radiology-box-outline" },
            { id: 22, title: 'TOMOGRAFÍA', icon: "mdi-brain" },
            { id: 23, title: 'ECOGRAFÍA OBSTETRICA', icon: "mdi-mother-nurse" },
        ]
    }),
    computed: {
        ...mapState({
            atencion: (state) => state.archivo.atencion.atencion,
        }),
    },
}
</script>

<style></style>
