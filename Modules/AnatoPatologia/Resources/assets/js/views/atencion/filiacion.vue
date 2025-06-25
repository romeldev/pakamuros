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

            <!-- <v-col cols="12" sm="12" md="10">

                <BtnFormatoCe />


                <v-btn color="externa" @click="generateHojaAtencion()">
                    <v-icon left>mdi-printer</v-icon>
                    ATENCION
                </v-btn>

                <v-btn color="info" @click="openFua()" v-if="atencion.IdFua">
                    <v-icon left>mdi-format-line-style</v-icon>
                    FUA
                </v-btn>
            </v-col> -->
        </v-row>
</template>

<script>
import { mapState } from 'vuex'

import FiliacionIngreso from '../../components/Filiacion/FiliacionIngreso.vue'
import FiliacionPaciente from '../../components/Filiacion/FiliacionPaciente.vue'
// import BtnFormatoCe from '../../components/Egreso/BtnFormatoCe.vue'

export default {
    components: {
        FiliacionIngreso,
        FiliacionPaciente,
        // BtnFormatoCe,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.anatopatologia.atencion.atencion,
            paciente: (state) => state.anatopatologia.atencion.atencion.Paciente,
            diagnosticos: (state) => state.anatopatologia.atencion.diagnosticos,
        }),
    },

    methods: {
    },
}
</script>

<style>

</style>
