<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="px-0 py-0">
            <slot name="form"></slot>
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
            >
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

            headers: [
                { text: 'Cuenta', value: 'IdCuenta' },
                { text: 'Fecha', value: 'FechaHoraIngreso' },
                { text: 'Medico', value: 'MedicoIngreso' },
                { text: 'Servicio', value: 'ServicioIngreso' },
                { text: 'Edad', value: 'Edad' },
                { text: 'Presion', value: 'Triaje.Presion' },
                { text: 'Talla', value: 'Triaje.Talla' },
                { text: 'Temp', value: 'Triaje.Temp' },
                { text: 'Peso', value: 'Triaje.Peso' },
                { text: 'Pulso', value: 'Triaje.Pulso' },
                { text: 'FR', value: 'Triaje.Fr' },
                { text: 'FC', value: 'Triaje.Fc' },
                { text: 'Observacion', value: 'Observacion' },
                { text: '', value: 'actions', width: 80, align: 'center' },
            ],

            // items: [],
        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            items: (state) => state.externa.atencion.historial,
        }),
    },

    mounted() {
        this.getData()
    },

    methods: {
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
            window.open(`/externa/atenciones/${IdAtencion}/hoja-atencion`, '_blank')
        },
    }
}
</script>

<style>

</style>
