<template>
    <v-dialog
        v-model="dialog"
        scrollable
        width="700"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-1">
                <v-row>
                    <!-- DatosPaciente -->
                    <v-col cols="12">
                        <v-alert class="mb-0" outlined color="red lighten-2">
                            <div class="text-h6">
                                JALAR AQUI LOS DATOS DEL PACIENTE
                            </div>
                        </v-alert>
                    </v-col>
                    <!-- IdDiagnosticoPreSop -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Diagnostico pre SOP"
                            v-model="form.IdDiagnosticoPreSop"
                            hide-details="auto"
                            :error="form.errors.has('IdDiagnosticoPreSop')"
                            :error-messages="form.errors.get('IdDiagnosticoPreSop')"
                        ></v-text-field>
                    </v-col>
                    <!-- IdCirugiaPropuesta -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Cirugia Propuesta"
                            v-model="form.IdCirugiaPropuesta"
                            hide-details="auto"
                            :error="form.errors.has('IdCirugiaPropuesta')"
                            :error-messages="form.errors.get('IdCirugiaPropuesta')"
                        ></v-text-field>
                    </v-col>
                    <!-- IdDiagnosticoPostSop -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            clearable
                            readonly
                            label="Diagnostico post SOP"
                            v-model="form.DiagnosticoPostSop"
                            hide-details="auto"
                            :error="form.errors.has('IdDiagnosticoPostSop')"
                            :error-messages="form.errors.get('IdDiagnosticoPostSop')"
                            @click:clear="() => {
                                this.form.IdDiagnosticoPostSop = null
                                this.form.DiagnosticoPostSop = null
                            }"
                        >
                            <template v-slot:append-outer>
                                <BuscarDiagnosticoDialog ref="BuscarDiagnosticoDialog" @select="handleBuscarDiagnostico" close-after-select/>
                            </template>
                        </v-text-field>
                    </v-col>
                    <!-- IdCirugiaRealizada -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            clearable
                            readonly
                            label="Cirugia Realizada"
                            v-model="form.CirugiaRealizada"
                            hide-details="auto"
                            :error="form.errors.has('IdCirugiaRealizada')"
                            :error-messages="form.errors.get('IdCirugiaRealizada')"
                        >
                            <template v-slot:append-outer>
                                <BuscarServicioDialog ref="BuscarServicioDialog" @select="handleBuscarServicio" close-after-select/>
                            </template>
                        </v-text-field>
                    </v-col>

                    <!-- UltimoAnastEnSala -->
                    <v-col cols="12" class="d-flex">
                        <span class="font-weight-bold pt-1 ml-3">¿Fue usted el último anastesiólogo en la sala?</span>
                        <div style="width: 100px;" class="ml-2">
                            <v-switch dense outlined
                                class="custom-switch"
                                :label="form.UltimoAnastEnSala? 'SI': 'NO'"
                                v-model="form.UltimoAnastEnSala"
                                hide-details="auto"
                                :error="form.errors.has('UltimoAnastEnSala')"
                                :error-messages="form.errors.get('UltimoAnastEnSala')"
                            ></v-switch>
                        </div>
                    </v-col>
                    <!-- IdUltimoAnastesiologo -->
                    <v-col cols="12" class="d-flex">
                        <v-autocomplete dense outlined
                            :items="medicos"
                            label="Ultimo Anastesiólogo"
                            v-model="form.IdUltimoAnastesiologo"
                            hide-details="auto"
                            :error="form.errors.has('IdUltimoAnastesiologo')"
                            :error-messages="form.errors.get('IdUltimoAnastesiologo')"
                        ></v-autocomplete>
                    </v-col>

                    <!-- IdAnestesiaAplicada -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            label="Anestesia aplicada"
                            v-model="form.IdAnestesiaAplicada"
                            hide-details="auto"
                            :error="form.errors.has('IdAnestesiaAplicada')"
                            :error-messages="form.errors.get('IdAnestesiaAplicada')"
                            readonly
                        ></v-text-field>
                    </v-col>
                    <!-- IdAnestesiaAplicada -->
                    <v-col cols="12" sm="3">
                        <v-btn-toggle dense>
                            <v-btn>
                                GRAFICA
                            </v-btn>
                            <v-btn class="primary">
                                <v-icon class="white--text" dark>mdi-cloud-upload</v-icon>
                            </v-btn>
                        </v-btn-toggle>
                    </v-col>
                    <!-- IdAnestesiaAplicada -->
                    <v-col cols="12" sm="3">
                        <v-btn-toggle dense>
                            <v-btn>
                                BALANCE
                            </v-btn>
                            <v-btn class="warning">
                                <v-icon class="white--text" dark>mdi-cloud-upload</v-icon>
                            </v-btn>
                        </v-btn-toggle>
                    </v-col>

                     <!-- CodigoRecuentoGasas Y RecuentoGasasObservacion-->
                     <v-col cols="12" sm="6">
                        <v-row>
                            <v-col cols="12">
                                <v-select dense outlined
                                    :items="meta.tiposRecuentoGasas"
                                    label="Recuento de Gasas"
                                    v-model="form.CodigoRecuentoGasas"
                                    hide-details="auto"
                                    :error="form.errors.has('CodigoRecuentoGasas')"
                                    :error-messages="form.errors.get('CodigoRecuentoGasas')"
                                    @change="() => {
                                        form.RecuentoGasaObservacion = null
                                    }"
                                ></v-select>
                            </v-col>
                            <v-col cols="12" v-if="form.CodigoRecuentoGasas=='I'">
                                <v-textarea dense outlined rows="3"
                                    label="Recuento de Gasas (observación)"
                                    v-model="form.RecuentoGasasObservacion"
                                    hide-details="auto"
                                    :error="form.errors.has('RecuentoGasasObservacion')"
                                    :error-messages="form.errors.get('RecuentoGasasObservacion')"
                                ></v-textarea>
                            </v-col>
                        </v-row>
                    </v-col>

                     <!-- Drenajes -->
                     <v-col cols="12" sm="6">

                        <v-row>
                            <!-- CodigosDrenajes -->
                            <v-col cols="12">
                                <v-select dense outlined
                                    multiple
                                    :items="meta.tiposDrenaje"
                                    label="Drenaje"
                                    v-model="form.CodigosDrenajes"
                                    hide-details="auto"
                                    :error="form.errors.has('CodigosDrenajes')"
                                    :error-messages="form.errors.get('CodigosDrenajes')"
                                ></v-select>
                            </v-col>

                            <!-- NroDrenajeTabular -->
                            <v-col cols="12" v-if="form.CodigosDrenajes.includes('T')">
                                <v-text-field dense outlined
                                    label="N° Drenaje Tabular"
                                    v-model="form.NroDrenajeTabular"
                                    hide-details="auto"
                                    :error="form.errors.has('NroDrenajeTabular')"
                                    :error-messages="form.errors.get('NroDrenajeTabular')"
                                ></v-text-field>
                            </v-col>
                            <!-- OtrosDrenajes -->
                            <v-col cols="12" v-if="form.CodigosDrenajes.includes('O')">
                                <v-textarea dense outlined
                                    rows="1"
                                    label="Otros drenajes"
                                    v-model="form.OtrosDrenajes"
                                    hide-details="auto"
                                    :error="form.errors.has('OtrosDrenajes')"
                                    :error-messages="form.errors.get('OtrosDrenajes')"
                                ></v-textarea>
                            </v-col>
                        </v-row>
                    </v-col>

                    <!-- Induccion -->
                    <v-col cols="12" sm="6">
                        <v-textarea dense outlined rows="1"
                            label="Inducción"
                            v-model="form.Induccion"
                            hide-details="auto"
                            :error="form.errors.has('Induccion')"
                            :error-messages="form.errors.get('Induccion')"
                        ></v-textarea>
                    </v-col>
                    <!-- Mantenimiento -->
                    <v-col cols="12" sm="6">
                        <v-textarea dense outlined rows="1"
                            label="Mantenimiento"
                            v-model="form.Mantenimiento"
                            hide-details="auto"
                            :error="form.errors.has('Mantenimiento')"
                            :error-messages="form.errors.get('Mantenimiento')"
                        ></v-textarea>
                    </v-col>
                    <!-- RecuperacionPostAnestesica -->
                    <v-col cols="12" sm="6">
                        <v-textarea dense outlined rows="1"
                            label="Recuperación Post Anestésica"
                            v-model="form.RecuperacionPostAnestesica"
                            hide-details="auto"
                            :error="form.errors.has('RecuperacionPostAnestesica')"
                            :error-messages="form.errors.get('RecuperacionPostAnestesica')"
                        ></v-textarea>
                    </v-col>
                    <!-- CondicionAbandonarSop -->
                    <v-col cols="12" sm="6">
                        <v-textarea dense outlined rows="1"
                            label="Condición al abandonar SOP"
                            v-model="form.CondicionAbandonarSop"
                            hide-details="auto"
                            :error="form.errors.has('CondicionAbandonarSop')"
                            :error-messages="form.errors.get('CondicionAbandonarSop')"
                        ></v-textarea>
                    </v-col>
                    <!-- Indicaciones -->
                    <v-col cols="12">
                        <v-textarea dense outlined rows="2"
                            label="Indicaciones"
                            v-model="form.Indicaciones"
                            hide-details="auto"
                            :error="form.errors.has('Indicaciones')"
                            :error-messages="form.errors.get('Indicaciones')"
                        ></v-textarea>
                    </v-col>
                    <!-- CodigoDestinoPaciente -->
                    <v-col cols="12">
                        <v-select dense outlined
                            :items="meta.destinosPaciente"
                            label="Destino del paciente"
                            v-model="form.CodigoDestinoPaciente"
                            hide-details="auto"
                            :error="form.errors.has('CodigoDestinoPaciente')"
                            :error-messages="form.errors.get('CodigoDestinoPaciente')"
                        ></v-select>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn text color="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Agregar
                </v-btn>
                <v-btn text color="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Modificar
                </v-btn>
                <v-btn text color="error"
                    v-if="action=='delete'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

