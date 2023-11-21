<template>
    <v-dialog v-model="dialog" width="1200" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}

                <span class="ml-3">
                    CUENTA: {{form.IdAtencion}}
                </span>
                <span class="error--text text-caption ml-3 font-weight-bold"
                    v-if="form.errors.has('IdAtencion')"
                >
                    {{ form.errors.get('IdAtencion') }}
                </span>

                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" md="4">
                        <v-row>
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    label="Número de Formato FUA"
                                    :value="_nroFormatoDisa"
                                    hide-details="auto"
                                    :error="form.errors.has('NroFormato')"
                                    :error-messages="form.errors.get('NroFormato')"
                                    readonly
                                ></v-text-field>
                            </v-col>
                            <v-col cols="12">
                                <v-select dense outlined
                                    :items="meta.mServicios"
                                    :label="`Cod. Prestacion (SIS) ${form.CodigoPrestacion||''}`"
                                    v-model="form.CodigoPrestacion"
                                    hide-details="auto"
                                    :error="form.errors.has('CodigoPrestacion')"
                                    :error-messages="form.errors.get('CodigoPrestacion')"
                                ></v-select>
                            </v-col>
                        </v-row>
                    </v-col>
                    <v-col cols="12" md="8">
                        <v-row>
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    label="Colegio"
                                    v-model="form.IE"
                                    hide-details="auto"
                                    :error="form.errors.has('CodigoIE')"
                                    :error-messages="form.errors.get('CodigoIE')"
                                    readonly
                                >
                                    <template #append>
                                        <BuscadorIE @click:row="handleBuscadorIE"/>
                                    </template>
                                </v-text-field>
                            </v-col>

                            <v-col cols="12" sm="3">
                                <v-select dense outlined clearable
                                    :items="meta.IENiveles"
                                    label="Nivel"
                                    v-model="form.IdNivelIE"
                                    hide-details="auto"
                                    :error="form.errors.has('IdNivelIE')"
                                    :error-messages="form.errors.get('IdNivelIE')"
                                    @change="(e) => {
                                        form.IdGradoIE = null
                                    }"
                                ></v-select>
                            </v-col>
                            <v-col cols="12" sm="3">
                                <v-select dense outlined clearable
                                    :items="meta.IEGrados"
                                    label="Grado"
                                    v-model="form.IdGradoIE"
                                    hide-details="auto"
                                    :error="form.errors.has('IdGradoIE')"
                                    :error-messages="form.errors.get('IdGradoIE')"
                                ></v-select>
                            </v-col>
                            <v-col cols="12" sm="3">
                                <v-text-field dense outlined
                                    label="Seccion"
                                    v-model="form.SeccionIE"
                                    hide-details="auto"
                                    :error="form.errors.has('SeccionIE')"
                                    :error-messages="form.errors.get('SeccionIE')"
                                ></v-text-field>
                            </v-col>
                            <v-col cols="12" sm="3">
                                <v-select dense outlined clearable
                                    :items="meta.IETurnos"
                                    label="Turno"
                                    v-model="form.IdTurnoIE"
                                    hide-details="auto"
                                    :error="form.errors.has('IdTurnoIE')"
                                    :error-messages="form.errors.get('IdTurnoIE')"
                                ></v-select>
                            </v-col>
                        </v-row>
                    </v-col>

                    <!-- tabs -->
                    <v-col cols="12">
                        <v-tabs
                            v-model="tab"
                            background-color="primary"
                            dark
                        >
                            <v-tab>
                                CABECERA
                            </v-tab>
                            <v-tab>
                                A.PREVENTIVAS
                                <v-icon color="yellow" v-if="hasErrorSmis">mdi-alert-circle</v-icon>
                            </v-tab>
                            <v-tab>
                                DIAGNÓSTICOS
                                <v-icon color="yellow" v-if="hasErrorDiagnosticos">mdi-alert-circle</v-icon>
                            </v-tab>
                            <v-tab>
                                FARMACIA
                                <v-icon color="yellow" v-if="hasErrorMedicamentos || hasErrorInsumos">mdi-alert-circle</v-icon>
                            </v-tab>
                            <v-tab>
                                PROCEDIMIENTOS
                                <v-icon color="yellow" v-if="hasErrorProcedimientos">mdi-alert-circle</v-icon>
                            </v-tab>
                        </v-tabs>

                        <v-tabs-items v-model="tab">
                            <v-tab-item>
                                <FuaCabecera ref="FuaCabecera"
                                    :form="form"
                                    :meta="meta"
                                />
                            </v-tab-item>
                            <v-tab-item>
                                <v-row class="ma-1">
                                    <v-col cols="12">
                                        <FuaServiciosPreventivos :form="form" />
                                    </v-col>
                                    <v-col cols="12">
                                        <FuaVacunas :form="form" />
                                    </v-col>
                                </v-row>
                            </v-tab-item>
                            <v-tab-item>
                                <FuaDiagnosticos
                                    :items="form.Diagnosticos"
                                    :form="form"
                                />
                            </v-tab-item>
                            <v-tab-item>
                                <FuaMedicamentos
                                    :items="form.Medicamentos"
                                    :diagnosticos="form.Diagnosticos"
                                    :form="form"
                                    form-key="Medicamentos"
                                />

                                <FuaInsumos
                                    :items="form.Insumos"
                                    :diagnosticos="form.Diagnosticos"
                                    :form="form"
                                    form-key="Insumos"
                                />
                            </v-tab-item>
                            <v-tab-item>
                                <FuaProcedimientos
                                    :items="form.Procedimientos"
                                    :diagnosticos="form.Diagnosticos"
                                    :form="form"
                                    form-key="Procedimientos"
                                />
                            </v-tab-item>
                        </v-tabs-items>

                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-btn color="orange" dark
                    @click="onPrint()"
                    v-if="form.IdFua"
                >Imprimir</v-btn>
                <v-spacer></v-spacer>
                <v-btn color="error"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action === 'delete'"
                    :disabled="loading"
                >Eliminar</v-btn>
                <v-btn color="success"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action === 'edit'"
                    :disabled="loading"
                >Actualizar</v-btn>
                <v-btn color="primary"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action === 'create'"
                    :disabled="loading"
                >Guardar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import FuaCabecera from './FuaCabecera.vue'
