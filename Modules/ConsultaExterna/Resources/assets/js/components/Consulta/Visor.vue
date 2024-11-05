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

            <v-card-text class="pt-3 pa-0">
                <!-- Sección de Tabs -->
                <v-tabs v-model="tab" background-color="primary" dark class="pa-0">
                    <v-tab v-for="(tabItem, index) in tabs" :key="index">
                        {{ tabItem }}
                    </v-tab>
                </v-tabs>

                <!-- Contenido de las pestañas -->
                <v-tabs-items v-model="tab">
                    <v-tab-item v-for="(content, index) in tabContents" :key="index">
                        <v-card-text>
                            <template v-if="index === 0">
                        
                            </template>
                            <template v-if="index === 1">
                                <v-btn rounded class="ml-3 info" x-small @click="$refs.visorHistory.open()">
                                    <v-icon small left>mdi-timeline</v-icon> Historial
                                </v-btn>
                        
                            </template>
                            <template v-else>
                              
                            </template>
                        </v-card-text>
                    </v-tab-item>
                </v-tabs-items>
                
            </v-card-text>

            <!-- <v-card-text class="pt-3"  >

                <ul class="nav nav-tabs"  >
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#tab1">S (Subjetivo)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab2">O (Objetivo)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab3">A (Análisis)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab4">P (Plan)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab5">I (Intervenciones)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab6">E (Evolución)</a>
                    </li>
                </ul>
                <div class="tab-content" >
                    <div id="tab1" class="tab-pane fade show active" >
                        <v-btn rounded class="ml-3 info" x-small @click="$refs.visorHistory.open()"
                        >
                        <v-icon small left>mdi-timeline</v-icon> Historial
                    </v-btn>
                    </div>

                    <div id="tab2" class="tab-pane fade">
                    </div>

                    <div id="tab3" class="tab-pane fade">
                    </div>

                    <div id="tab4" class="tab-pane fade">
                    </div>

                    <div id="tab5" class="tab-pane fade">
                    </div>

                    <div id="tab6" class="tab-pane fade">
                    </div>

                </div>
            </v-card-text> -->


            <VisorHistory ref="visorHistory" />

        </v-card>
       
    </v-dialog>
</template>


<script>
import { mapState } from 'vuex'
import VisorHistory from './VisorHistory.vue'

export default {
    components: {
        VisorHistory
    },

    data() {
        return {
            icon: 'mdi-history',
            title: 'VISOR DE HISTORIAS CLÍNICAS ',
            apiResource: '/externa/atenciones',
            loading: false,
            dialog: false,
            tab: 0, // Inicia en la primera pestaña
            tabs: ["Resumen", "Atención", "Datos"],
            tabContents: [
            "Contenido de Resumen", 
            "Contenido de Atencion", 
            "Contenido de Datos"
            ],

        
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
