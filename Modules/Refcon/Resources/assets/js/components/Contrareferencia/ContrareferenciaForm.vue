<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card :loading="loading">
            <v-card-title class="d-flex pa-0">

                <v-card flat width="100%">
                    <v-card-title>
                        <v-row>
                            <v-col cols="12" class="d-flex">
                                <v-icon left v-if="icon">{{ icon }}</v-icon>
                                    {{ title }} &nbsp;
                                <div style="width: 200px" v-if="$vuetify.breakpoint.smAndUp">
                                    <v-text-field outlined dense rounded
                                        label="N° Cuenta" clearable
                                        v-model="formSearch.NumeroCuenta"
                                        hide-details="auto"
                                        :error="formSearch.errors.has(`NumeroCuenta`)"
                                        :error-messages="formSearch.errors.get(`NumeroCuenta`)"
                                        append-icon="mdi-magnify"
                                        :loading="searching"
                                        :disabled="searching || form.IdAtencion!=null"

                                    >
                                        <template #append>
                                            <v-icon @click="buscarCuenta()" v-if="!form.IdAtencion" :disabled="action!=='create'">mdi-magnify</v-icon>
                                            <v-icon @click="resetForm()" v-if="form.IdAtencion && action=='create'">mdi-delete-empty-outline</v-icon>
                                        </template>
                                    </v-text-field>
                                </div>

                                <v-chip v-if="form.IdSolicitud && form.Estado" class="ml-1" small :color="form.Estado.Color" dark>
                                    {{ form.Estado.Descripcion }}
                                </v-chip>

                                <v-spacer></v-spacer>
                                <v-btn dark fab x-small color="error" @click="close()">
                                    <v-icon >mdi-close</v-icon>
                                </v-btn>
                            </v-col>
                            <v-col cols="12" v-if="$vuetify.breakpoint.xsOnly">
                                <v-text-field outlined dense rounded
                                    label="N° Cuenta" clearable
                                    v-model="formSearch.NumeroCuenta"
                                    hide-details="auto"
                                    :error="formSearch.errors.has(`NumeroCuenta`)"
                                    :error-messages="formSearch.errors.get(`NumeroCuenta`)"
                                    append-icon="mdi-magnify"
                                    :loading="searching"
                                    :disabled="searching || form.IdAtencion!=null"
                                >
                                    <template #append>
                                        <v-icon @click="buscarCuenta()" v-if="!form.IdAtencion" :disabled="action!=='create'">mdi-magnify</v-icon>
                                        <v-icon @click="resetForm()" v-if="form.IdAtencion && action=='create'">mdi-delete-empty-outline</v-icon>
                                    </template>
                                </v-text-field>
                            </v-col>
                        </v-row>
                    </v-card-title>
                </v-card>

                <v-tabs
                    background-color="blue lighten-5"
                    show-arrows
                    v-model="tab"
                >
                    <v-tabs-slider color="blue lighten-1"></v-tabs-slider>
                    <v-tab
                        v-for="(item, key) in tabs"
                        :key="key"
                        :href="`#${item.value}`"
                    >

                        <span :class="hasErrors(item.value)? 'red--text': null">
                            {{ item.text }}
                        </span>
                        <!-- <span>
                            {{ item.text }}
                            <v-icon color="error" small v-if="hasErrors(item.value)">mdi-information</v-icon>
                        </span> -->
                    </v-tab>
                </v-tabs>

            </v-card-title>

            <v-card-text class="pa-0">
                <v-tabs-items v-model="tab">
                    <v-tab-item value="paciente">
                        <Paciente :meta="meta" :form="form" class="ma-5"/>
                    </v-tab-item>
                    <v-tab-item value="datos">
                        <Datos :meta="meta" :form="form" class="ma-5" :searchingReferencia="searchingReferencia"/>
                    </v-tab-item>
                    <v-tab-item value="diagnostico-tratamiento">
                        <v-row class="ma-2">
                            <v-col cols="12">
                                <Diagnosticos :form="form" :meta="meta" />

                                <span class="text-caption ml-2 red--text"
                                    v-if="form.errors.has('Diagnosticos')"
                                    v-html="form.errors.get('Diagnosticos')"
                                ></span>
                            </v-col>
                            <v-col cols="12">
                                <Tratamientos :form="form" :unidadesTiempo="meta.unidadesTiempo" />
                            </v-col>
                        </v-row>
                    </v-tab-item>
                    <v-tab-item value="anexos">
                        anexos...
                    </v-tab-item>
                    <v-tab-item value="recomendaciones">
                        <Recomendaciones :form="form" class="ma-5" />
                    </v-tab-item>
                    <v-tab-item value="notas-obs">
                        <NotasObs :form="form" class="ma-5" />
                    </v-tab-item>
                </v-tabs-items>
            </v-card-text>

            <v-card-actions>
                <v-btn class="warning"
                    v-if="form.IdDocumento && form.TieneFirmas==false && action=='edit'"
                    @click="openFirma(form.IdDocumento)"
                >
                    <v-icon left>mdi-pencil</v-icon>
                    Firmar
                </v-btn>

                <v-btn class="info" v-if="form.IdDocumento" @click="$showDoc(form.IdDocumento)">
                    <v-icon left>mdi-file-document-outline</v-icon>
                    Documento
                </v-btn>


                <v-spacer />

                <v-btn class="orange" dark
                    v-if="this.form.IdSolicitud && !form.Enviado && action=='edit'"
                    @click="enviar(form.IdSolicitud)"
                    :loading="sending"
                >
                    <v-icon left>mdi-send</v-icon>
                    Enviar
                </v-btn>

                <v-btn color="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Crear
                </v-btn>
                <v-btn color="success"
                    v-if="action=='edit' && this.form.IdSolicitud"
                    @click="onSubmit()"
                    :loading="saving"
                    :disabled="(saving || sending) || !!form.Enviado"
                >
                    Actualizar
                </v-btn>
                <v-btn color="error"
                    v-if="action=='delete' && this.form.IdSolicitud"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>
        <Firma ref="Firma" @success="handleSuccessFirma" />

    </v-dialog>
