<template>
    <v-dialog v-model="dialog" width="700" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>

                <v-btn color="info" outlined small class="mr-3" @click="openConsultaFiliacion()">
                    <v-icon left>mdi-magnify</v-icon>
                    FILIACION
                </v-btn>

                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- INFO -->
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle>
                                INFORMACION GENERAL
                            </v-card-subtitle>
                            <v-card-text>
                                <v-row>
                                    <!-- ServicioTriajeId -->
                                    <v-col cols="12">
                                        <v-select dense
                                            :items="meta.serviciosTriaje"
                                            label="Servicio Triaje"
                                            v-model="form.IdServicioTriaje"
                                            hide-details="auto"
                                            :error="form.errors.has('IdServicioTriaje')"
                                            :error-messages="form.errors.get('IdServicioTriaje')"
                                            @change="changeServicioTriaje"
                                        ></v-select>
                                    </v-col>

                                    <!-- IdEmpleado -->
                                    <v-col cols="12" sm="6">
                                        <v-autocomplete dense
                                            :items="medicos"
                                            label="Profesional de la Salud"
                                            v-model="form.IdEmpleado"
                                            hide-details="auto"
                                            :error="form.errors.has('IdEmpleado')"
                                            :error-messages="form.errors.get('IdEmpleado')"
                                            :loading="loadingMedicos"
                                        ></v-autocomplete>
                                    </v-col>

                                    <!-- IdResponsable -->
                                    <v-col cols="12" sm="6">
                                        <v-autocomplete dense
                                            :items="meta.responsablesTriaje"
                                            label="Responsable"
                                            v-model="form.IdResponsable"
                                            hide-details="auto"
                                            :error="form.errors.has('IdResponsable')"
                                            :error-messages="form.errors.get('IdResponsable')"
                                        ></v-autocomplete>
                                    </v-col>

                                    <!-- TipoAtencion -->
                                    <v-col cols="12" sm="6">
                                        <v-select dense
                                            :items="meta.tiposAtencion"
                                            label="Atencion"
                                            v-model="form.TipoAtencion"
                                            hide-details="auto"
                                            :error="form.errors.has('TipoAtencion')"
                                            :error-messages="form.errors.get('TipoAtencion')"
                                            @change="changeTipoAtencion"
                                        ></v-select>
                                    </v-col>

                                    <!-- IdServicio -->
                                    <v-col cols="12" v-show="seDerivaAServicio">
                                        <v-select dense
                                            :items="meta.servicios"
                                            :label="`Enviar a Servicio`"
                                            v-model="form.IdServicio"
                                            hide-details="auto"
                                            :error="form.errors.has('IdServicio')"
                                            :error-messages="form.errors.get('IdServicio')"
                                            @change="changeServicio"
                                        ></v-select>
                                    </v-col>

                                    <!-- IdCama -->
                                    <v-col cols="12" v-show="servicioRequiereCama">
                                        <v-select dense
                                            :items="camas"
                                            label="Cama"
                                            v-model="form.IdCama"
                                            hide-details="auto"
                                            :error="form.errors.has('IdCama')"
                                            :error-messages="form.errors.get('IdCama')"
                                            :loading="loadingCamas"
                                        ></v-select>
                                    </v-col>

                                    <!-- IdOrigenAtencion -->
                                    <v-col cols="12" sm="6">
                                        <v-select dense
                                            :items="meta.origenes"
                                            label="Origen"
                                            v-model="form.IdOrigenAtencion"
                                            hide-details="auto"
                                            :error="form.errors.has('IdOrigenAtencion')"
                                            :error-messages="form.errors.get('IdOrigenAtencion')"
                                        ></v-select>
                                    </v-col>

                                    <!-- IdTipoGravedad -->
                                    <v-col cols="12" sm="6">
                                        <v-select dense
                                            :items="meta.gravedades"
                                            label="Gravedad"
                                            v-model="form.IdTipoGravedad"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoGravedad')"
                                            :error-messages="form.errors.get('IdTipoGravedad')"
                                        ></v-select>
                                    </v-col>

                                    <!-- IdCausaExternaMorbilidad -->
                                    <v-col cols="12" sm="6">
                                        <v-select dense
                                            :items="meta.causasEM"
                                            label="Causa de Morbilidad"
                                            v-model="form.IdCausaExternaMorbilidad"
                                            hide-details="auto"
                                            :error="form.errors.has('IdCausaExternaMorbilidad')"
                                            :error-messages="form.errors.get('IdCausaExternaMorbilidad')"
                                        ></v-select>
                                    </v-col>

                                    <!-- Paciente -->
                                    <v-col cols="12" sm="8">
                                        <v-row>
                                            <!-- IdDocIdentidad -->
                                            <v-col cols="12" sm="6">
                                                <v-select dense
                                                    :items="meta.documentosIdentidad"
                                                    label="Tipo Documento"
                                                    v-model="form.IdDocIdentidad"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdDocIdentidad')"
                                                    :error-messages="form.errors.get('IdDocIdentidad')"
                                                    @change="changeDocIdentidad"
                                                ></v-select>
                                            </v-col>
                                            <!-- NroDocumento -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense type="search"
                                                    label="N° Documento"
                                                    v-model="form.NroDocumento"
                                                    hide-details="auto"
                                                    :error="form.errors.has('NroDocumento')"
                                                    :error-messages="form.errors.get('NroDocumento')"
                                                    append-icon="mdi-magnify"
                                                    @click:append="buscarPersonaReniec()"
                                                    @search="buscarPersonaReniec()"
                                                    :readonly="loadingBuscarPaciente"
                                                    :loading="loadingBuscarPaciente"
                                                ></v-text-field>
                                            </v-col>

                                            <!-- ApellidoPaterno -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense
                                                    label="A.Paterno"
                                                    v-model="form.ApellidoPaterno"
                                                    hide-details="auto"
                                                    :error="form.errors.has('ApellidoPaterno')"
                                                    :error-messages="form.errors.get('ApellidoPaterno')"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- ApellidoMaterno -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense
                                                    label="A.Materno"
                                                    v-model="form.ApellidoMaterno"
                                                    hide-details="auto"
                                                    :error="form.errors.has('ApellidoMaterno')"
                                                    :error-messages="form.errors.get('ApellidoMaterno')"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- Nombres -->
                                            <v-col cols="12">
                                                <v-text-field dense
                                                    label="Nombres"
                                                    v-model="form.Nombres"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Nombres')"
                                                    :error-messages="form.errors.get('Nombres')"
                                                ></v-text-field>
                                            </v-col>

                                            <!-- Edad -->
                                            <v-col cols="12" sm="6">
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

                                            <!-- IdTipoSexo -->
                                            <v-col cols="12" sm="6">
                                                <v-select dense
                                                    :items="meta.sexos"
                                                    label="Sexo"
                                                    v-model="form.IdTipoSexo"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoSexo')"
                                                    :error-messages="form.errors.get('IdTipoSexo')"
                                                ></v-select>
                                            </v-col>
                                        </v-row>
                                    </v-col>

                                    <!-- Foto -->
                                    <v-col cols="12" sm="4">
                                        <v-card width="150px" class="mx-auto" min-height="200" outlined>
                                            <img v-if="form.Foto" :src="form.Foto"  width="100%">
                                            <v-btn color="blue" dark small absolute top right fab @click="openCamara()" v-if="!form.Foto">
                                                <v-icon>mdi-camera</v-icon>
                                            </v-btn>
                                            <v-btn color="grey" dark small absolute top right fab @click="removeFoto()" v-else>
                                                <v-icon>mdi-delete</v-icon>
                                            </v-btn>
                                        </v-card>
                                    </v-col>

                                    <!-- FechaNacimiento -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense
                                            type="date"
                                            label="F.Nacimiento"
                                            v-model="form.FechaNacimiento"
                                            hide-details="auto"
                                            :error="form.errors.has('FechaNacimiento')"
                                            :error-messages="form.errors.get('FechaNacimiento')"
                                        ></v-text-field>
                                    </v-col>

                                    <!-- Telefono -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense
                                            type="tel"
                                            label="Telefono"
                                            v-model="form.Telefono"
                                            hide-details="auto"
                                            :error="form.errors.has('Telefono')"
                                            :error-messages="form.errors.get('Telefono')"
                                        ></v-text-field>
                                    </v-col>

                                    <!-- Acompaniante -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense
                                            label="Acompañante"
                                            v-model="form.Acompaniante"
                                            hide-details="auto"
                                            :error="form.errors.has('Acompaniante')"
                                            :error-messages="form.errors.get('Acompaniante')"
                                        ></v-text-field>
                                    </v-col>

                                    <!-- AcompanianteParentesco -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense
                                            label="Parentesco"
                                            v-model="form.AcompanianteParentesco"
                                            hide-details="auto"
                                            :error="form.errors.has('AcompanianteParentesco')"
                                            :error-messages="form.errors.get('AcompanianteParentesco')"
                                        ></v-text-field>
                                    </v-col>



                                    <!-- IdMotivoAtencion -->
                                    <v-col cols="12">
                                        <v-textarea dense rows="2"
                                            label="Motivo de Consulta"
                                            v-model="form.MotivoConsulta"
                                            hide-details="auto"
                                            :error="form.errors.has('MotivoConsulta')"
                                            :error-messages="form.errors.get('MotivoConsulta')"
                                        ></v-textarea>
                                    </v-col>

                                    <!-- FiliacionSIS -->
                                    <v-col cols="12">
                                        <v-alert outlined color="indigo" prominent border="left"
                                            v-if="loadingFiliacion"
                                            class="mb-0 text-center"
                                        >
                                            <span class="text-h6">
                                                   Buscando Filiacion SIS...
                                                </span>
                                        </v-alert>

                                        <v-alert
                                            outlined
                                            color="indigo"
                                            prominent
                                            border="left"
                                            v-if="filiacion.idSiasis"
                                            class="mb-0"
                                        >
                                            <v-row no-gutters>
                                                <v-col cols="12">
                                                    <span>
                                                        <v-icon color="indigo">mdi-hospital-building</v-icon>
                                                        {{ filiacion.Establecimiento }}
                                                    </span>
                                                    |
                                                    <span>
                                                        <!-- <v-icon color="indigo">mdi-google-maps</v-icon> -->
                                                        {{ filiacion.DescEESSUbigeo }}
                                                    </span>
                                                </v-col>

                                                <v-col cols="12" sm="6" md="4">
                                                    FORMATO: {{ filiacion.AfiliacionNroFormato }}
                                                </v-col>

                                                <v-col cols="12" sm="6" md="4">
                                                    IDSIASIS: {{ filiacion.idSiasis }}
                                                </v-col>

                                                <v-col cols="12" sm="6" md="4">
                                                    F.Baja: {{ filiacion.Fbaja }}
                                                </v-col>
                                            </v-row>
                                        </v-alert>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>

                    <!-- TRIAJE y ANAMNESIS -->
                    <v-col cols="12">
                        <v-card outlined>
                            <v-tabs v-model="tab" background-color="info" dark>
                                <v-tab href="#tab-triaje">
                                    <v-icon color="error" left small v-if="hasErrorSV">mdi-alert</v-icon>
                                    Triaje
                                </v-tab>
                                <v-tab href="#tab-diagnosticos">
                                    <v-icon color="error" left small v-if="hasErrorDiagnosticos">mdi-alert</v-icon>
                                    Diagnosticos
                                </v-tab>
                            </v-tabs>

                            <v-tabs-items v-model="tab">
                                <v-tab-item value="tab-triaje">
                                    <Triaje :form="form"
                                        :valoresNormalesAll="meta.valoresNormales"
                                    />
                                </v-tab-item>
                                <v-tab-item value="tab-diagnosticos">
                                    <Diagnosticos
                                        :form="form"
                                        :subclasificacionesDx="meta.subclasificacionesDx"
                                    />
                                </v-tab-item>
                            </v-tabs-items>
                        </v-card>
                    </v-col>

                    <v-col cols="12">
                        <Historial ref="Historial"
                            :IdDocIdentidad="form.IdDocIdentidad"
                            :NroDocumento="form.NroDocumento"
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
        <ConsultaFiliacionSis ref="ConsultaFiliacion" @click:accept="handleConsultaFiliacion" />
        <BuscarDiagnostico ref="BuscarDiagnostico" @click:select="handleBuscarDiagnostico" />
        <Camara ref="Camara" @capture="handleCamara" />
    </v-dialog>
