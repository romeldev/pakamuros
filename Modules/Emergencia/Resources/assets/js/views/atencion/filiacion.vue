<template>
    <v-card width="1200" class="mx-auto" flat>
        <v-row>
            <v-col cols="12" sm="6">
                <FiliacionCama :atencion="atencion" />
            </v-col>
        </v-row>
    </v-card>
</template>

<script>
import {mapState} from 'vuex'

import FiliacionCama from './../../components/Filiacion/FiliacionCama.vue'

export default {
    components: {
        FiliacionCama,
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
