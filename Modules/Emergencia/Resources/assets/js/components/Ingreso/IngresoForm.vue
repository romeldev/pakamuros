<template>
    <v-dialog v-model="dialog" width="700" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loadingForm">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }} &nbsp;

                <template v-if="!readonly"><ConsultaFiliacionSis ref="ConsultaFiliacion" @click:accept="handleConsultaFiliacion" show-open-btn /></template>
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <!-- <v-row>
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle>
                                INFORMACION GENERAL
                            </v-card-subtitle>
                            <v-card-text> -->
                                <v-row>
                                    <!-- IdServicioTriaje -->
                                    <v-col cols="12" sm="6">
                                        <v-select dense outlined
                                            :items="meta.serviciosTriaje"
                                            :label="`Servicio Triaje`"
                                            v-model="form.IdServicioTriaje"
                                            hide-details="auto"
                                            :error="form.errors.has('IdServicioTriaje')"
                                            :error-messages="form.errors.get('IdServicioTriaje')"
                                            :readonly="readonly"
                                        ></v-select>
                                    </v-col>

                                    <!-- IdOrigenAtencion -->
                                    <v-col cols="12" sm="6">
                                        <v-select dense outlined
                                            :items="meta.origenes"
                                            label="Origen"
                                            v-model="form.IdOrigenAtencion"
                                            hide-details="auto"
                                            :error="form.errors.has('IdOrigenAtencion')"
                                            :error-messages="form.errors.get('IdOrigenAtencion')"
                                            :readonly="readonly"
                                        ></v-select>
                                    </v-col>

                                    <!-- PACIENTE -->
                                    <!-- IdDocIdentidad -->
                                    <v-col cols="12" sm="6">
                                        <v-select dense outlined
                                            :items="meta.documentosIdentidad"
                                            :label="`Tipo Documento ${form.IdDocIdentidad}`"
                                            v-model="form.IdDocIdentidad"
                                            hide-details="auto"
                                            :error="form.errors.has('IdDocIdentidad')"
                                            :error-messages="form.errors.get('IdDocIdentidad')"
                                            @change="changeDocIdentidad"
                                            :readonly="readonly"
                                        ></v-select>
                                    </v-col>

                                    <!-- NroDocumento -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense outlined
                                            type="search"
                                            label="N° Documento"
                                            v-model="form.NroDocumento"
                                            hide-details="auto"
                                            :error="form.errors.has('NroDocumento')"
                                            :error-messages="form.errors.get('NroDocumento')"
                                            append-icon="mdi-magnify"
                                            @click:append="buscarPersonaReniec()"
                                            @search="buscarPersonaReniec()"
                                            @keyup.enter="buscarPersonaReniec()"
                                            :readonly="loadingBuscarPaciente || readonly"
                                            :loading="loadingBuscarPaciente"
                                            :disabled="readonly"
                                            :clearable="clearable"
                                            @keypress="onlyNumber($event)"
                                        ></v-text-field>
                                    </v-col>

                                    <!-- ApellidoPaterno -->
                                    <v-col cols="6" sm="6">
                                        <v-text-field dense outlined
                                            label="A. Paterno"
                                            v-model="form.ApellidoPaterno"
                                            hide-details="auto"
                                            :error="form.errors.has('ApellidoPaterno')"
                                            :error-messages="form.errors.get('ApellidoPaterno')"
                                            :readonly="readonly"
                                            :clearable="clearable"
                                        ></v-text-field>
                                    </v-col>

                                    <!-- ApellidoMaterno -->
                                    <v-col cols="6" sm="6">
                                        <v-text-field dense outlined
                                            label="A. Materno"
                                            v-model="form.ApellidoMaterno"
                                            hide-details="auto"
                                            :error="form.errors.has('ApellidoMaterno')"
                                            :error-messages="form.errors.get('ApellidoMaterno')"
                                            :readonly="readonly"
                                            :clearable="clearable"
                                        ></v-text-field>
                                    </v-col>

                                    <!-- Nombres -->
                                    <v-col cols="12">
                                        <v-text-field dense outlined
                                            label="Nombres"
                                            v-model="form.Nombres"
                                            hide-details="auto"
                                            :error="form.errors.has('Nombres')"
                                            :error-messages="form.errors.get('Nombres')"
                                            :readonly="readonly"
                                            :clearable="clearable"
                                        ></v-text-field>
                                    </v-col>

                                    <!-- Edad -->
                                    <v-col cols="6" sm="6">
                                        <v-text-field dense outlined
                                            label="Edad"
                                            v-model="form.Edad"
                                            hide-details="auto"
                                            :error="form.errors.has('Edad')"
                                            :error-messages="form.errors.get('Edad')"
                                            :readonly="readonly"
                                            :clearable="clearable"
                                        >
                                            <template slot="append-outer">
                                                <select v-model="form.IdTipoEdad" :disabled="readonly">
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

                                    <!-- IdTipoSexo -->
                                    <v-col cols="6" sm="6">
                                        <v-select dense outlined
                                            :items="meta.sexos"
                                            label="Sexo"
                                            v-model="form.IdTipoSexo"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoSexo')"
                                            :error-messages="form.errors.get('IdTipoSexo')"
                                            :readonly="readonly"
                                        ></v-select>
                                    </v-col>

                                    <!-- FechaNacimiento -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense outlined
                                            type="date" :max="today" 
                                            label="F. Nacimiento"
                                            v-model="form.FechaNacimiento"
                                            hide-details="auto"
                                            :error="form.errors.has('FechaNacimiento')"
                                            :error-messages="form.errors.get('FechaNacimiento')"
                                            :readonly="readonly"
                                            :clearable="clearable"
                                        ></v-text-field>
                                    </v-col>

                                    <!-- Telefono -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense outlined
                                            type="tel"
                                            label="Teléfono"
                                            v-model="form.Telefono"
                                            hide-details="auto"
                                            :error="form.errors.has('Telefono')"
                                            :error-messages="form.errors.get('Telefono')"
                                            :readonly="readonly"
                                            :clearable="clearable"
                                        ></v-text-field>
                                    </v-col>

                                    <!-- AcompanianteNombre -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense outlined
                                            label="Acompañante"
                                            v-model="form.AcompanianteNombre"
                                            hide-details="auto"
                                            :error="form.errors.has('AcompanianteNombre')"
                                            :error-messages="form.errors.get('AcompanianteNombre')"
                                            :readonly="readonly"
                                            :clearable="clearable"
                                        ></v-text-field>
                                    </v-col>

                                    <!-- AcompanianteParentesco -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense outlined
                                            label="Parentesco"
                                            v-model="form.AcompanianteParentesco"
                                            hide-details="auto"
                                            :error="form.errors.has('AcompanianteParentesco')"
                                            :error-messages="form.errors.get('AcompanianteParentesco')"
                                            :readonly="readonly"
                                            :clearable="clearable"
                                        ></v-text-field>
                                    </v-col>

                                    <!-- CodigoAsegurado -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense outlined
                                            label="Código del Asegurado"
                                            v-model="form.Filiacion.CodigoAsegurado"
                                            hide-details="auto"
                                            :error="form.errors.has('CodigoAsegurado')"
                                            :error-messages="form.errors.get('CodigoAsegurado')"
                                            disabled
                                        ></v-text-field>
                                    </v-col>

                                    <!-- FechaRegistro -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense outlined
                                            type="datetime-local"
                                            label="Fecha Ingreso"
                                            v-model="form.FechaRegistro"
                                            hide-details="auto"
                                            :error="form.errors.has('FechaRegistro')"
                                            :error-messages="form.errors.get('FechaRegistro')"
                                            :readonly="readonly"
                                            :clearable="clearable"
                                        ></v-text-field>
                                    </v-col>

                                    <!-- FiliacionSIS -->
                                    <v-col cols="12">
                                        <v-alert
                                            outlined
                                            color="indigo"
                                            prominent
                                            border="left"
                                            v-if="form.Filiacion.idSiasis"
                                            class="mb-0"
                                        >
                                            <v-row no-gutters>
                                                <v-col cols="12">
                                                    <span>
                                                        <v-icon color="indigo">mdi-hospital-building</v-icon>
                                                        {{ form.Filiacion.Establecimiento }}
                                                    </span>
                                                    |
                                                    <span>
                                                        <!-- <v-icon color="indigo">mdi-google-maps</v-icon> -->
                                                        {{ form.Filiacion.DescEESSUbigeo }}
                                                    </span>
                                                </v-col>

                                                <v-col cols="12" sm="6" md="4">
                                                    FORMATO: {{ form.Filiacion.AfiliacionNroFormato }}
                                                </v-col>

                                                <v-col cols="12" sm="6" md="4">
                                                    ID SIASIS: {{ form.Filiacion.idSiasis }}
                                                </v-col>

                                                <v-col cols="12" sm="6" md="4">
                                                    F. Baja: {{ form.Filiacion.Fbaja }}
                                                </v-col>
                                            </v-row>
                                        </v-alert>
                                    </v-col>
                                </v-row>
                            <!-- </v-card-text>
                        </v-card>
                    </v-col>
                </v-row> -->
            </v-card-text>
            <v-card-actions>
                <v-btn color="primary"
                    v-if="form.IdIngreso"
                    @click="generateTicket(form.IdIngreso, '76mm')"
                >
                    <v-icon left>mdi-printer</v-icon>
                    Ticket
                </v-btn>
                <v-spacer></v-spacer>

                <span class="red--text mr-2" v-if="loadingFiliacion">
                    <b>Buscar filiacion...</b>
                </span>

                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                    :disabled="loadingForm"
                >Crear</v-btn>
                <v-btn color="success"
                    @click="onSubmit()"
                    v-if="action=='edit'"
                    :loading="saving"
                    :disabled="loadingForm"
                >Actualizar</v-btn>
                <v-btn color="error"
                    @click="onSubmit()"
                    v-if="action=='delete'"
                    :loading="saving"
                    :disabled="loadingForm"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>

        <Alert ref="Alert"
            @click:accept="handleAlert"
            icon="mdi-printer"
            title="Ticket"
            message="¿Desea imprimer el ticket de Ingreso?"
            close-on-action
        />
    </v-dialog>