</template>

<script>
import Triaje from './Triaje.vue'
import Anamnesis from './Anamnesis.vue'
import Diagnosticos from './Diagnosticos.vue'
import Camara from './Camara.vue'
import Historial from './Historial.vue'

export default {

    props: {
        IdTipoServicio: {
            type: Number,
            require: true
        },
        IdServicioIngreso: {
            type: Number,
            require: true
        },
    },

    components: {
        Triaje,
        Anamnesis,
        Diagnosticos,
        Camara,
        Historial,
    },

    data() {
        return {
            icon: 'mdi-stethoscope',
            title: 'TRIAJE',
            dialog: false,
            saving: false,
            loading: false,
            tab: 'tab-triaje',
            // tab: 'tab-diagnosticos',

            form: new Form({
                IdServicioTriaje: null,

                IdTriaje: null,

                // DATOS ATENCION
                IdTipoServicio: this.IdTipoServicio,
                IdServicio: null,
                IdCama: null,
                IdOrigenAtencion: null,
                IdTipoGravedad: null,
                IdEmpleado: null,
                IdResponsable: null,
                IdMotivoAtencion: null,
                IdDiagnosticoIngreso: null,
                IdTipoDiagnostico: null,
                DiagnosticoIngreso: null,
                IdSubClasificacionDx: null,

                IdAtencion: null,
                IdVisita: null,

                // PACIENTE
                IdDocIdentidad: 1, //DNI
                NroDocumento: null,
                ApellidoPaterno: null,
                ApellidoMaterno: null,
                Nombres: null,
                IdTipoEdad: 1,
                IdTipoSexo: null,
                Edad: null,

                ApellidoPaterno: null,
                ApellidoMaterno: null,
                PrimerNombre: null,
                SegundoNombre: null,

                //SIGNOS VITALES
                Tipo: 1, //'PREADMIN'
                // Presion: null, //deprecated
                Temp: null,
                Peso: null,
                Talla: null,
                Pulso: null,
                Sato2: null,
                Fc: null,
                Fr: null,
                PresionSistolica: null,
                PresionDiastolica: null,

                // ANAMNESIS
                MotivoConsulta: null,
                TiempoEnfermedad: null,
                Relato: null,
                Antecedentes: null,
                EFGeneral: null,
                EFRespiratorio: null,
                EFCardiovascular: null,
                EFAbdomen: null,
                EFNeurologico: null,
                EFGenitorurinario: null,
                EFLocomotor: null,
                EFOtros: null,
                Evolucion: null,

                diagnosticos: [],

                IdSiaSis: null,
                CodigoEstablAdscripcion: null,

                Foto: null,
                TipoAtencion: null, // derivacion a servicio
                IdCama: null,


                // New
                FechaNacimiento: null,
                AcompanianteParentesco: null,
                Acompaniante: null,
                Telefono: null,
                IdCausaExternaMorbilidad: null,
                Observacion: null,
            }),

            filiacion: {

            },

            loadingFiliacion: false,

            paciente: {},

            meta: {
                origenes: [],
                edades: [],
                sexos: [],
                gravedades: [],
                servicios: [],
                serviciosTriaje: [],
                motivosAtencion: [],
                documentosIdentidad: [],
                subclasificacionesDx: [],
                tiposAtencion: [],
                valoresNormales: [],
                causasEM: [],
                responsablesTriaje: [],
            },

            loadingMeta: false,
            loadedMeta: false,
            loadingBuscarPaciente: false,

            camas: [],
            loadingCamas: false,

            index: null,
            action: null,


            medicos: [],
            loadingMedicos: false,
        }
    },

    mounted() {
        // this.openForm('create')
    },

    computed: {

        loadingForm() {
            return ( this.loadingMeta || this.loading);
        },

        seDerivaAServicio() {
            return this.form.TipoAtencion == 2
        },

        hasErrorSV() {
            const errors = this.form.errors.errors
            const fields = ['PresionDiastolica', 'PresionSistolica', 'Temp','Peso','Talla','Pulso']
            return Object.keys(errors).some(e => fields.includes(e))
        },

        hasErrorAnamnesis() {
            const errors = this.form.errors.errors
            const fields = ['MotivoConsulta']
            return Object.keys(errors).some(e => fields.includes(e))
        },

        hasErrorDiagnosticos() {
            const errors = this.form.errors.errors
            const fields = ['diagnosticos']
            const hasError =  Object.keys(errors).some(e => fields.includes(e))
            if(hasError) return true
            return Object.keys(errors).filter( error => error.includes('diagnosticos.')).length > 0
        },

        servicioRequiereCama() {
            if(!this.form.IdServicio) return false
            const servicio = this.meta.servicios.find(x => x.value== this.form.IdServicio)
            if(!servicio) return false
            return servicio.EsObservacionEmergencia
        },

        _motivosAtencion() {
            console.log(this.form.IdTipoGravedad)
            return this.meta.motivosAtencion.filter(x => x.IdPrioridad == this.form.IdTipoGravedad)
        }
    },

    methods: {
        async changeServicioTriaje () {
            this.form.IdEmpleado = null
            await this.getMedicosPorServicio(this.form.IdServicioTriaje)

            //settear medico autenticado
            const IdEmpleadoMedico = this.$store.getters.GET_USER_ID
            const foundEmpleadoMedico = this.medicos.find(x => x.value==IdEmpleadoMedico)
            if( foundEmpleadoMedico) {
                this.form.IdEmpleado = IdEmpleadoMedico
            }
        },

        openConsultaFiliacion() {
            this.$refs.ConsultaFiliacion.openForm()
        },

        changeTipoAtencion() {
            this.form.IdServicio = null
            // if( this.form.TipoAtencion==1) { //consulta rapida
            //     this.form.IdServicio = this.form.IdServicioTriaje
            // }
            this.changeServicio()
        },

        changeServicio() {
            this.form.IdCama = null
            this.camas = []
            if(this.servicioRequiereCama){
                this.getCamasPorServicio()
            }
        },

        changeDocIdentidad() {
            this.form.NroDocumento = null
            this.form.ApellidoPaterno = null
            this.form.ApellidoMaterno = null
            this.form.Nombres = null
            this.filiacion = {}
            this.$refs.Historial.clearItems()
        },

        removeFoto() {
            this.form.Foto = null
            this.$refs.Camara.onClose()
        },

        handleCamara(data) {
            const img = data.img
            this.form.Foto = data.img
            this.$refs.Camara.onClose()
        },

        openCamara() {
            this.$refs.Camara.openCamera()
        },

        openBuscarDiagnostico() {
            this.$refs.BuscarDiagnostico.openForm()
        },

        handleBuscarDiagnostico(data){
            // console.log('handleBuscarDiagnostico', data)
            this.form.IdDiagnosticoIngreso = data.IdDiagnostico
            this.form.DiagnosticoIngreso = data.CodigoCIE10+' - '+data.Descripcion
            this.$refs.BuscarDiagnostico.closeForm()
        },

        async openForm({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.filiacion = {}
            this.tab = 'tab-triaje'

            this.$nextTick( () =>  {
                this.$refs.Historial.clearItems()
            })

            if(!this.loadedMeta) await this.getMeta()

            if(action!='create'){
                this.loading = true
                const {data} = await this.form.get(`/emergencia/triajes/${item.IdTriaje}`)
                this.loading = false
                this.form.fill(data.data)

                this.getMedicosPorServicio(this.form.IdServicioTriaje)

                if(this.servicioRequiereCama){
                    this.getCamasPorServicio()
                }

                this.$nextTick( () =>  {
                    this.$refs.Historial.getData()
                })
            }
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
            this.tab = 'tab-triaje'
            this.paciente = {}
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/triajes`: `/emergencia/triajes/${this.form.IdTriaje}`
                const { data } = await this.form.submit(method, url)
                return
                if( this.action== 'create'){
                    this.$toast('success', 'Triaje Registrado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Triaje Actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Triaje Eliminado!')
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
                    service: 'getMetaTriajeForm',
                    IdTipoServicio: this.IdTipoServicio,
                    IdServicioIngreso: this.IdServicioIngreso,
                    IdClasificacionDx: 2,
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

        async getCamasPorServicio() {
            try {
                this.loadingCamas = true
                const data = await this.$store.dispatch('repo/main/camasPorServicio', {
                    IdServicio: this.form.IdServicio
                })

                this.camas = data.map( x => {
                    const disabled = x.IdPaciente==this.form.IdPaciente? false: (x.IdEstadoCama!=1)
                    const paciente = disabled? [x.ApellidoPaterno, x.ApellidoMaterno, x.PrimerNombre].join(" "): ""
                    return {
                        ...x,
                        value: x.IdCama,
                        text: x.Codigo+( paciente? ' - '+paciente: ''),
                        // disabled: disabled
                    }
                })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingCamas = false
            }
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                }
                const {data} = await this.form.get('/emergencia/triajes', {params})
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
                    NroDocumento: this.form.NroDocumento,
                }
                const { data } = await this.form.get('/buscar/persona-reniec', {params})

                if(data.status) {
                    const persona = data.data
                    this.form.Edad = persona.Edad
                    this.form.IdTipoEdad = persona.IdTipoEdad
                    this.form.IdTipoSexo = persona.IdTipoSexo
                    this.form.ApellidoPaterno = persona.ApellidoPaterno
                    this.form.ApellidoMaterno = persona.ApellidoMaterno
                    this.form.Nombres = persona.Nombres

                    this.form.FechaNacimiento = persona.FechaNacimiento
                    this.consultaFiliacionSis()
                    this.$refs.Historial.getData()
                }else {
                    this.toast('warning', 'No se encontraron resultados');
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
                this.filiacion = filiacion

                this.$refs.ConsultaFiliacion.closeForm()
            }else{
                this.form.IdSiasis = null
                this.form.CodigoEstablAdscripcion = null
                this.filiacion = {}
            }
        },

        async consultaFiliacionSis(){
            try {
                this.filiacion = {}
                this.loadingFiliacion = true
                const params = {
                    TipoBusqueda: 'PorDocumento',
                    TipoDocumento: this.form.IdDocIdentidad,
                    NroDocumento: this.form.NroDocumento,
                }
                const { data } = await axios.get('/buscar/filiacion-sis', {params})

                this.handleConsultaFiliacion(data)
                // if(data.status){
                //     this.form.IdSiaSis = data.filiacion.idSiasis
                //     this.form.CodigoEstablAdscripcion = data.filiacion.CodigoEstablAdscripcion
                //     this.filiacion = data.filiacion
                // }else {
                //     this.form.IdSiasis = null
                //     this.form.CodigoEstablAdscripcion = null
                // }
            } catch (error) {
                this.$toast('error', 'Error al consultar la filiacion.')
            } finally {
                this.loadingFiliacion = false
            }
        },

        async getMedicosPorServicio(IdServicio) {
            try {
                this.loadingMedicos = true
                this.medicos = []
                const items = await this.$store.dispatch('repo/main/medicosPorServicio', {IdServicio})
                this.medicos = items.map( x => {
                    return {
                        value: x.IdEmpleado,
                        text: x.Empleado
                    }
                })
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al cargar los medicos del servicio')
            } finally {
                this.loadingMedicos = false
            }
        },

        // deprecated
        async getValoresNormales() {
            try {
                this.loadingValoresNormales = true
                const params = {
                    IdTipoSexo: this.form.IdTipoSexo,
                    IdTipoEdad: this.form.IdTipoEdad,
                    Edad: this.form.Edad,
                }
                const {data} = await axios.get('/emergencia/triajes/valores/normales', {params})
                this.valoresNormales = data.data
                this.valoresNormalesAll = data.data2
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo obtener los valores normales')
            } finally {
                this.loadingValoresNormales = false
            }
        },
    }
}
</script>

<style>

</style>
