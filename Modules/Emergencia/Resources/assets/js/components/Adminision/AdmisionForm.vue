<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card :loading="loading">
            <v-card-title>
                <v-row>
                    <v-col cols="12" class="d-flex">
                        <v-icon left v-if="icon">{{icon}}</v-icon>
                        {{ title }}
                        <v-chip color="success" outlined
                            v-if="form.IdCuentaAtencion"
                            class="ml-3 mt-1"
                        >
                            CTA: {{form.IdCuentaAtencion}}
                        </v-chip>

                        <BuscarTriaje
                            ref="BuscarTriaje"
                            @loaded="handleBuscarTriaje"
                            :form="form"
                            :paciente.sync="paciente"
                        />

                        <v-spacer></v-spacer>
                        <v-btn icon @click="closeForm()">
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                    </v-col>
                </v-row>
            </v-card-title>
            <v-card-text>
                <v-row>

                    <!-- <v-col cols="12">
                        <BuscadorPaciente @selected="handleBuscadorPaciente" />
                    </v-col> -->

                    <v-col cols="12">
                        <AdmisionPaciente ref="AdmisionPaciente"
                            :paciente.sync="paciente"
                            @change:paciente="handleChangePaciente"
                            :action="action"
                            @click:select="handleSelectPaciente"
                        />

                        <div class="v-messages theme--light error--text" role="alert" v-if="form.errors.has('IdPaciente')">
                            <div class="v-messages__wrapper">
                                <div class="v-messages__message">{{ form.errors.get('IdPaciente') }}</div>
                            </div>
                        </div>
                    </v-col>

                    <v-col cols="12" sm="6">
                        <v-card outlined>
                            <v-card-subtitle>
                                ATENCION
                            </v-card-subtitle>
                            <v-card-text>
                                <v-row>
                                    <!-- IdTipoServicio -->
                                    <!-- <v-col cols="12">
                                        <v-select dense readonly
                                            :items="meta.servicioTipos"
                                            item-value="IdTipoServicio"
                                            item-text="Descripcion"
                                            label="Tipo Servicio"
                                            v-model="form.IdTipoServicio"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoServicio')"
                                            :error-messages="form.errors.get('IdTipoServicio')"
                                        ></v-select>
                                    </v-col> -->

                                    <!-- IdOrigenAtencion -->
                                    <v-col cols="12">
                                        <v-select dense
                                            :items="meta.origenes"
                                            label="Origen"
                                            v-model="form.IdOrigenAtencion"
                                            hide-details="auto"
                                            :error="form.errors.has('IdOrigenAtencion')"
                                            :error-messages="form.errors.get('IdOrigenAtencion')"
                                            @change="handleOrigen"
                                        ></v-select>
                                    </v-col>

                                    <!-- IdServicioIngreso -->
                                    <v-col cols="12">
                                        <v-select dense
                                            :items="serviciosIngreso"
                                            item-value="IdServicio"
                                            item-text="Nombre"
                                            :label="`Servicio ${form.IdServicioIngreso||''}`"
                                            v-model="form.IdServicioIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('IdServicioIngreso')"
                                            :error-messages="form.errors.get('IdServicioIngreso')"
                                            @change="handleServicioIngreso"
                                        ></v-select>
                                    </v-col>

                                    <!-- FechaHoraIngreso -->
                                    <v-col cols="12">
                                        <v-text-field dense
                                            type="datetime-local"
                                            label="Fecha Ingr."
                                            v-model="form.FechaHoraIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('FechaHoraIngreso')"
                                            :error-messages="form.errors.get('FechaHoraIngreso')"
                                        ></v-text-field>
                                    </v-col>

                                    <!-- IdMedicoIngreso -->
                                    <v-col cols="12">
                                        <v-autocomplete dense
                                            :items="medicosIngreso"
                                            :label="`Medico ${form.IdMedicoIngreso||''}`"
                                            v-model="form.IdMedicoIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('IdMedicoIngreso')"
                                            :error-messages="form.errors.get('IdMedicoIngreso')"
                                            :loading="loadingMedicos"
                                        >
                                        </v-autocomplete>
                                    </v-col>

                                    <!-- Edad -->
                                    <v-col cols="12">
                                        <v-text-field dense
                                            label="Edad"
                                            v-model="form.Edad"
                                            hide-details="auto"
                                            :error="form.errors.has('Edad')"
                                            :error-messages="form.errors.get('Edad')"
                                        >
                                            <template slot="append-outer">
                                                <select v-model="form.IdTipoEdad">
                                                    <option
                                                        v-for="(item, key) in meta.edades"
                                                        :key="key"
                                                        :value="item.value"
                                                        v-html="item.text"
                                                    ></option>
                                                </select>
                                            </template>
                                        </v-text-field>
                                    </v-col>

                                    <!-- RecienNacido -->
                                    <!-- <v-col cols="4">
                                        <v-checkbox dense
                                            label="¿RN?"
                                            v-model="form.RecienNacido"
                                            hide-details="auto"
                                            :error="form.errors.has('RecienNacido')"
                                            :error-messages="form.errors.get('RecienNacido')"
                                        ></v-checkbox>
                                    </v-col> -->

                                    <!-- IdCamaIngreso -->
                                    <v-col cols="12" v-if="form.EsObservacionEmergencia==1">
                                        <v-select dense
                                            :items="camasIngreso"
                                            :label="`Cama ${form.IdCamaIngreso||''}`"
                                            v-model="form.IdCamaIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('IdCamaIngreso')"
                                            :error-messages="form.errors.get('IdCamaIngreso')"
                                            :loading="loadingCamas"
                                        ></v-select>
                                    </v-col>

                                    <!-- IdTipoGravedad -->
                                    <v-col cols="12">
                                        <v-select dense
                                            :items="meta.gravedades"
                                            label="Gravedad"
                                            v-model="form.IdTipoGravedad"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoGravedad')"
                                            :error-messages="form.errors.get('IdTipoGravedad')"
                                        ></v-select>
                                    </v-col>

                                    <!-- NombreAcompaniante -->
                                    <v-col cols="12">
                                        <v-text-field dense
                                            label="Acompañante"
                                            v-model="form.NombreAcompaniante"
                                            hide-details="auto"
                                            :error="form.errors.has('NombreAcompaniante')"
                                            :error-messages="form.errors.get('NombreAcompaniante')"
                                        ></v-text-field>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>

                    <v-col cols="12" sm="6">
                        <v-row>
                            <!-- financiamiento -->
                            <v-col cols="12">
                                <AtencionFinanciamiento
                                    ref="AtencionFinanciamiento"
                                    :form="form"
                                    :meta="meta"
                                    :paciente="paciente"
                                    :servicioSeleccionado="servicioSeleccionado"
                                />
                            </v-col>

                            <!-- referencia -->
                            <v-col cols="12">
                                <AdmisionReferencia
                                    ref="AdmisionReferencia"
                                    :form="form"
                                    :referencia-tipos="meta.referenciaTipos"
                                />
                            </v-col>
                        </v-row>
                    </v-col>

                    <v-col cols="12">
                        <AtencionCausasEM
                            ref="AtencionCausasEM"
                            :form="form"
                            :causas-em="meta.causasEM"
                        />
                    </v-col>
                </v-row>

            </v-card-text>
            <v-card-actions>
                <v-alert
                    dense
                    border="left"
                    type="warning"
                    v-if="deudasText"
                >
                    <b>Deudas:</b> {{ deudasText }}
                </v-alert>

                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                >Crear</v-btn>
                <v-btn color="success"
                    @click="onSubmit()"
                    v-if="action=='edit'"
                    :loading="saving"
                >Actualizar</v-btn>
                <v-btn color="error"
                    @click="onSubmit()"
                    v-if="action=='delete'"
                    :loading="saving"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import AdmisionPaciente from './AdmisionPaciente.vue'