</template>

<script>
export default {
    props: {
        IdTipoServicio: { type: Number, require: true },
    },

    data() {
        return {
            icon: 'mdi-file-document',
            title: 'INGRESO',
            dialog: false,
            saving: false,
            loading: false,
            today: new Date().toISOString().substr(0, 10), // Formato YYYY-MM-DD

            form: new Form({
                IdIngreso: null,
                IdServicioTriaje: null,
                IdOrigenAtencion: null,
                IdSiaSis: null,

                // PACIENTE
                IdDocIdentidad: 1, //DNI
                NroDocumento: null,
                ApellidoPaterno: null,
                ApellidoMaterno: null,
                Nombres: null,
                IdTipoEdad: 1,
                IdTipoSexo: null,
                Edad: null,
                FechaRegistro: null,

                FechaNacimiento: null,
                Telefono: null,
                AcompanianteNombre: null,
                AcompanianteParentesco: null,

                Filiacion: {},
            }),

            filiacion: {},
            loadingFiliacion: false,
            paciente: {},

            meta: {
                documentosIdentidad: [],
                edades: [],
                sexos: [],
                serviciosTriaje: [],
                origenes: [],
            },
            loadingMeta: false,
            loadedMeta: false,
            loadingBuscarPaciente: false,

            index: null,
            action: null,
        }
    },

    mounted() {
        // this.openForm('create')
    },

    watch: {
        'form.IdServicioTriaje': function (val) {
            if(this.dialog==true){
                localStorage.setItem('IdServicioTriaje', val)
            }
        },
    },

    computed: {
        loadingForm() {
            return ( this.loadingMeta || this.loading);
        },
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        }
    },

    methods: {
        handleAlert({payload}) {
            // console.log('handleAlert', payload)
            this.generateTicket(payload.IdIngreso)
        },
        onlyNumber(event) {
            const charCode = event.which ? event.which : event.keyCode;

            // Permitir números (0-9) y guion (-)
            if (
                (charCode < 48 || charCode > 57)// no es número
            ) {
                event.preventDefault();
            }
        },

        generateTicket(IdIngreso) {
            const url = `/emergencia/ingresos/${IdIngreso}/ticket`
            window.open(url,'_blank');
        },

        changeDocIdentidad() {
            if(this.form.IdDocIdentidad==0) { // Sin Documento
                this.form.NroDocumento = 'NN'
                this.form.ApellidoPaterno = 'NN'
                this.form.ApellidoMaterno = 'NN'
                this.form.Nombres = 'NN'
            }else {
                this.form.NroDocumento = null
                this.form.ApellidoPaterno = null
                this.form.ApellidoMaterno = null
                this.form.Nombres = null
            }

            this.form.Edad = null
            this.form.FechaNacimiento = null
            this.form.Filiacion = {}
        },

        async openForm({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) await this.getMeta()

            if(action!='create'){
                const itemTmp = JSON.parse(JSON.stringify(item))
                itemTmp.FechaRegistro = itemTmp.FechaRegistro? this.$moment(itemTmp.FechaRegistro).format('YYYY-MM-DD\THH:mm'): null
                this.form.fill(itemTmp)
                this.form.FechaNacimiento = this.$moment(itemTmp.FechaNacimiento).format('YYYY-MM-DD')
            }else {
                this.form.IdServicioTriaje = localStorage.getItem('IdServicioTriaje')? parseInt(localStorage.getItem('IdServicioTriaje')) : null
                this.form.FechaRegistro = this.$moment().format('YYYY-MM-DD\THH:mm')
            }
        },

        closeForm(){
            this.dialog = false
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.paciente = {}
        },

        async onSubmit(){

            this.saving = true
            this.action == 'create' ? await this.validarUnicoIngresoEnElDiaAlServicio() : ''
            if(this.action == 'create' && this.validarUnicoIngreso.exist){
                const message = `El Paciente ya tiene ingreso durante el día, N° Cuenta: ${this.validarUnicoIngreso.data.cuenta.IdCuentaAtencion}`
                this.$store.dispatch("SHOW_CONFIRM", {
                    title: "",
                    message: message,
                    callback: () => {
                        this.submit()
                    },
                });
            }else  await this.submit()
            this.saving = false
        },

        async submit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/ingresos`: `/emergencia/ingresos/${this.form.IdIngreso}`
                const { data } = await this.form.submit(method, url)

                // return

                if( this.action== 'create'){
                    this.$toast('success', 'Ingreso Registrada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                    // this.$refs.Alert.open({ payload: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Ingreso Actualizada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Ingreso Eliminada!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                this.closeForm()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                this.medicosIngreso = []

                const params = {
                    service: 'getMetaIngresoForm',
                    IdTipoServicio: this.IdTipoServicio,
                }
                const {data} = await this.form.get('/emergencia/common', {params})
                this.meta = data

                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                }
                const {data} = await this.form.get('/emergencia/ingresos', {params})
                this.items = data.data
                this.totalItems = data.meta.total
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async buscarPersonaReniec() {
            try {
                this.loadingBuscarPaciente = true

                const params = {
                    IdDocIdentidad: this.form.IdDocIdentidad,
                    NroDocumento: this.form.NroDocumento,
                }
                // const { data } = await this.form.get('/buscar/persona-reniec', {params})
                const { data } = await this.form.get('/buscar/identidad', {params})

                const persona = data.data

                if(persona) {
                    this.form.Edad = persona.Edad
                    this.form.IdTipoEdad = persona.IdTipoEdad ?? 1
                    this.form.IdTipoSexo = persona.IdTipoSexo
                    this.form.ApellidoPaterno = persona.ApellidoPaterno
                    this.form.ApellidoMaterno = persona.ApellidoMaterno
                    this.form.Nombres = [persona.PrimerNombre, persona.SegundoNombre, persona.TercerNombre].join(' ')

                    this.form.FechaNacimiento = persona.FechaNacimiento? this.$moment(persona.FechaNacimiento).format('YYYY-MM-DD'): null
                    this.consultaFiliacionSis()
                }else {
                    this.$toast('warning', 'No se encontraron resultados');
                }
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingBuscarPaciente = false
            }
        },

        handleConsultaFiliacion(data) {
            if(data.status){
                const filiacion = data.filiacion
                this.form.IdSiaSis = filiacion.idSiasis
                this.form.CodigoEstablAdscripcion = filiacion.CodigoEstablAdscripcion
                this.form.Filiacion = filiacion
                this.form.CodigoAsegurado = filiacion.CodigoAsegurado
                this.$refs.ConsultaFiliacion.closeForm()
            }else{
                this.form.IdSiasis = null
                this.form.CodigoEstablAdscripcion = null
                this.form.Filiacion = {}
            }
        },

        async consultaFiliacionSis(){
            try {
                this.form.Filiacion = {}
                this.loadingFiliacion = true
                this.$refs.ConsultaFiliacion.form.TipoBusqueda = 'PorDocumento'
                this.$refs.ConsultaFiliacion.form.TipoDocumento = this.getCodigoSIS(this.form.IdDocIdentidad) ?? this.form.IdDocIdentidad 
                this.$refs.ConsultaFiliacion.form.NroDocumento = this.form.NroDocumento
                await this.$refs.ConsultaFiliacion.getData();
                this.$refs.ConsultaFiliacion.clickAccept();
            } catch (error) {
                this.$toast('error', 'Error al consultar la filiacion.')
            } finally {
                this.loadingFiliacion = false
            }
        },

        getCodigoSIS($value){
            const doc = this.meta.documentosIdentidad.find(doc => doc.value == $value)
            return doc.codigoSis
        },

        async validarUnicoIngresoEnElDiaAlServicio(){
            try {
                const params = {
                NroDocumento: this.form.NroDocumento,
                IdDocIdentidad: this.form.IdDocIdentidad,   
            }
            const { data } = await axios.get(`/emergencia/admisiones/buscar/unico-ingreso`,{params})
            this.validarUnicoIngreso = data
                
            } catch (error) {
                this.$toast('error', error.message)
                this.saving = false
            } finally{
            }
            
        },
    }
}
</script>

<style>

</style>
