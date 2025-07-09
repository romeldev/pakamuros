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
                                label="N° Solicitud"
                                v-model="form.IdSolicitud"
                                hide-details="auto"
                                :error="form.errors.has(`IdSolicitud`)"
                                :error-messages="form.errors.get(`IdSolicitud`)"
                                append-icon="mdi-magnify"
                                :loading="searching"
                                :disabled="searching || form.IdAtencion!=null"
                                @keyup.enter="buscarSolicitud()"
                                :clearable="clearable"
                                :readonly="readonly"
                                maxlength="8"
                            >
                                <template #append>
                                    <v-icon @click="buscarSolicitud()" v-if="!form.IdAtencion" :disabled="action!=='create'">mdi-magnify</v-icon>
                                    <v-icon @click="resetForm()" v-if="form.IdAtencion && action=='create'" color="error">mdi-close</v-icon>
                                </template>
                            </v-text-field>
                        </div>

                        <v-spacer></v-spacer>
                        <v-chip
                            v-if="form.IdFuenteFinanciamiento && !form.Pagado"
                            class="ma-2 pulsing-chip"
                            color="orange"
                            outlined
                            >
                            Solicitud sin pago
                        </v-chip>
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
                    </v-tab>
                </v-tabs>

            </v-card-title>

            <v-card-text class="pa-0">
                <v-tabs-items v-model="tab">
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
                                <Procedimientos :form="form" :clearable="clearable" :readonly="readonly" />
                            </v-col>
                        </v-row>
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
import Datos from './Datos.vue'
import Diagnosticos from './Diagnosticos.vue'
import Procedimientos from './Procedimientos.vue'

import { mapState } from 'vuex'
export default {
    components: {
        Datos,
        Diagnosticos,
        Procedimientos,

    },

    data() {
        return {
            tab: 'tab-datos',
            icon: 'mdi-clipboard-file-outline',
            title: 'Generar Orden',
            apiResource: '/procedimiento/ordenes',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdOrden: null,

                IdAtencion: null,
                IdSolicitud: null,
                IdReceta: null,
                IdTipoServicio: null,

                IdFuenteFinanciamiento: null,
                FuenteFinanciamiento: null,

                IdPaciente: null,
                NroDocumento: null,
                ApellidoMaterno: null,
                ApellidoPaterno: null,
                Nombres: null,

                IdServicioSolicita: null,
                IdMedicoSolicita: null,
                ServicioSolicita: null,
                MedicoSolicita: null,
                IdEvolucion: null,

                Diagnosticos: [],

                Procedimientos: [],

                Pagado: false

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
                //{ text: 'Paciente', value: 'paciente' },
                { text: 'Datos', value: 'datos' },
                { text: 'Diagnostico/Procedimiento', value: 'diagnostico-tratamiento' },
            ],

            searching: null,

            searchingReferencia: null,

            deleting: false,
            sending: false,
        }
    },

    mounted() {
    },

    computed: {
        ...mapState({
            CodigoEstablecimiento: state => state.system.config.CodigoEstablecimiento,
            IdEstablecimiento: state => state.system.config.IdEstablecimiento,
        }),

        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },
    },

    methods: {
        hasErrors(tab) {

            if(tab=='diagnostico-tratamiento') {
                const errors = this.form.errors.all()
                const hasAnyErrorDiagnosticos = Object.keys(errors).some( prop => prop.startsWith('Diagnosticos') )
                const hasAnyErrorTratamientos = Object.keys(errors).some( prop => prop.startsWith('Tratamientos') )
                return hasAnyErrorDiagnosticos || hasAnyErrorTratamientos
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

        async buscarSolicitud() {
            try {
                this.searching = true
                const {data} = await axios.get(`/procedimiento/buscar/solicitud?IdSolicitud=${this.form.IdSolicitud}`)
                this.form.fill(data.data)
            } catch (error) {
                if(error.response?.status === 422) {
                    const errors = error.response.data.errors.IdSolicitud
                    const lis = errors.reduce((acc, item) => acc + `<li>${item}</li>`, '')
                    this.$toast('error', `<ul>${lis}</ul>`)
                }else {
                    console.error(error.message)
                    this.$toast('error', 'Ocurrió un error al buscar solicitud')
                }
            } finally {
                this.searching = false
            }
        },


        async open({action='create', item=null} = {}) {
            this.dialog = true
            this.action = action
            this.tab = 'datos'

            //if(!this.loadedMeta) await this.getMeta()
            /*
            if(action==='create'){
                this.form.FechaRegistro = this.$moment().format('YYYY-MM-DD HH:mm')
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
            }*/
        },

        /*fillForm(data) {
            const itemTmp = data
            itemTmp.FechaRegistro = itemTmp.FechaRegistro? this.$moment(itemTmp.FechaRegistro).format('YYYY-MM-DD\THH:mm'): null


            itemTmp.Cita.FechaVenceSeguro = itemTmp.Cita.FechaVenceSeguro? this.$moment(itemTmp.Cita.FechaVenceSeguro).format('YYYY-MM-DD'): null


            this.form.fill(itemTmp)
        },*/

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
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdOrden}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Orden registrada!')
                    this.$emit('submited', { action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Orden actualizada!')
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

    },

}
</script>
<style scoped>
    a, a:hover, a:focus, a:active {
        text-decoration: none;
    }

    .pulsing-chip {
        animation: pulse 1.5s ease-in-out infinite;
    }

    @keyframes pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.04);
    }
    }
</style>