import AtencionFinanciamiento from './AdmisionFinanciamiento.vue'
import AtencionCausasEM from './AdmisionCausasEM.vue'
import AdmisionReferencia from './AdmisionReferencia.vue'
import BuscarTriaje from './BuscarTriaje.vue'

import { mapState } from 'vuex'

export default {
    components: {
        AdmisionPaciente,
        AtencionFinanciamiento,
        AtencionCausasEM,
        AdmisionReferencia,
        BuscarTriaje,
    },

    data() {
        return {
            icon: 'mdi-clipboard-file-outline',
            title: 'ADMISION',
            dialog: false,
            saving: false,
            loading: false,

            IdAtencion: null,
            form: new Form({
                TieneTriaje: false,
                IdTriaje: null,
                IdPaciente: null,
                // ATENCION
                IdAtencion: null,
                IdCuentaAtencion: null,
                IdTipoServicio: 2,
                IdOrigenAtencion: null,
                IdServicioIngreso: null,
                FechaHoraIngreso: null,
                IdMedicoIngreso: null,
                Edad: null,
                IdTipoEdad: 1, //años
                IdTipoSexo: null,
                RecienNacido: null,
                IdCamaIngreso: null,
                IdTipoGravedad: 1,
                NombreAcompaniante: null,

                // FINANCIAMIENTO
                IdFuenteFinanciamiento: null,
                IdFormaPago: null,
                CodigoPrestacion: null,
                IdSiaSis: null,
                CodigoEstablAdscripcion: null,

                // REFERENCIA
                IdTipoReferenciaOrigen: null,
                NroReferenciaOrigen: null,
                IdEstablecimientoOrigen: null,

                NombreEstablecimientoOrigen: null,

                //control
                IdEspecialidad: null,
                EsObservacionEmergencia: null,

                // Causas externas de morvilidad
                IdCausaExternaMorbilidad: null,
                IdLugarEvento: null,
                IdTipoEvento: null,
                IdSeguridad: null,
                IdRelacionAgresorVictima: null,
                IdClaseAccidente: null,
                IdTipoVehiculo: null,
                IdTipoTransporte: null,
                IdUbicacionLesionado: null,
                IdPosicionLesionadoALAB: null,
                IdGrupoOcupacionalALAB: null,
                IdTipoAgenteAGAN: null,
            }),

            servicioIngreso: null,

            action: 'create',

            meta: {
                servicioTipos: [],  //OK
                origenes: [],       //OK
                gravedades: [],
                referenciaTipos: [],
                causasEM: [],
                servicios: [],
                edades: [],
                tiposFinanciamiento: [],
                fuentesFinanciamiento: [], // incluye tiposFinanciamiento
                sisServicios: [],
            },

            loadingMeta: false,
            loadedMeta: false,

            medicosIngreso: [],
            camasIngreso: [],

            index: null,
            action: null,
            searching: false,

            paciente: {},

            loadingMedicos: false,
            loadingCamas: false,

            deudasText: null,
        }
    },

    mounted() {
        // this.getMeta()

    },

    computed: {
        tieneTriaje() {
            return !!this.form.IdTriaje
        },
        ...mapState({
            servicios: (state) => state.repo.maestras.servicios,
        }),

        serviciosIngreso() {
            return this.servicios.filter( x => x.IdTipoServicio==2)
        },

        servicioSeleccionado() {
            return this.serviciosIngreso.find( x => x.IdServicio==this.form.IdServicioIngreso) || {}
        },
    },

    methods: {
        async handleSelectPaciente({item}) {
            // console.log('handleSelectPaciente', item)
            const validar = await this.verificarHospitalizado(item.IdPaciente)
            if(validar=='error') return
            if(validar!=null) {
                if(validar.code == 'atencion_pendiente'){
                    alert(validar.message) // no se agrega
                }else if(validar.code == 'alta_medica_nopago' && confirm(validar.message)){
                    // this.$refs.AdmisionPaciente.closeSelectPaciente()
                    this.$refs.AdmisionPaciente.getPaciente(item.IdPaciente)
                }else if(validar.code == 'atencion_pendiente_ce' && confirm(validar.message)){
                    const cuentaCerrada = await this.cerrarCuenta(validar.IdCuenta)
                    if(cuentaCerrada) {
                        // this.$refs.AdmisionPaciente.closeSelectPaciente()
                        this.$refs.AdmisionPaciente.getPaciente(item.IdPaciente)
                    }
                }
            }else {
                // this.$refs.AdmisionPaciente.closeSelectPaciente()
                this.$refs.AdmisionPaciente.getPaciente(item.IdPaciente)
            }
        },

        async handleBuscarTriaje({item}) {

            if(item==null)  return false

            if(item.TipoAtencion == 3){ // TRIAJE CON ALTA DIRECTA
                this.$toast('warning', 'La atencion en triaje tiene alta directa y no requiere admision', {position: "toast-top-center"})
                return false
            }

            this.form.clear()
            this.form.reset()
            this.paciente = {}
            this.form.TieneTriaje = true
            this.form.IdTriaje = item.IdTriaje
            this.form.FechaHoraIngreso = this.$moment().format('YYYY-MM-DDTHH:mm')
            this.form.IdOrigenAtencion = item.IdOrigenAtencion
            this.form.IdServicioIngreso = item.IdServicio
            this.form.IdTipoGravedad = item.IdTipoGravedad

            this.form.IdEspecialidad = item.IdEspecialidad
            this.form.EsObservacionEmergencia = item.EsObservacionEmergencia
            this.form.IdCamaIngreso = item.IdCama

            this.form.NombreAcompaniante = item.AcompanianteNombre
            this.form.IdCausaExternaMorbilidad = item.IdCausaExternaMorbilidad
            this.form.IdMedicoIngreso = item.IdMedico

            this.$refs.AtencionCausasEM.loadDataSelects()

            this.getMedicosPorEspecialidad()
            // this.getMedicosPorServicio()

            if(this.form.EsObservacionEmergencia==1) {
                this.getCamasPorServicio()
            }

            // si es un pacientes SIN DOCUMENTO
            if( item.IdDocIdentidad == 0){
                this.openCreatePaciente(item)
            }else {
                this.$store.dispatch('repo/main/pacientePorDocumento', {
                    IdDocIdentidad: item.IdDocIdentidad,
                    NroDocumento: item.NroDocumento,
                }).then(paciente => {
                    if( paciente ){
                        this.form.IdPaciente = paciente.IdPaciente
                        this.$refs.AdmisionPaciente.getPaciente(this.form.IdPaciente)
                    }else {
                        // console.warn('no se encontra el paciente por tipo y numero de documento, se sugiere crear uno nuevo')
                        this.openCreatePaciente(item)
                    }
                })
            }
        },

        openCreatePaciente(triaje) {
            const payload = {
                IdDocIdentidad: triaje.IdDocIdentidad,
                NroDocumento: triaje.NroDocumento,
                ApellidoMaterno: triaje.ApellidoMaterno,
                ApellidoPaterno: triaje.ApellidoPaterno,
                Nombres: triaje.Nombres,
                IdTipoEdad: triaje.IdTipoEdad,
                Edad: triaje.Edad,
                IdTipoSexo: triaje.IdTipoSexo,
            }
            this.$refs.AdmisionPaciente.openFormPaciente('create', null, payload)
        },

        handleChangePaciente({item}) {
            // console.log('handleChangePaciente', item)
            if(this.action=='create'){
                this.paciente = item
                this.form.IdSiaSis = null
                this.form.IdFuenteFinanciamiento = null
                this.form.IdFormaPago = null

                this.form.IdPaciente = item.IdPaciente
                this.form.Edad = item.Edad
                this.form.IdTipoEdad = item.IdTipoEdad
                this.form.IdTipoSexo = item.IdTipoSexo
                this.$refs.AtencionFinanciamiento.consultaFiliacionSis()

                this.getDeudas()
            }
        },

        handleServicioIngreso() {
            this.form.IdMedicoIngreso = null
            this.form.IdCamaIngreso = null

            const servicio = this.serviciosIngreso.find(x => x.IdServicio == this.form.IdServicioIngreso)

            this.form.IdEspecialidad = servicio.IdEspecialidad
            this.form.EsObservacionEmergencia = servicio.EsObservacionEmergencia

            this.getMedicosPorEspecialidad()

            if(servicio.EsObservacionEmergencia){
                this.getCamasPorServicio()
            }

            this.form.CodigoPrestacion = this.servicioSeleccionado.FuaCodigoPrestacion
        },

        async getMedicosPorEspecialidad() {
            try {
                this.loadingMedicos = true
                this.medicosIngreso = []

                // const items = await this.$store.dispatch('repo/main/medicosPorEspecialidad', {
                //     IdEspecialidad: this.form.IdEspecialidad
                // })

                const items = await this.$store.dispatch('repo/main/medicosPorServicio', {
                    IdServicio: this.form.IdServicioIngreso
                })

                this.medicosIngreso = items.map( x => {
                    return {
                        value: x.IdMedico,
                        text: x.Empleado
                    }
                })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMedicos = false
            }
        },

        async getMedicosPorServicio() {
            try {
                this.loadingMedicos = true
                this.medicosIngreso = []

                const items = await this.$store.dispatch('repo/main/medicosPorServicio', {
                    IdServicio: this.form.IdServicioIngreso
                })

                this.medicosIngreso = items.map( x => {
                    return {
                        value: x.IdMedico,
                        text: x.Empleado
                    }
                })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMedicos = false
            }
        },

        async getCamasPorServicio() {
            try {
                this.loadingCamas = true
                this.camasIngreso = []
                const data = await this.$store.dispatch('repo/main/camasPorServicio', {
                    IdServicio: this.form.IdServicioIngreso
                })

                this.camasIngreso = data.map( x => {
                    const disabled = x.IdPaciente==this.form.IdPaciente? false: (x.IdEstadoCama!=1)
                    const paciente = disabled? [x.ApellidoPaterno, x.ApellidoMaterno, x.PrimerNombre].join(" "): ""
                    return {
                        ...x,
                        value: x.IdCama,
                        text: x.Codigo+( paciente? ' - '+paciente: ''),
                        disabled: disabled
                    }
                })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingCamas = false
            }
        },

        handleOrigen() {
            this.form.IdTipoReferenciaOrigen = null
            this.form.NroReferenciaOrigen = null
            this.form.IdEstablecimientoOrigen = null
            this.form.NombreEstablecimientoOrigen = null
        },

        openForm({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()

            this.dialog = true
            this.action = action
            this.index = index

            this.$nextTick( () => {
                // this.$refs.BuscarTriaje.form.reset()
                // this.$refs.BuscarTriaje.form.clear()
                this.$refs.AtencionCausasEM.resetCombos()
            })

            if(action!='create'){
                this.IdAtencion = item.IdAtencion
                this.getItem()
            }else{
                this.form.FechaHoraIngreso = this.$moment().format('YYYY-MM-DDTHH:mm')
            }

            !this.loadedMeta && this.getMeta()


        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.paciente = {}
            this.deudasText = null
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaAtencionForm' }
                const {data} = await this.form.get('/emergencia/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async getItem() {
            try {
                this.loading = true
                const {data} = await this.form.get(`/emergencia/admisiones/${this.IdAtencion}`)
                const item = data.data


                item.FechaHoraIngreso = this.$moment(item.FechaHoraIngreso).format('YYYY-MM-DDTHH:mm')
                this.form.fill(item)
                this.$refs.AdmisionPaciente.getPaciente(this.form.IdPaciente)

                // if(this.form.IdFuenteFinanciamiento==3) this.$refs.AtencionFinanciamiento.getSisServicios()

                this.getMedicosPorEspecialidad()
                if(this.form.EsObservacionEmergencia==1) this.getCamasPorServicio()


                if(this.form.IdCausaExternaMorbilidad) this.$refs.AtencionCausasEM.loadDataSelects()

            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()


                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/admisiones`: `/emergencia/admisiones/${this.IdAtencion}`
                const {data} = await this.form.submit(method, url)
                // return

                if( this.action== 'create'){
                    this.$toast('success', 'Admision Registrada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Admision Actualizada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Admision Eliminada!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                this.closeForm()
            } catch (error) {
                if( !error.response || (error.response && error.response.status!=422)){
                    this.$toast('error', error.message)
                }
            } finally {
                this.saving = false
            }
        },

        
        async getDeudas() {
            try {
                const data = await this.$store.dispatch('repo/fact/deudasAnterioresAtenciones', {
                    IdPaciente: this.form.IdPaciente,
                    IdAtencion: this.form.IdAtencion,
                })
                this.deudasText = data.deudasText
                data.messages.forEach(message => {
                    this.$toast('warning', message, {timeout: 0, clickClose: true})
                })
            } catch (error) {
                console.log(error.message)
                this.$toast('error', 'No se pudo recuperar deudas')
            }
        },

        async verificarHospitalizado(IdPaciente) {
            try {
                const params = { IdPaciente }
                const {data} = await axios.get(`/emergencia/admisiones/verificar/hospitalizado`, {params})
                return data.data
            } catch (error) {
                this.$toast('error', 'Ocurrio un error al verificar paciente hospitalizado')
                return 'error'
            } finally {
                this.validando = false
            }
        },

        async cerrarCuenta(IdAtencion) {
            try {
                this.cerrandoCuenta = true
                const {data} = await axios.post(`/emergencia/admisiones/${IdAtencion}/cerrar-cuenta`, {
                    IdAtencion: IdAtencion
                })

                if(data.data.status){
                    this.$toast('info', data.data.message)
                    return true
                }
                return false
            } catch (error) {
                this.$toast('error', 'Ocurrio un error al solicitar cerrar la cuenta')
                return false
            } finally {
                this.cerrandoCuenta = false
            }
        },
    }
}
</script>

<style>

</style>
