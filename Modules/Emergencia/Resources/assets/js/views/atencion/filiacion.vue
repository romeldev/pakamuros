<template>
    <!-- <v-card width="1200" class="mx-auto" flat> -->
        <v-row class="d-flex justify-center">
            <v-col cols="12" sm="6" md="5">
                <FiliacionIngreso :atencion="atencion"
                    :estanciaIngreso="estanciaIngreso"
                    :diagnosticos="diagnosticosIngreso"
                />
            </v-col>
            <v-col cols="12" sm="6" md="5">
                <FiliacionPaciente :paciente="paciente || {}" />
            </v-col>
            <v-col cols="12" sm="6" md="5">
                <FiliacionCama :atencion="atencion" :estanciaActual="estanciaActual" />
            </v-col>
            <v-col cols="12" sm="6" md="5" >
                <FiliacionEgreso :alta="alta" v-if="alta" />
            </v-col>
            <v-col cols="12" sm="6" md="5">
                <FiliacionConsentimiento :alta="alta" :atencion="atencion"/>
            </v-col>
        </v-row>
    <!-- </v-card> -->
</template>

<script>
import { mapState, mapGetters } from 'vuex'

import FiliacionCama from './../../components/Filiacion/FiliacionCama.vue'
import FiliacionPaciente from './../../components/Filiacion/FiliacionPaciente.vue'
import FiliacionIngreso from './../../components/Filiacion/FiliacionIngreso.vue'
import FiliacionEgreso from '../../components/Filiacion/FiliacionEgreso.vue';
import FiliacionConsentimiento from '../../components/Filiacion/FiliacionConsentimiento.vue';


export default {
    components: {
        FiliacionCama,
        FiliacionPaciente,
        FiliacionIngreso,
        FiliacionEgreso,
        FiliacionConsentimiento,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,
            paciente: (state) => state.emergencia.atencion.paciente,
            estancias: (state) => state.emergencia.atencion.estancias,
            diagnosticos: (state) => state.emergencia.atencion.diagnosticos,
            estanciaActual: (state) => state.emergencia.atencion.estanciaActual,
            alta: (state) => state.emergencia.atencion.alta,
        }),

        ...mapGetters({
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
