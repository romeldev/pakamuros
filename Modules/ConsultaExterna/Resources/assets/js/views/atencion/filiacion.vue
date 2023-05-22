<template>
    <v-card width="1200" class="mx-auto" flat>
        <v-row>
            <v-col cols="12" sm="6">
                <FiliacionIngreso
                    :atencion="atencion"
                    :diagnosticos="diagnosticos"
                />
            </v-col>
            <v-col cols="12" sm="6">
                <FiliacionPaciente :paciente="paciente || {}" />
            </v-col>
        </v-row>
    </v-card>
</template>

<script>
import { mapState, mapGetters } from 'vuex'

import FiliacionIngreso from './../../components/Filiacion/FiliacionIngreso.vue'
import FiliacionPaciente from './../../components/Filiacion/FiliacionPaciente.vue'

export default {
    components: {
        FiliacionIngreso,
        FiliacionPaciente,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            paciente: (state) => state.externa.atencion.atencion.Paciente,
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
        }),
    },
}
</script>

<style>

</style>