</template>

<script>
import Paciente from './Paciente.vue'
import Datos from './Datos.vue'
import Anamnesis from './Anamnesis.vue'
import Diagnosticos from './Diagnosticos.vue'
import Tratamientos from './Tratamientos.vue'
import NotasObs from './NotasObs.vue'

import { mapState } from 'vuex'
import Recomendaciones from './Recomendaciones.vue'
export default {
    components: {
        Paciente,
        Datos,
        Anamnesis,
        Diagnosticos,
        Tratamientos,
        Recomendaciones,
        NotasObs,
    },

    data() {
        return {
            tab: 'tab-datos',
            icon: 'mdi-arrow-top-right-bottom-left-bold',
            title: 'Contrareferencia',
            apiResource: '/refcon/contrareferencias',
            dialog: false,
            saving: false,
            loading: false,

            IdCuenta: null,

            formSearch: new Form({
                // NumeroCuenta: '696570',
                NumeroCuenta: null,
            }),

            form: new Form({
                // propios
                IdSolicitud: null,
                IdAtencion: null,
                IdCuenta: null,
                // IdCarteraServicio: null,
                // DescCarteraServicio: null,
                IdTipoRegistro: 4, // SIHCE  Externos
                IdTipoAtencion: 2, //1 = C, 2 = R
                IdTipoEnvio: 2, // 1 = C, 2 = R
                FechaRegistro: null,
                IdEstabOrigen: null,
                IdEstabDestino: null,
                IdServicioOrigen: null,
                IdServicioDestino: null,
                IdEspecialidad: null,
                IdCondicionPacienteCon: null,
                IdCalificacionReferencia: null,
                CalificacionReferenciaComentario: null,

                DescEstabOrigen: null,
                DescEstabDestino: null,
                DescServicioOrigen: null,
                DescServicioDestino: null,

                Recomendaciones: null,
                NotasObs: null,

                IdReferencia: null,
                NroReferencia: null,

                Responsable: {
                    IdTipoDocumento: 1,
                    NroDocumento: null,
                    ApellidoPaterno: null,
                    ApellidoMaterno: null,
                    Nombres: null,
                    IdProfesion: null,
                    IdColegio: null,
                    DescColegio: null,
                    IdSexo: null,
                    FechaNacimiento: null,
                    IdEmpleado: null,
                },

                Paciente: {
                    IdPaciente: null,
                    IdTipoDocumento: 1,
                    NroDocumento: null,
                    NroHistoria: null,
                    ApellidoMaterno: null,
                    ApellidoPaterno: null,
                    Nombres: null,
                    IdTipoSexo: null,
                    FechaNacimiento: null,
                    Direccion: null,
                    IdDistritoActual: null,
                    IdDistritoReniec: null,
                    Celular: null,
                    DescDistritoActual: null,
                    DescDistritoReniec: null,
                },

                Cita: {
                    IdSiaSis: null,
                    IdFinanciador: null,    //id_financiador
                    IdTipoSeguro: null,
                    NroSeguro: null,        //num_afil
                    FechaVenceSeguro: null, //fecha_vencimiento_sis
                },

                Transportes: [],

                Diagnosticos: [],

                Tratamientos: [],

                Estado: null,
                Enviado: null,
                IdDocumento: null,
                UuidDocumento: null,
                TieneFirmas: false,
            }),

            action: null,

            meta: {
                tiposDocumento: [],
                especialidades: [],
                motivosReferencia: [],
                condicionesPacienteRef: [],
                condicionesPacienteCon: [],
                tiposTransporte: [],
                profesiones: [],
                tiposSexo: [],
                aseguradoras: [],
                tiposSeguro: [],
                unidadesTiempo: [],
                colegios: [],
                calificacionesReferencia: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            tabs: [
                { text: 'Paciente', value: 'paciente' },
                { text: 'Datos', value: 'datos' },
                { text: 'Diagnostico/Tratamiento', value: 'diagnostico-tratamiento' },
                // { text: 'Anexos', value: 'anexos' },
                { text: 'Recomendaciones', value: 'recomendaciones' },
                { text: 'Notas/Observaciones', value: 'notas-obs' },
            ],

            searching: null,

            searchingReferencia: null,

            sending: false,
        }
    },

    mounted() {
        // this.open({action: 'create'})
    },

    computed: {
        ...mapState({
            CodigoEstablecimiento: state => state.system.config.CodigoEstablecimiento,
            IdEstablecimiento: state => state.system.config.IdEstablecimiento,
        })
    },

    methods: {

        handleSuccessFirma(e) {
            this.form.TieneFirmas = true
        },

        openFirma() {
            const config = {
                "user_id": this.$user().IdEmpleado,
                "docs": [ this.form.IdDocumento ],
                "config": {
                    firmamasiva: false,
                    'modo': 'FAAauto',
                    'stampposxy': true,
                    'firmax': -140,
                    'firmay': -115,
                    'firmaw': 140,
                    'firmah': 34,
                }
            }
            this.$refs.Firma.open(config)
        },


        async enviar(IdSolicitud) {
            try {
                this.sending = true
                const {data} = await axios.put(`${this.apiResource}/${IdSolicitud}/enviar`)
                const envio = data.data
                if(envio.success) {
                    this.$toast('success', 'Contrareferencia enviada!')
                    this.fillForm(envio.solicitud)
                }else {
                    this.$toast('error', envio.message)
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al enviar la contrareferencia')
            } finally {
                this.sending = false
            }
        },


        hasErrors(tab) {


            if(tab=='paciente') {
                const errors = this.form.errors
                let props = Object.keys(this.form.Paciente).map( prop => `Paciente.${prop}`)
                props.push('Paciente')
                const hasAnyError = props.some( prop => errors.has(prop) )
                return hasAnyError
            }

            if(tab=='diagnostico') {
                const errors = this.form.errors.all()
                const hasAnyErrorDiagnosticos = Object.keys(errors).some( prop => prop.startsWith('Diagnosticos') )
                const hasAnyErrorTratamientos = Object.keys(errors).some( prop => prop.startsWith('Tratamientos') )
                return hasAnyErrorDiagnosticos || hasAnyErrorTratamientos
            }

            if(tab=='recomendaciones') {
                const errors = this.form.errors.all()
                const hasAnyError = Object.keys(errors).some( prop => prop.startsWith('Recomendaciones') )
                return hasAnyError
            }

            if(tab=='notas-obs') {
                const errors = this.form.errors.all()
                const hasAnyError = Object.keys(errors).some( prop => prop.startsWith('NotasObs') )
                return hasAnyError
            }

            if(tab=='datos') {
                const errors = this.form.errors.all()
                const hasAnyErrorRR = Object.keys(errors).some( prop => prop.startsWith('ResponsableReferencia') )
                const hasAnyErrorRE = Object.keys(errors).some( prop => prop.startsWith('ResponsableEstab') )


                const otherFields = [
                    'IdEstabOrigen',
                    'IdEstabDestino',
                    'IdServicioOrigen',
                    'IdServicioDestino',
                    'IdEspecialidad',
                    'IdMotivoReferencia',
                    'IdCondicionPacienteCon',
                    'Transportes',
                ]

                const hasAnyErrorOthers = otherFields.some(field => this.form.errors.has(field))



                return hasAnyErrorRR || hasAnyErrorRE || hasAnyErrorOthers
            }
        },

        resetForm() {
            this.form.clear()
            this.form.reset()
            this.formSearch.clear()
            this.formSearch.reset()
            this.formSearch.NumeroCuenta = null
        },

        async buscarCuenta() {
            try {
                this.searching = true
                const {data} = await this.formSearch.get(`/refcon/contrareferencias/buscar/cuenta?NroCuenta=${this.formSearch.NumeroCuenta}`)
                this.fillForm(data.data)
                this.buscarReferencia(this.form.IdCuenta)
                // let item = data.data
                // item.FechaRegistro = item.FechaRegistro? this.$moment(item.FechaRegistro).format('YYYY-MM-DD\THH:mm'): null
                // this.form.fill(item)
                // this.buscarReferencia(item.IdCuenta)
            } catch (error) {
                if(error.response?.status === 422) {
                    const errors = error.response.data.errors.NroCuenta
                    const lis = errors.reduce((acc, item) => acc + `<li>${item}</li>`, '')
                    this.$toast('error', `<ul>${lis}</ul>`)
                }else {
                    console.error(error.message)
                    this.$toast('error', 'Ocurrió un error al buscar la cuenta.')
                }
            } finally {
                this.searching = false
            }
        },

        async buscarReferencia(NroCuenta) {
            try {
                this.searchingReferencia = true
                const {data} = await this.formSearch.get(`/refcon/contrareferencias/buscar/referencia?NroCuenta=${NroCuenta}`)
                const referencias = data.data

                console.log('referencias', referencias)

                if(referencias.length==0) {
                    this.$toast('error', 'No se encontró registros de referencias.')
                    return;
                } else if(referencias.length==1) {
                    const referencia = referencias[0]
                    const estado = referencia.estado

                    if(estado=='PACIENTE RECIBIDO'){
                        this.form.IdReferencia = referencia.idReferencia
                        this.form.NroReferencia = referencia.numeroReferencia

                        this.form.IdEstabDestino = referencia.codigoEstablecimientoOrigen
                        this.form.DescEstabDestino = referencia.descEstablecimientoOrigen

                        this.form.IdServicioDestino = referencia.upsOrigen
                        this.form.DescServicioDestino = referencia.descUpsOrigen
                    }else {
                        this.$toast('warning', `El estado <b>${estado}</b> no permite contrareferir`)
                    }
                }else {
                    this.$toast('warning', 'Se encontró más de una referencia.')

                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al buscar la referencia.')
            } finally {
                this.searchingReferencia = false
            }
        },

        async open({action, item=null}) {
            this.dialog = true
            this.action = action
            this.tab = 'datos'

            if(!this.loadedMeta) await this.getMeta()

            if(action==='create'){
                this.form.IdEstabOrigen = this.IdEstablecimiento
                this.form.FechaRegistro = this.$moment().format('YYYY-MM-DD HH:mm')
            }else {
                this.loading = true
                const {data} = await axios.get(`${this.apiResource}/${item.IdSolicitud}`)
                this.loading = false
                this.fillForm(data.data)
            }
        },

        fillForm(data) {
            const itemTmp = data
            itemTmp.FechaRegistro = itemTmp.FechaRegistro? this.$moment(itemTmp.FechaRegistro).format('YYYY-MM-DD\THH:mm'): null
            this.form.fill(itemTmp)
            this.formSearch.NumeroCuenta = this.form.IdCuenta
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.formSearch.clear()
            this.formSearch.reset()
            this.formSearch.NumeroCuenta = null
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaReferenciaForm',
                }
                const {data} = await this.form.get('/refcon/common', {params})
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
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdSolicitud}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Referencia registrada!')
                    this.$emit('submited', { action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Referencia actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Referencia eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data() })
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
