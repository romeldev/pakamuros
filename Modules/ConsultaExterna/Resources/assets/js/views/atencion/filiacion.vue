<template>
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

            <v-col cols="12">
                <v-btn color="externa" @click="generateHojaAtencion()">
                    <v-icon left>mdi-printer</v-icon>
                    ATENCION
                </v-btn>
                <!-- <v-btn color="info" @click="openFua()">
                    <v-icon left>mdi-format-line-style</v-icon>
                    FUA
                </v-btn> -->
            </v-col>
        </v-row>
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

    methods: {
        generateHojaAtencion() {
            window.open(`/externa/atenciones/${this.atencion.IdAtencion}/hoja-atencion`, '_blank')
        },

        openFua() {
            console.log('open fua');
        }
    },
}
</script>

<style>

</style>
