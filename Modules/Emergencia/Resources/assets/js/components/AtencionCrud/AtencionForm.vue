<template>
    <v-dialog
        v-model="dialog"
        scrollable width="700"
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-chip small color="success" outlined
                    v-if="form.IdCuentaAtencion"
                    class="ml-3"
                >
                    CTA: {{form.IdCuentaAtencion}}
                </v-chip>
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row>
                    <v-col cols="12">
                        <AtencionPaciente ref="atencionPaciente"
                            :paciente.sync="paciente"
                            @change:paciente="handleChangePaciente"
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
                                    <v-col cols="12">
                                        <v-select dense clearable
                                            :items="meta.servicioTipos"
                                            item-value="IdTipoServicio"
                                            item-text="Descripcion"
                                            label="Tipo Servicio"
                                            v-model="form.IdTipoServicio"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoServicio')"
                                            :error-messages="form.errors.get('IdTipoServicio')"
                                        ></v-select>
                                    </v-col>
                                    <!-- IdOrigenAtencion -->
                                    <v-col cols="12">
                                        <v-select dense clearable
                                            :items="meta.origenes"
                                            item-value="IdOrigenAtencion"
                                            item-text="Descripcion"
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
                                            :items="meta.servicios"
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
                                            label="Ingr.Fecha"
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
                                    <v-col cols="4">
                                        <v-text-field dense
                                            label="Edad"
                                            v-model="form.Edad"
                                            hide-details="auto"
                                            :error="form.errors.has('Edad')"
                                            :error-messages="form.errors.get('Edad')"
                                        ></v-text-field>
                                    </v-col>

                                    <!-- IdTipoEdad -->
                                    <v-col cols="4">
                                        <v-select dense
                                            :items="meta.edades"
                                            item-value="IdTipoEdad"
                                            item-text="Descripcion"
                                            label="Edad Tipo"
                                            v-model="form.IdTipoEdad"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoEdad')"
                                            :error-messages="form.errors.get('IdTipoEdad')"
                                        ></v-select>
                                    </v-col>

                                    <!-- RecienNacido -->
                                    <v-col cols="4">
                                        <v-checkbox dense
                                            label="¿RN?"
                                            v-model="form.RecienNacido"
                                            hide-details="auto"
                                            :error="form.errors.has('RecienNacido')"
                                            :error-messages="form.errors.get('RecienNacido')"
                                        ></v-checkbox>
                                    </v-col>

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
                                            item-value="IdTipoGravedad"
                                            item-text="Descripcion"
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
                                    ref="atencionFinanciamiento"
                                    :form="form"
                                    :meta="meta"
                                    :paciente="paciente"
                                />
                            </v-col>

                            <!-- referencia -->
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle>
                                        REFERENCIA
                                    </v-card-subtitle>
                                    <v-card-text>
                                        <v-row>
                                            <!-- IdTipoReferenciaOrigen -->
                                            <v-col cols="12">
                                                <v-select dense
                                                    :items="meta.referenciaTipos"
                                                    item-value="IdTipoReferencia"
                                                    item-text="Descripcion"
                                                    label="Tipo Referencia"
                                                    v-model="form.IdTipoReferenciaOrigen"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoReferenciaOrigen')"
                                                    :error-messages="form.errors.get('IdTipoReferenciaOrigen')"
                                                    :disabled="disableRef"
                                                ></v-select>
                                            </v-col>

                                            <!-- NroReferenciaOrigen -->
                                            <v-col cols="12">
                                                <v-text-field dense
                                                    type="number"
                                                    label="N° Ref"
                                                    v-model="form.NroReferenciaOrigen"
                                                    hide-details="auto"
                                                    :error="form.errors.has('NroReferenciaOrigen')"
                                                    :error-messages="form.errors.get('NroReferenciaOrigen')"
                                                    :disabled="disableRef"
                                                ></v-text-field>
                                            </v-col>


                                            <!-- NombreEstablecimientoOrigen (IdEstablecimientoOrigen) -->
                                            <v-col cols="12">
                                                <v-text-field dense
                                                    :label="`Estab.Ref ${form.IdEstablecimientoOrigen||''}`"
                                                    v-model="form.NombreEstablecimientoOrigen"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdEstablecimientoOrigen')"
                                                    :error-messages="form.errors.get('IdEstablecimientoOrigen')"
                                                    readonly
                                                    :disabled="disableRef"
                                                    append-icon="mdi-magnify"
                                                    @click:append="$refs.buscarEstablecimiento.openForm()"
                                                ></v-text-field>
                                                <BuscarEstablecimiento ref="buscarEstablecimiento" @selected="handleBuscarEstablecimiento" />
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                    <!-- <BuscarEstablecimiento ref="buscarEstablecimiento" @selected="handleBuscarEstablecimiento" /> -->
                                </v-card>
                            </v-col>
                        </v-row>
                    </v-col>

                    <v-col cols="12">
                        <AtencionCausasEM
                            ref="atencionCausasEM"
                            :form="form"
                            :causas-em="meta.causasEM"
                        />
                    </v-col>
                </v-row>

            </v-card-text>
            <v-card-actions>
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
import AtencionPaciente from './AtencionPaciente.vue'
import AtencionFinanciamiento from './AtencionFinanciamiento.vue'
import AtencionCausasEM from './AtencionCausasEM.vue'

