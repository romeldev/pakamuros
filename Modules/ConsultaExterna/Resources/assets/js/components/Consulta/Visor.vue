<template>
    <v-dialog v-model="dialog" scrollable width="900" persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                <b class="mt-1">{{ title }}</b>
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>

            <!-- Tabs Section -->
            <v-tabs v-model="tab" background-color="primary" dark>
                <v-tab v-for="(tabItem, index) in tabs" :key="index">
                    {{ tabItem }}
                </v-tab>
            </v-tabs>

            <!-- Tabs Content -->
            <v-tabs-items v-model="tab">
                <v-tab-item>
                    <v-card-text v-if="tab === 0">
                   
                        <v-btn rounded class="ml-3 info" x-small @click="$refs.visorHistory.open()"
                            >
                            <!--v-if="existeHistorial"-->
                            <v-icon small left>mdi-timeline</v-icon> Historial
                        </v-btn>

                    </v-card-text>
                    <v-card-text v-else-if="tab === 1">
                        Contenido de Pestaña 2
                    </v-card-text>
                    <v-card-text v-else>
                        Contenido de Pestaña 3
                    </v-card-text>
                </v-tab-item>
            </v-tabs-items>
            <VisorHistory :IdEvolucion="IdEvolucion" :evoluciones="evoluciones" ref="visorHistory" />

        </v-card>
    </v-dialog>
</template>


<script>
import { mapState } from 'vuex'
import VisorHistory from './VisorHistory.vue'

export default {
    data() {
        return {
            icon: 'mdi-history',
            title: 'VISOR DE HISTORIAS CLÍNICAS ',
            apiResource: '/externa/atenciones',
            loading: false,
            dialog: false,
            tab: 0, // Inicia en la primera pestaña
            tabs: ['Resumen', 'Atenciones', 'Pestaña 3'],

            components: {
                VisorHistory
            },

            headers: [
                { text: '', value: 'actions', width: 60, align: 'center' },
                { text: 'CUENTA', value: 'IdCuenta' },
                { text: 'FECHA', value: 'FechaHoraIngreso' },
                { text: 'MÉDICO', value: 'MedicoIngreso' },
                { text: 'SERVICIO', value: 'ServicioIngreso' },
                { text: 'EDAD', value: 'Edad' },
                { text: 'PRESION', value: 'Triaje.Presion' },
                { text: 'TALLA', value: 'Triaje.Talla' },
                { text: 'TEMP', value: 'Triaje.Temp' },
                { text: 'PESO', value: 'Triaje.Peso' },
                { text: 'PULSO', value: 'Triaje.Pulso' },
                { text: 'FR', value: 'Triaje.Fr' },
                { text: 'FC', value: 'Triaje.Fc' },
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
