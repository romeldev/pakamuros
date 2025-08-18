<template>
    <v-dialog v-model="dialog" width="1200" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" sm="12" md="5">
                        <v-row dense>
                            <v-col cols="12" class="mb-2">
                                <v-alert text color="info" style="margin-bottom: 0px;">
                                    <b>{{ form.Terapia }}</b> ({{ form.IdOrdenTerapia }})
                                </v-alert>
                            </v-col>

                            <v-col cols="12">
                                <b>F. Registro:</b> {{ form.Fecha? $moment(form.Fecha).format('DD/MM/YYYY HH:mm A'): '' }} <br>
                            </v-col>
                            <v-col cols="12">
                                <b>Paciente:</b> {{ form.Info.Paciente?.ApellidosNombres }} <br>
                            </v-col>
                            <v-col cols="12">
                                <b>Profesional de la Salud:</b> {{ form.Medico }} <br>
                            </v-col>
                            <v-col cols="12" sm="12">
                                <b>Frecuencia:</b> {{ form.Frecuencia }} <br>
                            </v-col>
                            <v-col cols="6" sm="6">
                                <b>Ejecutadas:</b> <v-chip x-small rounded color="success">{{ form.Ejecutadas}}</v-chip> <br>
                            </v-col>
                            <v-col cols="6" sm="6">
                                <b>Canceladas:</b> <v-chip x-small rounded color="error">{{ form.Canceladas}}</v-chip> <br>
                            </v-col>

                            <v-col cols="12">
                                <b>Diagnósticos:</b> <br>
                                <ul style="list-style:none; padding-left: 0;">
                                    <li v-for="(item, key) in form.Info.Diagnosticos" :key="key">
                                        <b>{{ item.CodigoDiagnostico }}:</b> {{ item.Descripcion }}
                                    </li>
                                </ul>
                            </v-col>

                            <v-col cols="12">
                                <b>Procedimientos:</b> <br>
                                <ul style="list-style:none; padding-left: 0;">
                                    <li v-for="(item, key) in form.Procedimientos" :key="key">
                                        <b>{{ item.Codigo }}:</b> {{ item.Descripcion }}
                                        <span v-if="item.Indicaciones">
                                            <br>
                                            <i v-html="formatIndicaciones(item.Indicaciones)"></i>
                                        </span>
                                    </li>
                                </ul>
                            </v-col>

                            <v-col cols="12">
                                <b>Indicaciones:</b> <br>
                                {{ form.Indicaciones }}
                            </v-col>
                        </v-row>
                    </v-col>
                    <v-col cols="12" sm="12" md="7">
                        <v-row>
                            <!-- Estado -->
                            <v-col cols="6" sm="6" md="6">
                                <v-select dense outlined
                                    :items="meta.ordenEstados"
                                    label="Estado"
                                    v-model="form.Estado"
                                    hide-details="auto"
                                    :error="form.errors.has('Estado')"
                                    :error-messages="form.errors.get('Estado')"
                                ></v-select>
                            </v-col>

                            <!-- Evolucion -->
                            <v-col cols="6" sm="6" md="6">
                                <v-select dense outlined
                                    :items="meta.tiposEvoluciones"
                                    label="Evolucion"
                                    v-model="form.Evolucion"
                                    hide-details="auto"
                                    :error="form.errors.has('Evolucion')"
                                    :error-messages="form.errors.get('Evolucion')"
                                ></v-select>
                            </v-col>

                            <!-- Observacion -->
                            <v-col cols="12">
                                <v-textarea dense outlined rows="4"
                                    label="Comentario Final" clearable
                                    v-model="form.Observacion"
                                    hide-details="auto"
                                    :error="form.errors.has('Observacion')"
                                    :error-messages="form.errors.get('Observacion')"
                                ></v-textarea>
                            </v-col>

                            <v-col cols="12" class="d-flex pt-0 mb-3">
                                <v-spacer></v-spacer>
                                <v-btn small color="success" @click="onSubmit()" :loading="saving">Actualizar</v-btn>
                            </v-col>

                            <v-col cols="12" sm="12" md="12">
                                <Sesiones
                                    ref="Sesiones" :loading="loading"
                                    :IdOrdenTerapia="form.IdOrdenTerapia"
                                    :items="form.Sesiones"
                                    :IdAtencion="IdAtencion"
                                    :Paciente="form.Info?.Paciente || {}"
                                    :estados="meta.sesionEstados"
                                />
                            </v-col>
                                    <!-- :loadedOrder="loadedOrder" -->
                        </v-row>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-btn color="primary"
                    @click="onPrint()"
                    title="Imprimir hora de terapia"
                    v-if="form.IdOrdenTerapia"
                >
                    <v-icon>mdi-printer</v-icon>Hoja de Terapia
                </v-btn>
                <v-spacer></v-spacer>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import Sesiones from './../SesionTerapia/Index.vue'

