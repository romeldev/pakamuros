<template>
    <v-dialog
        v-model="dialog"
        scrollable width="1200"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                <b class="mt-1">{{ title }}</b>
                <v-spacer></v-spacer>
                <!-- <v-btn icon @click="close()">
                    <v-icon color="red">mdi-close</v-icon>
                </v-btn> -->
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pa-0">
                <v-data-table dense
                    :headers="headers"
                    :items="items"
                    disable-sort
                    disable-filtering
                    :loading="loading"
                    :height="$vuetify.breakpoint.smAndDown? null: '500px'"

                >
                <!-- :fixed-header="!$vuetify.breakpoint.smAndDown"
                mobile-breakpoint="0" -->
                    <template v-slot:[`item.FechaHoraIngreso`]="{ item }" >
                        {{ item.FechaHoraIngreso | moment("DD/MM/YYYY HH:mm") }}
                    </template>
                    <template v-slot:[`item.actions`]="{ item }" >
                        <v-btn icon small @click="printHistoria(item.IdAtencion)" color="red lighten-1">
                            <v-icon>mdi-file-pdf-box</v-icon>
                        </v-btn>
                    </template>
                </v-data-table>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'

export default {
    data() {
        return {
            icon: 'mdi-history',
            title: 'HISTORIAL DE ATENCIONES',
            apiResource: '/externa/atenciones',
            loading: false,
            dialog: false,

            headers: [
                { text: '', value: 'actions', width: 40, align: 'center' },
                { text: 'CUENTA', value: 'IdCuenta' },
                { text: 'FECHA', value: 'FechaHoraIngreso' },
                { text: 'MÉDICO', value: 'MedicoIngreso' },
                { text: 'CONSULTORIO', value: 'ServicioIngreso', width: 100,},
                { text: 'EDAD', value: 'Edad' },
                { text: 'PRESIÓN', value: 'Triaje.Presion' },
                { text: 'TALLA', value: 'Triaje.Talla', width: 40, },
                { text: 'TEMP', value: 'Triaje.Temp', width: 40, },
                { text: 'PESO', value: 'Triaje.Peso', width: 40, },
                { text: 'PULSO', value: 'Triaje.Pulso', width: 40, },
                { text: 'FR', value: 'Triaje.Fr', width: 40, },
                { text: 'FC', value: 'Triaje.Fc', width: 40, },
                { text: 'OBS', value: 'Observacion' },
            ],
        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            items: (state) => state.externa.atencion.historial,
        }),
    },

    methods: {

        open() {
            this.dialog = true
            this.getData()
        },

        close() {
            this.dialog = false
        },

        async getData() {
            try {
                this.loading = true
                await this.$store.dispatch('externa/atencion/getHistorial')
            } catch (error) {
                this.$toast('error', 'Ocurrio un error al consultar el historial de atenciones')
            } finally {
                this.loading = false
            }
        },

        printHistoria(IdAtencion) {
            // window.open(`/externa/atenciones/${IdAtencion}/hoja-atencion`, '_blank')
            window.open(`/externa/reportes/${IdAtencion}/formato`, '_blank')
        },
    }
}
</script>

<style>

</style>
