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

                <BtnFormatoCe
                    :IdAtencion="atencion.IdAtencion"
                    :IdFormatoCe="atencion.IdFormatoCe"
                />

                

                <v-btn color="externa" @click="generateHojaAtencion()">
                    <v-icon left>mdi-printer</v-icon>
                    ATENCION
                </v-btn>
                <v-btn color="info" @click="openFua()" v-if="atencion.IdFua">
                    <v-icon left>mdi-format-line-style</v-icon>
                    FUA
                </v-btn>
            </v-col>
        </v-row>
</template>

<script>
import { mapState, mapGetters } from 'vuex'

import FiliacionIngreso from './../../components/Filiacion/FiliacionIngreso.vue'
import FiliacionPaciente from './../../components/Filiacion/FiliacionPaciente.vue'
import BtnFormatoCe from './../../components/Atencion/BtnFormatoCe.vue'

export default {
    components: {
        FiliacionIngreso,
        FiliacionPaciente,
        BtnFormatoCe,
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
            // window.open(`/externa/atenciones/${this.atencion.IdAtencion}/hoja-atencion`, '_blank')
            window.open(`/externa/reportes/${this.atencion.IdAtencion}/formato`, '_blank')
        },

        openFua() {
            window.open(`/sis/fuas/${this.atencion.IdFua}/pdf`, '_blank')
        }
    },
}
</script>

<style>

</style>
