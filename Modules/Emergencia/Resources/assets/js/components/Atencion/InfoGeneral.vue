<template>
    <v-alert
        icon="mdi-hospital-building"
        prominent
        text
        type="info"
    >
        <v-row no-gutters>
            <v-col cols="12" sm="6">
                <v-chip small
                    color="green"
                    text-color="white"
                >
                    Cuenta: #{{atencion.IdCuenta}}
                </v-chip>
            </v-col>
            <v-col cols="12" sm="6" class="d-flex">
                <v-icon
                    v-if="atencion.paciente.IdTipoSexo"
                    :color="paciente.IdTipoSexo==1? 'blue': 'pink'"
                    v-html="paciente.IdTipoSexo==1? 'mdi-human-male': 'mdi-human-female'"
                    left
                ></v-icon>
                <span v-if="atencion.paciente.IdTipoSexo">
                    {{pacienteText}}
                </span>
            </v-col>

            <v-col cols="12" sm="6" >
                Servicio: {{ estanciaActual.Servicio }}
            </v-col>
            <v-col cols="12" sm="6" class="d-flex">
                <v-icon left color="info">mdi-doctor</v-icon>
                {{ estanciaActual.MedicoRecibe }} ({{estanciaActual.IdMedicoRecibe}})
            </v-col>
            <!-- <pre>{{estanciaActual}}</pre> -->
        </v-row>
    </v-alert>
</template>

<script>
import { mapState, mapGetters } from 'vuex'

export default {

    computed: {
        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,
            estancias: (state) => state.emergencia.atencion.estancias,
        }),

        ...mapGetters({
            estanciaActual: 'emergencia/atencion/GET_ESTANCIA_ACTUAL'
        }),

        paciente() {
            return this.atencion.paciente?? {}
        },

        pacienteText() {
            const parts = [
                this.paciente.ApellidosNombres,
                this.paciente.Sexo,
                this.paciente.EdadText,
            ]

            return parts.join(" | ")
        },

        sexoIcon() {
            return this.paciente.IdTipoSexo==1? 'mdi-human-male': 'mdi-human-female'
        },
        sexoColor() {
            return this.paciente.IdTipoSexo==1? 'blue': 'pink'
        }
    },
}
</script>

<style>

</style>
