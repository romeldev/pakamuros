<template>
    <v-dialog v-model="dialog" width="1200" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }} - CUENTA: {{ form.IdCuentas }}

                <span class="ml-2 orange--text" v-if="form.Manual">
                    <v-icon color="orange">mdi-file-document-outline</v-icon>
                    Formato manual
                </span>

                <span class="error--text text-caption ml-2 font-weight-bold"
                    v-if="form.errors.has('IdAtencion')"
                >
                    {{ form.errors.get('IdAtencion') }}
                </span>

                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <FuaError
                    :errors="form.Error?.errores || []"
                    class="mb-5"
                />
                <v-row>
                    <!-- <v-col cols="12" md="4"> -->
                    <v-col cols="12">
                        <v-row>
                            <v-col cols="12" sm="3" md="3">
                                <v-text-field dense outlined
                                    label="Número"
                                    :value="_nroFormatoDisa"
                                    hide-details="auto"
                                    :error="form.errors.has('NroFormato')"
                                    :error-messages="form.errors.get('NroFormato')"
                                    readonly
                                ></v-text-field>
                            </v-col>
                            <v-col cols="12" sm="5" md="6">
                                <v-select dense outlined
                                    :items="_codigosPrestacionales"
                                    label="Cod. Prestación"
                                    v-model="form.CodigoPrestacion"
                                    hide-details="auto"
                                    :error="form.errors.has('CodigoPrestacion')"
                                    :error-messages="form.errors.get('CodigoPrestacion')"
                                    :loading="loadingCodigosPrestacionales"
                                    :readonly="readonly"
                                    @change="form.ServiciosAdicionales = []"
                                ></v-select>
                            </v-col>

                            <v-col cols="12" sm="4" md="3">
                                <v-select dense outlined
                                    :items="_estadosFua"
                                    label="Estado"
                                    v-model="form.IdEstado"
                                    hide-details="auto"
                                    :error="form.errors.has('IdEstado')"
                                    :error-messages="form.errors.get('IdEstado')"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                >
                                    <template #prepend v-if="form.IdFua && form.IdEstado==5">
                                        <v-icon @click="openFuaObservaciones()" :color="form.Observaciones.length? 'warning': null">mdi-alert</v-icon>
                                    </template>

                                    <template v-slot:selection="{ item  }">
                                        <v-chip :color="item.Color" small dark>
                                            {{ item.text }}
                                        </v-chip>
                                    </template>
                                </v-select>
                            </v-col>
                            <v-col cols="12" sm="5" md="6" v-if="_codigosPrestacionalesPreventivos.length > 0">
                                <v-select dense outlined multiple
                                    item-text="text"
                                    item-value="value"
                                    :items="_codigosPrestacionalesPreventivos"
                                    label="Cod. Prestación Preventivo"
                                    v-model="form.ServiciosAdicionales"
                                    hide-details="auto"
                                    :error="form.errors.has('ServiciosAdicionales')"
                                    :error-messages="form.errors.get('ServiciosAdicionales')"
                                    :readonly="readonly"
                                >
                                <template v-slot:selection="{ item, index }">
                                    <span>{{ item.value }}<span v-if="index !== form.ServiciosAdicionales.length - 1">, </span></span>
                                    <!--span v-if="index === 0">{{ item.value }}</span>
                                    <span v-if="index === 1">, {{ item.value }}</span>
                                    <span v-if="index === 2">, ...</span-->
                                </template>
                            </v-select>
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
                                <v-icon left color="error" v-if="errorAtencion">mdi-file-document-remove</v-icon>
                                <v-icon left v-else>mdi-file-outline</v-icon>
                                CABECERA
                            </v-tab>
                            <v-tab>
                                <v-icon left color="error" v-if="hasErrorDetalles('Diagnosticos')">mdi-alert-circle</v-icon>
                                <v-icon left v-else>mdi-file-outline</v-icon>
                                DIAGNÓSTICOS
                            </v-tab>
                            <v-tab>
                                <v-icon left color="error" v-if="hasErrorDetalles('Medicamentos') || hasErrorDetalles('Insumos')">mdi-file-document-remove</v-icon>
                                <v-icon left v-else>mdi-file-outline</v-icon>
                                FARMACIA
                            </v-tab>
                            <v-tab>
                                <v-icon left color="error" v-if="hasErrorDetalles('Procedimientos')">mdi-file-document-remove</v-icon>
                                <v-icon left v-else>mdi-file-outline</v-icon>
                                PROCEDIMIENTOS
                            </v-tab>
                            <v-tab>
                                <v-icon left color="error" v-if="hasErrorDetalles('Smis')">mdi-file-document-remove</v-icon>
                                <v-icon left v-else>mdi-file-outline</v-icon>
                                PREVENTIVOS
                            </v-tab>
                            <v-tab>
                                <v-icon left color="error" v-if="errorObservacion">mdi-file-document-remove</v-icon>
                                <v-icon left v-else>mdi-file-outline</v-icon>
                                OBSERVACIÓN
                            </v-tab>
                        </v-tabs>

                        <v-tabs-items v-model="tab">
                            <v-tab-item>
                                <FuaCabecera ref="FuaCabecera"
                                    :form="form"
                                    :meta="meta"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                />
                            </v-tab-item>
                            <!-- <v-tab-item>
                                <v-row class="ma-1">
                                    <v-col cols="12">
                                        <FuaServiciosPreventivos :form="form" />
                                    </v-col>
                                    <v-col cols="12">
                                        <FuaVacunas :form="form" />
                                    </v-col>
                                </v-row>
                            </v-tab-item> -->
                            <v-tab-item>
                                <FuaDiagnosticos
                                    :items="form.Diagnosticos"
                                    :form="form"
                                    form-key="Diagnosticos"
                                    :readonly="readonly"
                                />
                            </v-tab-item>
                            <v-tab-item>
                                <FuaMedicamentos
                                    :items="form.Medicamentos"
                                    :diagnosticos="form.Diagnosticos"
                                    :form="form"
                                    form-key="Medicamentos"
                                    :readonly="readonly"
                                />

                                <FuaInsumos class="mt-3"
                                    :items="form.Insumos"
                                    :diagnosticos="form.Diagnosticos"
                                    :form="form"
                                    form-key="Insumos"
                                    :readonly="readonly"
                                />
                            </v-tab-item>
                            <v-tab-item>
                                <FuaProcedimientos
                                    :items="form.Procedimientos"
                                    :diagnosticos="form.Diagnosticos"
                                    :form="form"
                                    form-key="Procedimientos"
                                    :readonly="readonly"
                                />
                            </v-tab-item>
                            <v-tab-item>
                                <FuaSmis
                                    :items="form.Smis"
                                    :form="form"
                                    form-key="Smis"
                                    :readonly="readonly"
                                />
                            </v-tab-item>
                            <v-tab-item>
                                <FuaObservacion
                                    :form="form"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                />
                            </v-tab-item>
                        </v-tabs-items>

                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-btn color="primary" dark
                    @click="onPrint()"
                    v-if="form.IdFua"
                    title="Imprimir"
                >
                    <v-icon>mdi-printer</v-icon>
                </v-btn>
                <v-btn color="externa" dark
                    @click="esOrdenProcedimiento ? goInforme() : goHistoria()"
                    v-if="form.IdCuentas.length"
                    :title="esOrdenProcedimiento ? 'INFORME' : 'HISTORIA'"
                >
                    <v-icon>mdi-file-pdf-box</v-icon>
                    {{ esOrdenProcedimiento ? 'INFORME' : 'HISTORIA' }}
                </v-btn>

                <span title="Responsable final" v-if="form.IdResponsableFinal">
                    &nbsp;RF: {{ form.IdResponsableFinal }}
                </span>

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

                <v-chip label dark
                    color="#00609A"
                    v-if="action === 'preview'"
                >
                    Solo vista previa
                </v-chip>
            </v-card-actions>
        </v-card>

        <FuaObservaciones
            ref="FuaObservaciones"
            :items="form.Observaciones"
            :IdFua="form.IdFua"
        />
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
import FuaSmis from './FuaSmis.vue'
import FuaObservaciones from './FuaObservaciones.vue'
import FuaObservacion from './FuaObservacion.vue'
import FuaError from './FuaError.vue'

