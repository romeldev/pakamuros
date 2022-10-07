<template>
    <v-dialog v-model="dialog" scrollable width="700">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>

                <v-row>
                    <v-col cols="12">
                        <AtencionPaciente ref="atencionPaciente" />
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
                                            :label="`Cama ${form.camasIngreso||''}`"
                                            v-model="form.IdCamaIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('IdCamaIngreso')"
                                            :error-messages="form.errors.get('IdCamaIngreso')"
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
                                <v-card outlined>
                                    <v-card-subtitle>
                                        FINANCIAMIENTO
                                    </v-card-subtitle>
                                    <v-card-text>
                                        <v-row>
                                            <!-- IdFuenteFinanciamiento -->
                                            <v-col cols="12">
                                                <v-select dense
                                                    :items="meta.financiamientos"
                                                    item-value="IdFuenteFinanciamiento"
                                                    item-text="Descripcion"
                                                    label="Fte. Financiam/IAFA"
                                                    v-model="form.IdFuenteFinanciamiento"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdFuenteFinanciamiento')"
                                                    :error-messages="form.errors.get('IdFuenteFinanciamiento')"
                                                    @change="changeFuenteFinanciamiento()"
                                                ></v-select>
                                            </v-col>
                                            <!-- IdFormaPago -->
                                            <v-col cols="12">
                                                <v-select dense
                                                    :items="financiamientoTipos"
                                                    item-value="idTipoFinanciamiento"
                                                    item-text="Descripcion"
                                                    label="Producto/Plan"
                                                    v-model="form.IdFormaPago"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdFormaPago')"
                                                    :error-messages="form.errors.get('IdFormaPago')"
                                                ></v-select>
                                            </v-col>

                                            <!-- CodigoPrestacion -->
                                            <v-col cols="12">
                                                <v-autocomplete dense
                                                    :items="sisServicios"
                                                    item-value="dServicioCodigo"
                                                    item-text="text"
                                                    label="Cod.Prestacion (SIS)"
                                                    v-model="form.CodigoPrestacion"
                                                    hide-details="auto"
                                                    :error="form.errors.has('CodigoPrestacion')"
                                                    :error-messages="form.errors.get('CodigoPrestacion')"
                                                    :disabled="form.IdFuenteFinanciamiento!=3"
                                                ></v-autocomplete>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-card>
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

