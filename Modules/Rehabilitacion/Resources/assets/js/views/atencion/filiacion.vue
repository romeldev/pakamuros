<template>
        <v-row class="d-flex justify-center">
            <v-col cols="12" sm="6" md="5">
                <FiliacionIngreso
                    :atencion="atencion"
                    :diagnosticos="diagnosticos"
                />
            </v-col>
            <v-col cols="12" sm="6" md="5">
                <FiliacionPaciente :paciente="paciente || {}" />
            </v-col>

            <v-col cols="12" sm="12" md="10">

                <!-- <BtnFormatoCe /> -->


                <!-- <v-btn color="rehabilitacion" v-if="atencion.Egreso.TieneEgreso == true" @click="generateHojaAtencion()">
                    <v-icon left>mdi-printer</v-icon>
                    REPORTE
                </v-btn> -->

                <v-btn color="info" class="ml-2" @click="openFua()" v-if="atencion.IdFua">
                    <v-icon left>mdi-format-line-style</v-icon>
                    FUA
                </v-btn>
            </v-col>
        </v-row>
</template>

<script>
import { mapState } from 'vuex'

import FiliacionIngreso from './../../components/Filiacion/FiliacionIngreso.vue'
import FiliacionPaciente from './../../components/Filiacion/FiliacionPaciente.vue'
import BtnFormatoCe from '../../components/Egreso/BtnFormatoCe.vue'

export default {
    components: {
        FiliacionIngreso,
        FiliacionPaciente,
        BtnFormatoCe,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.rehabilitacion.atencion.atencion,
            paciente: (state) => state.rehabilitacion.atencion.atencion.Paciente,
            diagnosticos: (state) => state.rehabilitacion.atencion.diagnosticos,
        }),
    },

    methods: {
        generateHojaAtencion() {
            // window.open(`/rehabilitacion/atenciones/${this.atencion.IdAtencion}/hoja-atencion`, '_blank')
            window.open(`/rehabilitacion/reportes/${this.atencion.IdAtencion}/formato`, '_blank')
        },

        openFua() {
            window.open(`/sis/fuas/${this.atencion.IdFua}/pdf`, '_blank')
        }
    },
}
</script>

<style>

</style>