export default {
    components: {
        Sesiones,
    },
    props: {
        readMode: { type: Boolean, default: false },
        action: { type: String },
        IdAtencion: { type: Number },
    },
    components: {
        Sesiones,
    },
    data() {
        return {
            icon: 'mdi-file-document-outline',
            title: 'ORDEN DE TERAPIA',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/rehabilitacion/ordenes-terapias',

            filtro: new Form({
                TipoTerapia: null,
                Terapia: null,
            }),

            form: new Form({
                IdOrdenTerapia: null,
                IdAtencion: null,
                IdMedico: null,
                IdTipoTerapia: null,
                IdTerapia: null,
                IdServicio: null,
                Fecha: null,
                Cantidad: null,
                Terapia: null,
                TipoTerapia: null,
                Estado: null,
                Medico: null,
                Indicaciones: null,
                Frecuencia: null,
                Ejecutadas: null,
                Canceladas: null,

                Evolucion: null,
                Observacion: null,

                Sesiones: [],
                Info: {},

                Procedimientos: [],
            }),

            meta: {
                sesionEstados: [],
                ordenEstados: [],
                tiposEvoluciones: [],
            },
            loadedMeta: false,
            loadingMeta: false,

            loadedOrder: false,

            initialSesionesCount: 0,  // aquí guardamos la cantidad inicial
        }
    },

    methods: {

        formatIndicaciones(indicaciones) {
            return indicaciones.replace(/\n/g, '<br>');
        },

        handleUpdateSesiones(data) {
            console.log('handleUpdateSesiones', data)
            this.$emit('submited', { action: 'edit', item: this.form.data()})
        },

        async open(item){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            console.log(this.action)
            if(!this.loadedMeta) this.getMeta()

            await this.getOrden(item.IdOrdenTerapia)
            this.initialSesionesCount = this.form.Sesiones.length
        },

        close(){
            const currentCount = this.form.Sesiones.length

            if (currentCount !== this.initialSesionesCount) {
                // 👈 solo emite si cambió el número de sesiones
                this.$emit('closed', { changed: true })
            }

            this.form.clear()
            this.form.reset()
            this.item = null
            this.dialog = false
            this.loadedOrder = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaTerapiSesionForm',
                }
                const {data} = await this.form.get('/rehabilitacion/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async getOrden(IdOrdenTerapia) {
            try {
                this.loading = true
                const { data } = await axios.get(`${this.apiResource}/${IdOrdenTerapia}`)
                this.loading = false
                this.form.fill(data.data)
                this.loadedOrder = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = 'PUT'
                const url = `${this.apiResource}/${this.form.IdOrdenTerapia}/estado`
                const { data } = await this.form.submit(method, url)
                this.$toast('success', 'Informacion actualizada!')
                this.$emit('submited', { action: 'edit', item: data.data })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        onPrint(){
            window.open(`/rehabilitacion/ordenes-terapias/${this.form.IdOrdenTerapia}/hoja-tecnologo`,'_blank');
        }
    }
}
</script>

<style scoped>
    .text-center >>> input {
        text-align: center
    }
</style>
