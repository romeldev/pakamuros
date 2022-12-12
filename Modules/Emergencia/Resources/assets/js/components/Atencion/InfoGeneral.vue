<template>
    <v-alert
        icon="mdi-file"
        prominent
        text
        type="info"
    >
        <v-row>
            <v-col cols="12" sm="6">
                <v-chip
                    class="ma-2"
                    color="green"
                    text-color="white"
                >
                    Cuenta: #{{atencion.IdCuenta}}
                </v-chip>
            </v-col>
            <v-col cols="12" sm="6">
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
        </v-row>
    </v-alert>
</template>

<script>
import { mapState } from 'vuex'

export default {

    computed: {
        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion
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

    mounted() {
        console.log(this.$store.state.emergencia.atencion)
    }

}
</script>

<style>

</style>