export default {
    components: {
        AtencionPaciente,
        AtencionFinanciamiento,
        AtencionCausasEM,
    },

    data() {
        return {
            icon: 'mdi-clipboard-file-outline',
            title: 'ATENCION',
            dialog: false,
            saving: false,
            loading: false,

            IdAtencion: null,
            form: new Form({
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
                IdTipoEdad: null,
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


            actions: 'create',

            meta: {
                servicioTipos: [],  //OK
                origenes: [],       //OK
                financiamientos: [],//OK
                gravedades: [],
                referenciaTipos: [],
                causasEM: [],
                servicios: [],
                edades: [],
            },

            medicosIngreso: [],
            camasIngreso: [],

            index: null,
            action: null,
            searching: false,

            paciente: {
                IdPaciente: null,
                FechaNacimiento: null,
                IdTipoSexo: null,
            },

            loadingMedicos: false,
            loadingCamas: false,

            jotPaciente: false, //solo una ves
        }
    },

    computed: {
        disableRef() {
            return ![21, 22].includes(this.form.IdOrigenAtencion)
        }
    },


    mounted() {
        this.getMeta()
        // this.$nextTick(() => {
        //     this.$refs.atencionPaciente.loadData(1)
        // })
    },

    methods: {
        handleChangePaciente(paciente) {
            // console.log('handleChangePaciente', paciente)
            if(this.action=='create'){
                this.form.idSiasis = null
                this.form.IdFuenteFinanciamiento = null
                this.form.IdFormaPago = null

                this.form.IdPaciente = paciente.IdPaciente
                this.form.Edad = paciente.Edad
                this.form.IdTipoEdad = paciente.IdTipoEdad
                this.form.IdTipoSexo = paciente.IdTipoSexo
                this.$refs.atencionFinanciamiento.getAfiliacion(paciente.IdPaciente)
            }
        },

        handleServicioIngreso() {
            this.form.IdMedicoIngreso = null
            this.form.IdCamaIngreso = null

            const servicio = this.meta.servicios.find(x => x.IdServicio == this.form.IdServicioIngreso)
            this.form.IdEspecialidad = servicio.IdEspecialidad
            this.form.EsObservacionEmergencia = servicio.EsObservacionEmergencia

            this.getMedicosPorEspecialidad()

            if(servicio.EsObservacionEmergencia==1){
                this.getCamasPorServicio()
            }
        },

        async getMedicosPorEspecialidad() {
            try {
                this.loadingMedicos = true
                this.medicosIngreso = []

                const params = {
                    service: 'getMedicosPorEspecialidad',
                    IdEspecialidad: this.form.IdEspecialidad
                }
                const {data} = await this.form.get('/emergencia/common', {params})

                this.medicosIngreso = data.map( x => {
                    return {
                        ...x,
                        value: x.IdMedico,
                        text: [x.ApellidoPaterno, x.ApellidoMaterno, x.Nombres].join(" ")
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
                const params = {
                    service: 'getCamasPorServicio',
                    IdServicio: this.form.IdServicioIngreso
                }
                const {data} = await this.form.get('/emergencia/common', {params})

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

        handleBuscarEstablecimiento(establecimiento){
            this.form.IdEstablecimientoOrigen = establecimiento.IdEstablecimiento
            this.form.NombreEstablecimientoOrigen = establecimiento.codigo+' - '+establecimiento.Nombre
            this.$refs.buscarEstablecimiento.closeForm()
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

            if(action!='create'){
                this.IdAtencion = item.IdAtencion
                this.getItem()
            }else{
                this.form.FechaHoraIngreso = this.$moment().format('YYYY-MM-DDTHH:mm')
            }
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.paciente = {}
            this.dialog = false
        },

        async getMeta() {
            try {
                const params = { service: 'getMetaAtencionForm' }
                const {data} = await this.form.get('/emergencia/common', {params})
                this.meta = data
            } catch (error) {
                this.$toast('error', error.message)
            }
        },

        async getItem() {
            try {
                this.loading = true
                const {data} = await this.form.get(`/emergencia/atenciones/${this.IdAtencion}`)
                const item = data.data
                item.FechaHoraIngreso = this.$moment(item.FechaHoraIngreso).format('YYYY-MM-DDTHH:mm')
                this.form.fill(item)
                this.$refs.atencionPaciente.getPaciente(this.form.IdPaciente)

                this.$refs.atencionFinanciamiento.getTiposFinanciamientos()
                if(this.form.IdFuenteFinanciamiento==3) this.$refs.atencionFinanciamiento.getSisServicios()

                this.getMedicosPorEspecialidad()
                if(this.form.EsObservacionEmergencia==1) this.getCamasPorServicio()


                if(this.form.IdCausaExternaMorbilidad) this.$refs.atencionCausasEM.loadDataSelects()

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
                const url = method=='POST'? `/emergencia/atenciones`: `/emergencia/atenciones/${this.IdAtencion}`
                const {data} = await this.form.submit(method, url)
                return

                if( this.action== 'create'){
                    this.$toast('success', 'Atencion Registrada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Atencion Actualizada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Atencion Eliminada!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                this.closeForm()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },


    }
}
</script>

<style>

</style>
