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
            <v-col cols="12" sm="6" md="5">
                <Interconsultas ref="Interconsultas"
                    :IdAtencion="atencion.IdAtencion"
                    :IdPaciente="atencion.IdPaciente"
                    :IdServicio="atencion.IdServicioIngreso"
                    :IdMedicoSolicitante="atencion.IdMedicoIngreso"
                    :IdEspecialidadSolicitante="atencion.IdEspecialidadIngreso"
                    :Diagnosticos="diagnosticos"

                    :items="interconsultas"

                    readMode
                />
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

import FiliacionIngreso from '@moduleCE/components/Filiacion/FiliacionIngreso.vue'
import FiliacionPaciente from '@moduleCE/components/Filiacion/FiliacionPaciente.vue'
import Interconsultas from '@moduleCommon/components/InterconsultaOld/Index.vue'


export default {
    components: {
        FiliacionIngreso,
        FiliacionPaciente,
        Interconsultas
    },

    computed: {
        ...mapState({
            atencion: (state) => state.archivo.atencion.atencion,
            paciente: (state) => state.archivo.atencion.atencion.Paciente,
            diagnosticos: (state) => state.archivo.atencion.diagnosticos,
            interconsultas: (state) => state.archivo.atencion.interconsultasOld,
        }),
    },

    methods: {
        generateHojaAtencion() {
            // window.open(`/externa/reportes/${this.atencion.IdAtencion}/formato`, '_blank')
            window.open(`/reporte/formato-ce/${this.atencion.IdAtencion}`, '_blank')
        },

        openFua() {
            console.log('open fua');
        }
    },
}
</script>

<style>

</style>
