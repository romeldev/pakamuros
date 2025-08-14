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
                        <v-icon color="refcon" left>{{ icon }}</v-icon>
                        {{  title  }}
                        <div style="width: 180px" class="ml-3">
                            <v-text-field outlined dense rounded
                                label="N° Cuenta"
                                v-model="form.IdCuenta"
                                hide-details="auto"
                                :error="form.errors.has(`IdCuenta`)"
                                :error-messages="form.errors.get(`IdCuenta`)"
                                append-icon="mdi-magnify"
                                :loading="searching"
                                :disabled="searching || form.IdAtencion!=null"
                                @keyup.enter="form.IdSolicitud? null: buscarCuenta()"
                                :clearable="clearable"
                                :readonly="readonly"
                                maxlength="8"
                            >
                                <template #append>
                                    <v-icon @click="buscarCuenta()" v-if="!form.IdAtencion" :disabled="action!=='create'">mdi-magnify</v-icon>
                                    <v-icon @click="resetForm()" v-if="form.IdAtencion && action=='create'" color="error">mdi-close</v-icon>
                                </template>
                            </v-text-field>
                        </div>

                        <v-chip v-if="form.IdSolicitud && form.Estado" class="ml-3" :color="form.Estado.Color" dark>
                            {{ form.Estado.Descripcion }}
                        </v-chip>

                        <v-spacer></v-spacer>
                        <v-btn @click="close()" dark fab x-small color="error">
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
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
                        <Paciente :meta="meta" :form="form" :clearable="clearable" :readonly="readonly" class="ma-5"/>
                    </v-tab-item>
                    <v-tab-item value="datos">
                        <Datos
                            :meta="meta"
                            :form="form"
                            class="ma-5"
                            :clearable="clearable"
                            :readonly="readonly"
                        />
                    </v-tab-item>
                    <v-tab-item value="diagnostico-tratamiento">
                        <v-row class="ma-2">
                            <v-col cols="12">
                                <Diagnosticos :form="form" :meta="meta" :clearable="clearable" :readonly="readonly" />

                                <span class="text-caption ml-2 red--text"
                                    v-if="form.errors.has('Diagnosticos')"
                                    v-html="form.errors.get('Diagnosticos')"
                                ></span>
                            </v-col>
                            <v-col cols="12">
                                <Tratamientos :form="form" :unidadesTiempo="meta.unidadesTiempo" :clearable="clearable" :readonly="readonly" />
                            </v-col>
                        </v-row>
                    </v-tab-item>
                    <v-tab-item value="anexos">
                        anexos...
                    </v-tab-item>
                    <v-tab-item value="recomendaciones">
                        <Recomendaciones :form="form" class="ma-5" :clearable="clearable" :readonly="readonly"/>
                    </v-tab-item>
                    <v-tab-item value="notas-obs">
                        <NotasObs :form="form" class="ma-5" :clearable="clearable" :readonly="readonly"/>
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

                <!--v-btn class="orange" dark
                    v-if="this.form.IdSolicitud && !form.Enviado && action=='edit'"
                    @click="onSend(form.IdSolicitud)"
                    :loading="sending"
                >
                    <v-icon left>mdi-send</v-icon>
                    Enviar
                </v-btn-->

                <v-btn color="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Guardar
                </v-btn>
                <v-btn color="success"
                    v-if="action=='edit' && form.IdSolicitud"
                    @click="onSubmit()"
                    :loading="saving"
                    :disabled="(saving || sending) || !!form.Enviado"
                >
                    Actualizar
                </v-btn>
                <v-btn color="error"
                    v-if="action=='delete' && form.IdSolicitud"
                    @click="onDelete(form.IdSolicitud)"
                    :loading="deleting"
                >
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>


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
            icon: 'mdi-file-document',
            title: 'CONTRAREFERENCIA',
            apiResource: '/refcon/contrareferencias',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdAtencion: null,
                IdCuenta: null,
                IdSolicitud: null,
                CodigoTipoRegistro: "4", // SIHCE Externos
                CodigoTipoAtencion: "C", // Contrareferencia
                CodigoTipoEnvio: "C",    // Contrareferencia
                FechaRegistro: null,
                CodigoIpressOrigen: null,
                CodigoUpssOrigen: null,
                CodigoCondicion: null,
                CodigoMotivo: null,
                CodigoCalificacion: null,
                CalificacionDescripcion: null,
                Recomendaciones: null,
                NotasObs: null,

                IdReferenciaOrigen: null,
                NroReferenciaOrigen: null,
                CodigoIpressDestino: null,
                CodigoUpssDestino: null,
                CodigoEspecialidad: null,

                // memory
                IpressDestinoDescripcion: null,
                UpssDestinoDescripcion: null,
                UpssOrigenDescripcion: null,

                Responsable: {
                    IdEmpleado: null,
                    ApellidoMaterno: null,
                    ApellidoPaterno: null,
                    DescColegio: null,
                    FechaNacimiento: null,
                    CodigoColegio: null,
                    CodigoProfesion: null,
                    CodigoSexo: null,
                    CodigoDocumento: "1", // DNI
                    Nombres: null,
                    NroDocumento: null,
                },

                Paciente: {
                    IdPaciente: null,
                    CodigoDocumento: "1", // DNI
                    NroDocumento: null,
                    NroHistoria: null,
                    ApellidoMaterno: null,
                    ApellidoPaterno: null,
                    Nombres: null,
                    CodigoSexo: null,
                    FechaNacimiento: null,
                    Direccion: null,
                    UbigeoActual: null,
                    UbigeoReniec: null,
                    Celular: null,

                    UbigeoActualDescripcion: null,
                    UbigeoReniecDescripcion: null,
                },

                Cita: {
                    IdSiaSis: null,
                    CodigoFinanciador: null,    //id_financiador
                    CodigoSeguro: null,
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
                financiadores: [],
                seguros: [],
                documentos: [],
                especialidades: [],
                motivos: [],
                calificaciones: [],
                condiciones: [],
                transportes: [],
                sexos: [],
                tiposRegistro: [],
                unidades: [],
                tiposDx: [],
                colegios: [],
                profesiones: [],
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

            deleting: false,
            sending: false,
        }
    },

    mounted() {
        // this.open({action: 'create'})

        console.warn(this._miCodigoIpresSusalud)
    },

    computed: {
        ...mapState({
            CodigoEstablecimiento: state => state.system.config.CodigoEstablecimiento,
            IdEstablecimiento: state => state.system.config.IdEstablecimiento,
        }),

        _miCodigoIpresSusalud() {
            return this.CodigoEstablecimiento? this.CodigoEstablecimiento.padStart(8, '0'): null
        },
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },
    },

    methods: {
        hasErrors(tab) {


            if(tab=='paciente') {
                const errors = this.form.errors
                let props = Object.keys(this.form.Paciente).map( prop => `Paciente.${prop}`)
                props.push('Paciente')
                const hasAnyError = props.some( prop => errors.has(prop) )
                return hasAnyError
            }

            if(tab=='diagnostico-tratamiento') {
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
        },

        async buscarCuenta() {
            try {
                this.searching = true
                const {data} = await axios.get(`/refcon/contrareferencias/buscar/cuenta?NroCuenta=${this.form.IdCuenta}`)
                this.fillForm(data.data)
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


                if(referencias.length==0) {
                    this.$toast('error', 'No se encontró registros de referencias.')
                    return;
                } else if(referencias.length==1) {
                    const referencia = referencias[0]
                    console.log(referencia);
                    const estado = referencia.Estado.Descripcion

                    if(estado=='RECIBIDO'){
                        this.form.IdReferencia = referencia.IdReferencia
                        this.form.NroReferencia = referencia.NumeroReferencia

                        this.form.IdEstabDestino = referencia.EstabOrigen.IdEstablecimiento
                        this.form.DescEstabDestino = referencia.EstabOrigen.Nombre

                        this.form.IdServicioDestino = referencia.Codigo
                        this.form.DescServicioDestino = referencia.Descripcion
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
                this.form.FechaRegistro = this.$moment().format('YYYY-MM-DD HH:mm')
                this.form.CodigoIpressOrigen = this._miCodigoIpresSusalud
                if(item?.IdCuenta) {
                    this.form.IdAtencion = item.IdAtencion
                    this.form.IdCuenta = item.IdCuenta
                    this.buscarCuenta()
                }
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


            itemTmp.Cita.FechaVenceSeguro = itemTmp.Cita.FechaVenceSeguro? this.$moment(itemTmp.Cita.FechaVenceSeguro).format('YYYY-MM-DD'): null


            this.form.fill(itemTmp)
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
                    this.$toast('success', 'Contrareferencia registrada!')
                    this.$emit('submited', { action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Contrareferencia actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data })
                }
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async onDelete(id) {
            var deleted = false;
            try {
                this.deleting = true
                this.form.clear()
                const {data} = await axios.delete(`${this.apiResource}/${id}`)
                this.$toast('info', 'Contrareferencia eliminada!')
                this.$emit('submited', { action: 'delete', item: { IdSolicitud:  id } })
                this.close();
                deleted = true;
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.deleting = false
                return deleted;
            }
        },

        async onSend(id) {
            try {
                this.sending = true
                this.form.clear()
                const {data} = await axios.post(`${this.apiResource}/${id}/send`)
                const envio = data.send
                if(data.contrareferencia.IsSent) {
                    this.$toast('success', 'Contrareferencia enviada!')
                }else {
                    const error = this.getErrors(envio.data ?? 'Ocurrio un error en el envío de la contrareferencia!')
                    this.$toast('warning', envio.message+'<br>'+error)
                    //this.$toast('warning', 'Ocurrio en el envio de la contrareferencia!')
                }

                this.$emit('submited', { action: 'send', item: data.contrareferencia })
                this.close();
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.deleting = false
                this.sending = false
            }
        },

        async onSign(id) {
            const originUrl = window.location.origin
            const config = {
                onSignature: true, // Abre el formulario y se ejecuta la firma directamente
                token: {
                    meta: {
                        docs: [
                            { TipoReporte: 'CONTRAREFERENCIA', IdReporte: id, Source: `${originUrl}/reporte/hoja-contrareferencia/${id}` },
                        ]
                    },
                    param: {
                        // oneByOne: true, // true: Firmar un documento a la vez (cuando hay varios documentos)
                        certificationSignature: true, // Unico firmante
                        // para especificar la posicion de la firma visiblePosition debe ser false
                        visiblePosition : true,
                        positionx: 20,
                        positiony: 800,
                        // stampWordWrap: 60,
                        signatureStyle: 2,
                    }
                }
            }

            this.$refs.FirmaDigital.open(config)
        },

        getErrors(data){
            if(Array.isArray(data) &&
                data.every(e => typeof e === 'object' && e !== null)){
                    const items = data.map(e => `<li>${e.error}</li>`).join('')
                    return `<ul>${items}</ul>`
            }
            return data
        }


    },

}
</script>


