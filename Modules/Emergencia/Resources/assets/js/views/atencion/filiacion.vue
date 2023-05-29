<template>
    <v-card width="1200" class="mx-auto" flat>
        <v-row>
            <v-col cols="12" sm="6">
                <FiliacionIngreso :atencion="atencion"
                    :estanciaIngreso="estanciaIngreso"
                    :diagnosticos="diagnosticosIngreso"
                />
            </v-col>
            <v-col cols="12" sm="6">
                <FiliacionPaciente :paciente="paciente || {}" />
            </v-col>
            <v-col cols="12" sm="6">
                <FiliacionCama :cama="estanciaActual.Cama || {}" />
            </v-col>
        </v-row>

        <v-row>
            <v-col cols="12">
                romel...
            </v-col>
        </v-row>
    </v-card>
</template>

<script>
import { mapState, mapGetters } from 'vuex'

import FiliacionCama from './../../components/Filiacion/FiliacionCama.vue'
import FiliacionPaciente from './../../components/Filiacion/FiliacionPaciente.vue'
import FiliacionIngreso from './../../components/Filiacion/FiliacionIngreso.vue'

export default {
    components: {
        FiliacionCama,
        FiliacionPaciente,
        FiliacionIngreso,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,
            paciente: (state) => state.emergencia.atencion.atencion.Paciente,
            estancias: (state) => state.emergencia.atencion.estancias,
            diagnosticos: (state) => state.emergencia.atencion.diagnosticos,
        }),

        ...mapGetters({
            estanciaActual: 'emergencia/atencion/GET_ESTANCIA_ACTUAL',
            estanciaIngreso: 'emergencia/atencion/GET_ESTANCIA_INGRESO',
        }),

        diagnosticosIngreso() {
            return this.diagnosticos.filter(diagnostico =>  diagnostico.IdClasificacionDx == 2)
        }
    },
}
</script>

<style>

</style>