export default {
    components: {
        FuaCabecera,
        FuaDiagnosticos,
        FuaMedicamentos,
        FuaInsumos,
        FuaProcedimientos,
        FuaVacunas,
        FuaServiciosPreventivos,
        FuaSmis,
        FuaObservaciones,
        FuaObservacion,
        FuaError,
    },

    data() {
        return {
            tab: 0,
            icon: 'mdi-file-multiple-outline',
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
                Smis: [],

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
                ApellidosNombres: null,

                IdSexo: null,
                IdEtnia: null,
                IdEdad: null,
                Edad: null,
                IdCondicionMaterna: null,
                FechaParto: null,
                FechaNacimiento: null,
                FechaFallecimiento: null,

                IdSiasis: null,
                AfiliacionDisa: null,
                AfiliacionTipoFormato: null,
                AfiliacionNroFormato: null,
                AfiliacionCodigo: null,
                AfiliacionNroIntegrante: null,
                AfiliacionIdPlan: null,
                AfiliacionGrupoPob: null,

                IdDistritoDomicilio: null,

                // Datos de la atencion
                IdAtencion: null,
                IdAtenciones: [],
                IdCuentas: [],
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
                    EsEgresado: null, // 1: No egresado, 0: Egresado
                    Colegiatura: null,
                    Rne: null,
                    ApellidosNombres: null,
                },

                Manual: false,
                Observaciones: [],
                Observacion: null,


                CodigoAutorizacion: null,
                FuaVinculado: null,
                IdResponsableFinal: null,
                ServiciosAdicionales: [],
                OrdenProcedimiento: null,
                Error: null, // errores devueltos por el soasis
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

                estadosFua: [],
            },
            loadingMeta: false,
            loadedMeda: false,

            action: 'create',

            loadingCodigosPrestacionales: false,
            codigosPrestacionales: [],
            codigosPrestacionalesPreventivos: [],

            auditMode: false,

        }
    },

    computed: {
        readonly() {
            return ['show', 'delete'].includes(this.action)
        },

        clearable() {
            return ['create', 'edit'].includes(this.action)
        },

        _estadosFua() {
            return this.meta.estadosFua.filter(x => x.Activo)
        },

        _nroFormatoDisa() {
            if(this.action!=='create'){
                return `${this.form.FuaDisa}-${this.form.Lote}-${this.form.Correlativo}`
            }else {
                return 'AUTO'
            }
        },

        _codigosPrestacionales() {
            if (this.form.IdAtenciones.length) {
                return this.codigosPrestacionales.map(x => {
                    return {
                        value: x.value,
                        text: `${x.value} - ${x.text}`
                    }
                })
            }else {
                return this.meta.mServicios
            }
        },

        _codigosPrestacionalesPreventivos() {
            let codigos =  this.codigosPrestacionalesPreventivos.filter( item => item.codigoRc77 == this.form.CodigoPrestacion)
            if(codigos.length == 0) this.form.codigosPrestacionales = []
            return codigos
        },

        readonly() {
            return ['show', 'delete', 'preview'].includes(this.action)
        },

        allErrors() {
            return this.form.errors.all()
        },

        errorAtencion() {
            return false
        },

        errorPreventivos() {
            return false
        },

        errorObservacion() {
            return false
        },

        esOrdenProcedimiento(){
            return !!this.form.OrdenProcedimiento
        }

    },

    methods: {
        hasErrorDetalles(key) {
            const regex = new RegExp(`^${key}`);
            return Object.keys(this.allErrors).some( error => regex.test(error));
        },

        goHistoria(){
            // const IdAtencion = this.form.IdCuentas[0]; no es el id de la cuenta
            const IdAtencion = this.form.IdAtencion
            window.open(`/externa/reportes/${IdAtencion}/formato`, '_blank')
        },

        goInforme(){
            window.open(`/reporte/informe-procedimiento/${this.form.OrdenProcedimiento.IdOrden}`, '_blank')
        },

        openFuaObservaciones() {
            this.$refs.FuaObservaciones.open()
        },

        handleBuscadorIE(data) {
            // console.log('handleBuscadorIE', data)|
            this.form.CodigoIE = data.Codigo
            this.form.IE = `${data.Codigo} - ${data.Nombre}`
        },

        async open({action, item, payload, auditMode = false }){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action=action
            this.tab = 0

            if(!this.loadedMeta) this.getMeta()

            if(this.action=='create' || this.action=='preview'){
                await this.buildItem(item.IdAtenciones, payload?.IdResponsableFinal)
            }else {
                await this.getItem(item.IdFua)
            }

            this.getCodigosPrestacionalesPorAtencion()
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.item = null
            this.index = null
            this.dialog = false
            this.codigosPrestacionales = []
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

        async buildItem(IdAtenciones, IdResponsableFinal){
            try {
                this.loading = true
                const params = {
                    IdAtenciones,
                    IdResponsableFinal,
                }
                const {data} = await this.form.get(`/sis/fuas/build/data`, {params})
                this.fillItem(data.data)
                // this.form.Manual = Manual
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
                    this.$emit('submited', {action: this.action, item: this.form.data() })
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


        async getCodigosPrestacionalesPorAtencion() {
            try {
                this.loadingCodigosPrestacionales = true
                const params = {
                    service: 'getCodigosPrestacionalesPorAtencion',
                    IdAtenciones: this.form.IdAtenciones
                }
                const {data} = await axios.get(`/sis/common`, {params})
                this.codigosPrestacionales = data.codigosPrestacionales
                this.codigosPrestacionalesPreventivos = data.codigosPrestacionalesPreventivos

            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los datos meta')
            } finally {
                this.loadingCodigosPrestacionales = false
            }
        },


        onPrint() {
            window.open(`/sis/fuas/${this.form.IdFua}/pdf`, '_blank')
        },

        customSelection (selectedValues) {
            return selectedValues.join(', '); // Muestra solo los valores seleccionados separados por coma
        }
    }
}
</script>

<style scoped>
    .text-center >>> input {
        text-align: center
    }
</style>
