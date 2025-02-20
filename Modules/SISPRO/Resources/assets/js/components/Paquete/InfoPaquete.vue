<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
            <v-icon left v-if="icon">{{ icon }}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn dark fab x-small color="error" @click="close()">
                <v-icon >mdi-close</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" sm="12">
                        <v-card outlined>

                            <v-card-subtitle>
                                <b>{{ form.Nombre }}</b>

                                <v-btn style="width: 24px; height: 24px;" fab dark
                                    :loading="generando" color="success"
                                    @click="onGenerarte()"
                                    title="Construir paquete zip"
                                    class="mr-1 ml-3"
                                    v-if="form.IdPaquete"
                                >
                                    <v-icon x-small>mdi-wrench</v-icon>
                                </v-btn>

                                <v-chip x-small :color="`#${form.Estado.Color}`" dark v-if="form.Estado">
                                    {{ form.Estado.Descripcion }}
                                </v-chip>
                            </v-card-subtitle>

                            <v-card-text>
                                <v-row no-gutters>

                                    <v-col cols="12" sm="6" md="6">
                                        <b>ID:</b> {{ form.IdPaquete }}
                                    </v-col>

                                    <v-col cols="12" sm="6" md="6">
                                        <b>Periodo:</b> {{ form.AnioMes }}
                                    </v-col>

                                    <v-col cols="12" sm="6" md="6">
                                        <b>Fecha Registro:</b> {{ form.FechaRegistro? $moment(form.FechaRegistro).format('DD/MM/YYYY HH:mm'): '' }}
                                    </v-col>

                                    <v-col cols="12" sm="6" md="6">
                                        <b>Fecha Envío:</b> {{ form.FechaEnvio? $moment(form.FechaEnvio).format('DD/MM/YYYY HH:mm'): '' }}
                                    </v-col>

                                    <v-col cols="12" sm="6" md="6">
                                        <b>Fecha Consulta:</b> {{ form.FechaConsulta? $moment(form.FechaConsulta).format('DD/MM/YYYY HH:mm'): '' }}
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>

                    <!-- <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle class="d-flex py-2">
                                OBSERVACIONES
                            </v-card-subtitle>
                            <v-divider class="ma-0" />
                            <v-data-table dense
                                :headers="obsHeaders"
                                :items="form.Observaciones"
                                disable-sort
                                disable-filtering
                                disable-pagination
                                hide-default-footer
                            >
                            </v-data-table>
                        </v-card>
                    </v-col> -->

                    <v-col cols="12">
                        <v-card outlined>
                            <v-data-table dense
                                :headers="fuaHeaders"
                                :items="form.Fuas"
                                disable-sort
                                disable-filtering
                            >
                                <template v-slot:[`item.FechaAtencion`]="{ item }" >
                                    {{ item.FechaAtencion | moment('DD/MM/YYYY HH:mm') }}
                                </template>

                                <template v-slot:[`item.Estado`]="{ item }" >
                                    <v-chip x-small dark
                                        :color="item.Estado.Color"
                                    >{{item.Estado.Descripcion}}</v-chip>
                                </template>
                                <template v-slot:[`item.actions`]="{ item }" >
                                    <v-btn icon small @click="$refs.FuaForm.open({action: 'show', item})">
                                        <v-icon color="primary" small>mdi-eye</v-icon>
                                    </v-btn>
                                </template>
                            </v-data-table>
                        </v-card>
                    </v-col>

                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle class="d-flex py-2">
                                OBSERVACIONES
                                <v-icon color="warning" class="ml-3" small v-if="form.Observaciones">mdi-alert-circle-outline</v-icon>
                                <v-spacer></v-spacer>
                                <div v-if="form.Observaciones">
                                    <v-icon v-if="!toggleObservaciones" @click="toggleObservaciones=!toggleObservaciones">mdi-menu-down</v-icon>
                                    <v-icon v-else @click="toggleObservaciones=!toggleObservaciones">mdi-menu-up</v-icon>
                                </div>
                            </v-card-subtitle>
                            <v-divider class="ma-0" />
                            <v-card-text class="pa-0" v-if="toggleObservaciones">
                                <pre class="mb-0">
                                    {{ form.Observaciones }}
                                </pre>
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <v-col cols="12">
                        <v-textarea dense outlined  rows="1"
                            label="Nota"
                            v-model="form.Nota"
                            hide-details
                            readonly
                        ></v-textarea>
                    </v-col>

                </v-row>
            </v-card-text>
            <v-card-actions>
                Total Fuas: {{form.Fuas.length}}
            </v-card-actions>
        </v-card>
        <FuaForm ref="FuaForm" />
    </v-dialog>
</template>

<script>
import FuaForm from './../Fua/FuaForm.vue'

export default {
    components: {
        FuaForm
    },

    data() {
        return {
            toggleObservaciones: false,
            tab: 0,
            icon: 'mdi-package',
            title: 'INFORMACIÓN DEL PAQUETE',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/sis/paquetes',
            loadingFuas: false,

            filtro: new Form({
                TipoTerapia: null,
                Terapia: null,
            }),

            form: new Form({
                IdPaquete: null,
                Nombre: null,
                Periodo: null,
                AnioMes: null,
                Estado: null,

                FechaRegistro: null,
                FechaEnvio: null,
                FechaConsulta: null,
                RespuestaEnvio: null,
                RespuestaConsulta: null,
                Observaciones: null,
                Fuas: [],
                Nota: null,
            }),

            meta: {
                Periodos: [],
            },
            loadingMeta: false,
            loadedMeda: false,

            fuaHeaders: [
                { text: 'FUA', value: 'Numero', align: 'center' },
                { text: 'Fecha Atención', value: 'FechaAtencion', align: 'center' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'Servicio', value: 'Servicio', align: 'center' },
                { text: 'Periodo', value: 'Periodo', align: 'center' },
                { text: 'Estado', value: 'Estado', align: 'center' },
                { text: 'Acciones', value: 'actions', align: 'center' },
            ],

            obsHeaders: [
                { text: 'FUA', value: 'fua' },
                { text: 'MENSAJE', value: 'mensaje' },
            ],


            generando: false,
        }
    },

    methods: {
        async open(item){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.getItem(item.IdPaquete)
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.toggleObservaciones = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaPaqueteForm',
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

        async getItem(id) {
            try {
                this.loading = true
                const {data} = await axios.get(`/sis/paquetes/${id}`)
                this.form.fill(data.data)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al consultar la informacion del paquete')
            } finally {
                this.loading = false
            }
        },

        async onGenerarte()
        {
            try {
                this.generando = true
                const {data} = await axios.post(`/sis/paquetes/${this.form.IdPaquete}/generate-zip`)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al generar el paquete')
            } finally {
                this.generando = false
            }
        }
    }
}
</script>
