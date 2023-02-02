<template>
    <v-card width="1200" class="mx-auto" flat>
        <v-row>
            <v-col cols="12" sm="6">
                <AdmisionInfo :atencion="atencion" />
            </v-col>
            <v-col cols="12" sm="6">
                <PacienteInfo :paciente="paciente" />
            </v-col>
        </v-row>
    </v-card>
</template>

<script>

import AdmisionInfo from './components/AdmsionInfo.vue'
import PacienteInfo from './components/PacienteInfo.vue'
import {mapState} from 'vuex'

export default {
    components: {
        AdmisionInfo,
        PacienteInfo,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,
            paciente: (state) => state.emergencia.atencion.atencion.paciente,
        }),
    },
}
</script>

<style>

</style>