import { mapState } from 'vuex'

export default {
    data() {
        return {
            icon: 'mdi-table',
            title: 'CQX - REPORTE ANASTESIÓLOGO',
            apiResource: '/common/cqx/reporte-anastesiologo',
            apiMeta: '/common/cqx/reporte-anastesiologo/meta',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdReporteAnastesiologo: null,
                IdDiagnosticoPreSop: null,
                IdCirugiaPropuesta: null,
                IdDiagnosticoPostSop: null,
                IdCirugiaRealizada: null,
                UltimoAnastEnSala: false,
                IdUltimoAnastesiologo: null,

                IdAnestesiaAplicada: null,
                Grafica: null,
                Balance: null,
                CodigoRecuentoGasas: null, // C: completas, I: incompletas
                RecuentoGasasObservacion: null,
                CodigosDrenajes: [],
                NroDrenajeTabular: null,
                OtrosDrenajes: null,

                Induccion: null,
                Mantenimiento: null,
                RecuperacionPostAnestesica: null,
                CondicionAbandonarSop: null,
                Indicaciones: null,
                CodigoDestinoPaciente: null,

                // relaciones
                DiagnosticoPreSop: null,
                DiagnosticoPostSop: null,
                CirugiaRealizada: null,
            }),

            action: null,

            meta: {
                tiposRecuentoGasas: [],
                tiposDrenaje: [],
                destinosPaciente: [],
            },
            loadingMeta: false,
            loadedMeta: false,
        }
    },

    computed: {
        readonly() {
            return ['delelte', 'show'].includes(this.action)
        },

        ...mapState({
            medicos: state => state.repo.maestras.medicos,
        }),
    },

    methods: {

        handleBuscarDiagnostico(data) {
            this.form.IdDiagnosticoPostSop = data.IdDiagnostico
            this.form.DiagnosticoPostSop = `${data.Codigo} - ${data.Descripcion}`
        },

        handleBuscarServicio(data) {
            console.log('handleBuscarServicio', data)
            this.form.IdCirugiaRealizada = data.IdProducto
            this.form.CirugiaRealizada = `${data.Codigo} - ${data.Nombre}`
        },

        async open({action, item=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) await this.getMeta()

            if(this.action!=='create'){
                const itemTmp = JSON.parse(JSON.stringify(item))
                this.form.fill(itemTmp)
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaReporteAnastesiologo',
                }
                const {data} = await this.form.get('/cqx/common', {params})
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdReporteAnastesiologo}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Reporte Anastesiólogo registrado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Reporte Anastesiólogo actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Reporte Anastesiólogo eliminado!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
                }
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style scoped>

    .custom-switch {
        margin-top: 0px;
    }

    .custom-switch >>> label {
        margin-bottom: 0px;
    }

</style>
