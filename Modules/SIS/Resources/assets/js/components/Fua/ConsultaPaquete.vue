<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card>
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" sm="7" >
                        <v-card outlined :loading="loading">
                            <v-card-subtitle class="d-flex py-2">
                                <b>{{ resumen.NombrePaquete }}</b>
                                <v-spacer></v-spacer>
                                <v-chip small label :color="`#${resumen.Paquete?.Estado?.Color}`" dark>{{ resumen.Paquete?.Estado?.Descripcion }}</v-chip>
                            </v-card-subtitle>
                            <v-divider class="my-0"></v-divider>
                            <v-card-text>
                                <v-row no-gutters>
                                    <v-col cols="12">
                                        <v-card outlined tile class="d-flex pa-1 " :style="{'background': pasoColor}" dark >
                                            PASO: {{ resumen.Paquete?.PasoDescripcion }}
                                            <v-spacer></v-spacer>
                                            <v-chip x-small text v-if="resumen.Paquete" class="mt-1">{{ resumen.Paquete?.PasoEstado }}</v-chip>
                                        </v-card>
                                    </v-col>

                                    <v-col cols="12" sm="6">
                                        RESUMEN
                                        <ul>
                                            <li>Atenciones ({{resumen.CantATE?? 0}})</li>
                                            <li>Diagnosticos ({{resumen.CantDIA?? 0}})</li>
                                            <li>Insumos ({{resumen.CantINS?? 0}})</li>
                                            <li>Medicamentos ({{resumen.CantMED?? 0}})</li>
                                            <li>Recen Nacidos ({{resumen.CantNRN?? 0}})</li>
                                            <li>SMI Preventivos ({{resumen.CantSMI?? 0}})</li>
                                            <li>Procedimientos ({{resumen.CantPRO?? 0}})</li>
                                            <li>Servicios Adicionales ({{resumen.CantSER?? 0}})</li>
                                        </ul>
                                    </v-col>

                                    <v-col cols="12" sm="6">
                                        ATENCIONES
                                        <ul>
                                            <li>Cargadas ({{resumen?.Paquete?.AteCargadas?? 0}})</li>
                                            <li>Duplicadas ({{resumen?.Paquete?.AteDuplicadas?? 0}})</li>
                                            <li>Consolidadas ({{resumen?.Paquete?.AteConsolidadas?? 0}})</li>
                                            <li>Observadas ({{resumen?.Paquete?.AteObservadas?? 0}})</li>
                                            <li>Produccion ({{resumen?.Paquete?.AteProduccion?? 0}})</li>
                                        </ul>
                                    </v-col>

                                    <v-alert outlined color="error" class="mb-0 pa-2" v-if="resumen?.Paquete?.Observaciones">
                                        <b>Observaciones:</b>
                                        <div>
                                            {{resumen?.Paquete?.Observaciones}}
                                        </div>
                                    </v-alert>
                                </v-row>
                            </v-card-text>
                            <v-card-actions>
                                Fecha Consulta: {{ resumen.Paquete?.FechaConsulta? $moment(resumen.Paquete.FechaConsulta).format('DD/MM/YYYY hh:mm A'): '---' }}
                            </v-card-actions>
                        </v-card>
                    </v-col>

                    <v-col cols="12" sm="5" >
                        <v-card outlined :loading="loadingMeta">
                            <v-card-subtitle class="d-flex py-2">
                                <v-icon left>mdi-traffic-light-outline</v-icon>
                                SEMAFORO DE ESTADOS
                            </v-card-subtitle>
                            <v-divider class="my-0"></v-divider>
                            <v-card-text>
                                <div v-for="(paso, key) in meta.pasosSemaforo" :key="key">
                                    <v-icon :color="`#${paso.Color}`" class="mr-3">mdi-circle-slice-8</v-icon>
                                    {{ paso.Descripcion }}
                                    <br>
                                </div>
                            </v-card-text>
                        </v-card>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn
                    @click="close()"
                >Close</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-table',
            title: 'CONSULTA PAQUETE',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/sis/fua-atenciones',

            form: new Form({

            }),

            meta: {
                pasosSemaforo: [],
            },
            loadingMeta: false,
            loadedMeda: false,

            resumen: {},

            IdResumen: null,

        }
    },

    computed: {
        pasoColor() {
            let paso = this.meta.pasosSemaforo.find(paso => paso.IdPaso == this.resumen?.Paquete?.PasoId)
            return paso? '#'+paso.Color: 'white'
        }
    },

    methods: {
        async open(item){
            this.form.clear()
            this.form.reset()
            this.dialog = true

            if(!this.loadedMeta) this.getMeta()
            this.IdResumen = item.FuaResumen.IdResumen
            this.getData()
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.resumen = {}
            this.IdResumen = null
        },

         async getData() {
            try {
                this.loading = true
                const {data} = await axios.get(`/sis/fua-resumenes/${this.IdResumen}`)
                this.resumen = data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al consultar el resumen')
            } finally {
                this.loading = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaConsultaPaquete',
                }
                const {data} = await axios.get(`/sis/common`, {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los datos meta')
            } finally {
                this.loadingMeta = false
            }
        },
    }
}
</script>

<style scoped>
    .text-center >>> input {
        text-align: center
    }
</style>
