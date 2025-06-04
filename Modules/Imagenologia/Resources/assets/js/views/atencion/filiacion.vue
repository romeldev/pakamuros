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
                <FiliacionSolicitante :atencion="atencion.AtencionSolicitud || {}" />
            </v-col>
             <v-col cols="12" sm="6" md="5">

             </v-col>

            <v-col cols="12" sm="12" md="10">

                <!--BtnFormatoCe /-->
                <BtnFormatoFirmar title="Informe"
                    :item="atencion"
                    url="informe-procedimiento"
                    :disabled="false"
                    @submited="submited"/>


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
import FiliacionSolicitante from '../../components/Filiacion/FiliacionSolicitante.vue'
import BtnFormatoFirmar from '@moduleHis/components/Common/BtnFormatoFirmar'

export default {
    components: {
        FiliacionIngreso,
        FiliacionPaciente,
        BtnFormatoCe,
        FiliacionSolicitante,
        BtnFormatoFirmar
    },
 
    computed: {
        ...mapState({
            atencion: (state) => state.imagenologia.atencion.atencion,
            paciente: (state) => state.imagenologia.atencion.atencion.Paciente,
            diagnosticos: (state) => state.imagenologia.atencion.diagnosticos,
        }),
    },

    methods: {
        generateHojaAtencion() {
            // window.open(`/externa/atenciones/${this.atencion.IdAtencion}/hoja-atencion`, '_blank')
            window.open(`/externa/reportes/${this.atencion.IdAtencion}/formato`, '_blank')
        },

        openFua() {
            window.open(`/sis/fuas/${this.atencion.IdFua}/pdf`, '_blank')
        },

        submited(){

        }
    },
}
</script>

<style>

</style>