export default {
    components: {
        AtencionPaciente,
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
                // ATENCION
                IdAtencion: null,
                IdTipoServicio: 2,
                IdOrigenAtencion: null,
                IdServicioIngreso: null,
                FechaHoraIngreso: null,
                IdMedicoIngreso: null,
                Edad: null,
                IdTipoEdad: null,
                RecienNacido: null,
                IdCamaIngreso: null,
                IdTipoGravedad: null,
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
            }),

            actions: 'create',

            meta: {
                // servicioTipos: [],
                // origenTipos: [],
                // servicios: [],
                // edades: [],
                // financiamientos: [],
                // referenciaTipos: [],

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
            financiamientoTipos: [],
            sisServicios: [],

            index: null,
            action: null,
            searching: false,

            paciente: {
                FechaNacimiento: '1995-08-15',
                HoraNacimiento: '08:30',
                IdTipoSexo: 1,
            }
        }
    },

    computed: {
        disableRef() {
            return ![21, 22].includes(this.form.IdOrigenAtencion)
        }
    },

    watch: {
        'form.IdServicioIngreso': {
            handler(value){
                if(value){
                    const servicio = this.meta.servicios.find(x => x.IdServicio == value)
                    this.form.IdEspecialidad = servicio.IdEspecialidad
                    this.form.EsObservacionEmergencia = servicio.EsObservacionEmergencia
                }else{
                    this.form.IdEspecialidad = null
                    this.form.EsObservacionEmergencia = null
                }
            }
        }
    },

    mounted() {
        this.getMeta()
        console.log('this.$refs.atencionPaciente', this.$refs.atencionPaciente)

        this.$nextTick(() => {
            this.$refs.atencionPaciente.loadData(1)
        })
    },

    methods: {
        handleServicioIngreso() {
            this.form.IdMedicoIngreso = null
            this.form.IdCama = null

            this.getMedicosPorServicio()

            const servicio = this.meta.servicios.find(x => x.IdServicio == this.form.IdServicioIngreso)
            if(servicio.EsObservacionEmergencia==1){
                this.getCamasPorServicio()
            }
        },

        async getMedicosPorServicio() {
            try {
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
            }
        },

        async getCamasPorServicio() {
            try {
                this.camasIngreso = []
                const params = {
                    service: 'getCamasPorServicio',
                    IdServicio: this.form.IdServicioIngreso
                }
                const {data} = await this.form.get('/emergencia/common', {params})

                this.camasIngreso = data.map( x => {
                    const disabled = x.IdEstadoCama!=1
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

        changeFuenteFinanciamiento() {
            this.form.IdFormaPago = null
            this.form.CodigoPrestacion = null
            this.getTiposFinanciamientos()

            if(this.form.IdFuenteFinanciamiento==3) {
                this.getSisServicios()
            }
        },

        async getTiposFinanciamientos(){
            this.financiamientoTipos = []
            try {
                const params = {
                    service: 'getTiposFinanciamientosTarifaSeleccionarPorPlan',
                    IdFuenteFinanciamiento: this.form.IdFuenteFinanciamiento
                }
                const {data} = await axios.get('/emergencia/common', {params})
                this.financiamientoTipos = data.financiamiento_tipos

                
            } catch (error) {
                console.error(error.message)
            }
        },

        async getSisServicios() {
            this.sisServicios = [];
            try {
                const params = {
                    service: 'getSisServicios',
                    edadYYYYMMDD: this.calEdadYYYYMMDD(this.paciente.FechaNacimiento, this.paciente.HoraNacimiento),
                    IdTipoSexo: this.paciente.IdTipoSexo,
                    IdFuenteFinanciamiento: this.form.IdFuenteFinanciamiento
                }
                const {data} = await axios.get('/common', {params})
                this.sisServicios = data.servicios.map( item => {
                    return {
                        ...item,
                        text: item.dServicioCodigo+'- '+item.dServicio
                    }
                })
            } catch (error) {
                console.log(error.message)
                this.$toast('error', 'No se pudo recuperar los servicios SIS')
            }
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
                // item.FechaCreacion = this.$moment(item.FechaCreacion).format('YYYY-MM-DD')
                this.form.fill(item)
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
                const url = method=='POST'? `/emergencia/atenciones`: `/emergencia/atenciones/${this.IdPaciente}`
                const {data} = await this.form.submit(method, url)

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

        calEdadYYYYMMDD(fechaNac, horaNac){
            const fechaHoraNac = horaNac? fechaNac+' '+horaNac: fechaNac
            let age = this.calEdad(fechaHoraNac)
            let YYYYMMDD = age? [ ('0000'+age.years).slice(-4), ('00'+age.months).slice(-2), ('00'+age.days).slice(-2)].join(""): "00000000"
            return YYYYMMDD
        },

        calEdad(date, inputFormat=null) {
            if(!date) return null

            // date = this.$moment(date, inputFormat)
            date = this.$moment(date)
            let now = this.$moment()

            let years = now.diff(date, 'year');
            date.add(years, 'years');

            let months = now.diff(date, 'months');
            date.add(months, 'months');

            let days = now.diff(date, 'days');
            date.add(days, 'days');

            let hours = now.diff(date, 'hours');
            date.add(hours, 'hours');

            let minutes = now.diff(date, 'minutes');
            date.add(minutes, 'minutes');

            let seconds = now.diff(date, 'seconds');

            return {years, months, days, hours, minutes, seconds}
        },
    }
}
</script>

<style>

</style>