import FuaDiagnosticos from './FuaDiagnosticos.vue'
import FuaMedicamentos from './FuaMedicamentos.vue'
import FuaProcedimientos from './FuaProcedimientos.vue'
import FuaInsumos from './FuaInsumos.vue'
import FuaVacunas from './FuaVacunas.vue'
import FuaServiciosPreventivos from './FuaServiciosPreventivos.vue'

export default {
    props: {
        readMode: { type: Boolean, default: false },
        Diagnosticos: { type: Array, default: () => [] },
    },

    components: {
        FuaCabecera,
        FuaDiagnosticos,
        FuaMedicamentos,
        FuaInsumos,
        FuaProcedimientos,
        FuaVacunas,
        FuaServiciosPreventivos,
    },

    data() {
        return {
            tab: 0,
            icon: 'mdi-table',
            title: 'FUA',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/sis/fuas',

            filtro: new Form({
                TipoTerapia: null,
                Terapia: null,
            }),

            form: new Form({
                IdFua: null,
                IdEstado: null,
                FuaDisa: null,
                Lote: null,
                Correlativo: null,

                IpressRenaes: null,
                IpressNombre: null,

                Diagnosticos: [],
                Medicamentos: [],
                Insumos: [],
                Procedimientos: [],

                // Colegio
                IE: null,
                CodigoIE: null,
                IdNivelIE: null,
                IdGradoIE: null,
                SeccionIE: null,
                IdTurnoIE: null,

                // Personal que atiende
                PersonalAtiende: null,
                CodigoOfertaFlexible: null,
                IdLugarAtencion: null,
                IdTipoAtencion: null,
                OrigenRefRenaes: null,
                OrigenRefNumero: null,
                OrigenRef: null,

                // Datos del asegurado/Usuario
                IdTipoDocumento: null,
                NumeroDocumento: null,
                NumeroHistoria: null,
                ApellidoPaterno: null,
                ApellidoMaterno: null,
                PrimerNombre: null,
                OtrosNombres: null,
                IdSexo: null,
                IdEtnia: null,
                IdEdad: null,
                Edad: null,
                IdCondicionMaterna: null,
                FechaParto: null,
                FechaNacimiento: null,
                FechaFallecimiento: null,

                AfiliacionDisa: null,
                AfiliacionTipoFormato: null,
                AfiliacionNroFormato: null,
                IdSiasis: null,

                // Datos de la atencion
                IdAtencion: null,
                IdCuenta: null,
                FechaAtencion: null,
                CodigoUps: null,
                CodigoAutorizacion: null,
                NroFuaVincular: null,

                // Concepto Prestacional
                IdModalidadAtencion: null,
                CpAutorizacion: null,
                CpMonto: null,
                CodigoPrestacion: null,

                // Hospitalizacion
                FechaIngresoHos: null,
                FechaAltaHos: null,
                FechaCorteAdmin: null,

                // Salida
                IdDestinoAsegurado: null,
                DestinoRefRenaes: null,
                DestinoRefNumero: null,
                DestinoRef: null,


                Responsable: {
                    IdEmpleado: null,
                    IdTipoDocumento: null,
                    NumeroDocumento: null,
                    IdTipoPersonal: null,
                    IdEspecialidad: null,
                    EsEgresado: null,
                    Colegiatura: null,
                    Rne: null,
                    ApellidosNombres: null,
                },

                Smis: {
                    
                },
            }),

            meta: {
                IENiveles: [],
                IEGrados: [],
                IETurnos: [],
                personalAtencionOptions: [],
                lugaresAtencion: [],
                tiposAtencion: [],
                sexos: [],
                etnias: [],
                tiposDocumentos: [],
                condicionesMaterna: [],
                ups: [],
                modalidadesAtencion: [],
                destinosAsegurado: [],
                mServicios: [],

                tiposPersonal: [],
                especialidades: [],
            },
            loadingMeta: false,
            loadedMeda: false,

            action: 'create',
        }
    },

    computed: {
        _nroFormatoDisa() {
            if(this.action!=='create'){
                return `${this.form.FuaDisa}-${this.form.Lote}-${this.form.Correlativo}`
            }else {
                return 'AUTO'
            }
        },
        hasErrorSmis() {
            return Object.keys(this.form.errors.all()).some(key => {
                return key.includes('Smis')
            })
        },

        hasErrorDiagnosticos() {
            return Object.keys(this.form.errors.all()).some(key => {
                return key.includes('Diagnosticos')
            })
        },

        hasErrorProcedimientos() {
            return Object.keys(this.form.errors.all()).some(key => {
                return key.includes('Procedimientos')
            })
        },

        hasErrorMedicamentos() {
            return Object.keys(this.form.errors.all()).some(key => {
                return key.includes('Medicamentos')
            })
        },

        hasErrorInsumos() {
            return Object.keys(this.form.errors.all()).some(key => {
                return key.includes('Insumos')
            })
        }
    },

    methods: {
        handleBuscadorIE(data) {
            // console.log('handleBuscadorIE', data)
            this.form.CodigoIE = data.Codigo
            this.form.IE = `${data.Codigo} - ${data.Nombre}`
        },

        async open({action, item, payload}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action=action
            this.tab = 0

            if(!this.loadedMeta) this.getMeta()

            if(action=='create'){
                if(item) {
                    this.buildItem(item.IdAtencion)
                }
            }else {
                this.getItem(item.IdFua)
            }
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.item = null
            this.index = null
            this.dialog = false
        },

         async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaFuaAtencionForm',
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

        async buildItem(IdAtencion){
            try {
                this.loading = true
                const params = {
                    IdAtencion
                }
                const {data} = await this.form.get(`/sis/fuas/build/data`, {params})
                this.fillItem(data.data)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los datos de la atencion')
            } finally {
                this.loading = false
            }
        },

        async getItem(IdFua) {
            try {
                this.loading = true
                const {data} = await axios.get(`${this.apiResource}/${IdFua}`)
                this.fillItem(data.data)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los datos de la atencion')
            } finally {
                this.loading = false
            }
        },

        fillItem(data){
            data.FechaNacimiento = this.$moment(data.FechaNacimiento).format('YYYY-MM-DD')
            data.FechaAtencion = this.$moment(data.FechaAtencion).format('YYYY-MM-DDTHH:mm')
            data.FechaParto = data.FechaParto? this.$moment(data.FechaParto).format('YYYY-MM-DD'): null
            data.FechaCorteAdmin = data.FechaCorteAdmin? this.$moment(data.FechaCorteAdmin).format('YYYY-MM-DD'): null
            data.FechaFallecimiento = data.FechaFallecimiento? this.$moment(data.FechaFallecimiento).format('YYYY-MM-DD'): null
            this.form.fill(data)
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdFua}`
                const { data } = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'FUA Generado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'FUA Actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'FUA Eliminado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }
                this.close()
            } catch (error) {

                if(this.form.errors.has('NoTieneConsumos'))  this.$toast('error', 'No tiene consumos registrados (Medicamentos, Insumos, Procedimientos)');

                if(error.response && error.response.status == 422){
                    if(this.form.errors.has('autogenerado'))  this.$toast('error', this.form.errors.get('autogenerado'))
                }else {
                    this.$toast('error', error.message)
                }
            } finally {
                this.saving = false
            }
        },


        onPrint() {
            window.open(`/sis/fuas/${this.form.IdFua}/pdf`, '_blank')
        }
    }
}
</script>

<style scoped>
    .text-center >>> input {
        text-align: center
    }
</style>
