<template>
    <v-dialog v-model="dialog" width="700" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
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
                                    <!-- IdEmpleado -->
                                    <v-col cols="12" sm="6">
                                        <v-autocomplete dense
                                            :items="meta.medicos"
                                            item-value="IdEmpleado"
                                            item-text="Empleado"
                                            label="Profesional de la Salud"
                                            v-model="form.IdEmpleado"
                                            hide-details="auto"
                                            :error="form.errors.has('IdEmpleado')"
                                            :error-messages="form.errors.get('IdEmpleado')"
                                        ></v-autocomplete>
                                    </v-col>

                                    <!-- SeEnviaAServicio -->
                                    <v-col cols="12" sm="6">
                                        <v-switch demse inset color="green"
                                            v-model="form.SeEnviaAServicio"
                                            label="Se deriva a servicio"
                                            hide-details="auto"
                                            :error="form.errors.has('SeEnviaAServicio')"
                                            :error-messages="form.errors.get('SeEnviaAServicio')"
                                        ></v-switch>
                                    </v-col>

                                    <!-- IdServicioEnvio -->
                                    <v-col cols="12" v-if="form.SeEnviaAServicio">
                                        <v-select dense
                                            :items="meta.servicios"
                                            label="Enviar a Servicio"
                                            v-model="form.IdServicioEnvio"
                                            hide-details="auto"
                                            :error="form.errors.has('IdServicioEnvio')"
                                            :error-messages="form.errors.get('IdServicioEnvio')"
                                        >
                                        </v-select>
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

                                    <v-col cols="12" sm="8">
                                        <v-row>
                                            <!-- IdDocIdentidad -->
                                            <v-col cols="12">
                                                <v-select dense
                                                    :items="meta.documentosIdentidad"
                                                    label="Tipo Documento"
                                                    v-model="form.IdDocIdentidad"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdDocIdentidad')"
                                                    :error-messages="form.errors.get('IdDocIdentidad')"
                                                ></v-select>
                                            </v-col>
                                            <!-- NroDocumento -->
                                            <v-col cols="12">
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

                                            <!-- ApellidosNombres -->
                                            <v-col cols="12">
                                                <v-text-field dense
                                                    label="Apellidos y Nombres"
                                                    v-model="form.ApellidosNombres"
                                                    hide-details="auto"
                                                    :error="form.errors.has('ApellidosNombres')"
                                                    :error-messages="form.errors.get('ApellidosNombres')"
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

                                    <!-- IdMotivoAtencion -->
                                    <v-col cols="12">
                                        <v-autocomplete dense clearable
                                            :items="meta.motivosAtencion"
                                            label="Motivo Atencion"
                                            v-model="form.IdMotivoAtencion"
                                            hide-details="auto"
                                            :error="form.errors.has('IdMotivoAtencion')"
                                            :error-messages="form.errors.get('IdMotivoAtencion')"
                                        ></v-autocomplete>
                                    </v-col>
                                    <!-- FiliacionSIS -->
                                    <v-col cols="12">
                                        <v-alert outlined color="indigo" class="text-center" prominent border="left" v-if="loadingFiliacion">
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
                                        >
                                            <v-row no-gutters>
                                                <v-col cols="12" sm="6">
                                                    ESTABL: {{ filiacion.Establecimiento }}
                                                </v-col>
                                                <v-col cols="12" sm="6">
                                                    DISTRITO: {{ filiacion.DescEESSUbigeo }}
                                                </v-col>

                                                <v-col cols="12" sm="6">
                                                    FORMATO: {{ filiacion.AfiliacionNroFormato }}
                                                </v-col>

                                                <v-col cols="12" sm="6">
                                                    IDSIASIS: {{ filiacion.idSiasis }}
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
                                    <v-icon color="error" left small v-if="form.errors.get(`diagnosticos`)">mdi-alert</v-icon>
                                    Diagnosticos
                                </v-tab>
                                <v-tab href="#tab-anamnesis">
                                    Anamnesis
                                </v-tab>
                            </v-tabs>

                            <v-tabs-items v-model="tab">
                                <v-tab-item value="tab-triaje">
                                    <Triaje :form="form"/>
                                </v-tab-item>
                                <v-tab-item value="tab-diagnosticos">
                                    <Diagnosticos
                                        :form="form"
                                        :subclasificacionesDx="meta.subclasificacionesDx"
                                    />
                                </v-tab-item>
                                <v-tab-item value="tab-anamnesis">
                                    <Anamnesis :form="form"/>
                                </v-tab-item>
                            </v-tabs-items>
                        </v-card>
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
        <BuscarDiagnostico ref="BuscarDiagnostico" @click:select="handleBuscarDiagnostico" />
        <Camara ref="Camara" @capture="handleCamara" />
    </v-dialog>
</template>

<script>
import Triaje from './Triaje.vue'
import Anamnesis from './Anamnesis.vue'
import Diagnosticos from './Diagnosticos.vue'
import Camara from './Camara.vue'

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
    },

    data() {
        return {
            icon: 'mdi-stethoscope',
            title: 'TRIAJE',
            dialog: false,
            saving: false,
            loading: false,
            tab: 'tab-diagnosticos',

            form: new Form({
                IdTriaje: null,
                //SIGNOS VITALES
                Tipo: 1, //'PREADMIN'
                Presion: null,
                Temp: null,
                Peso: null,
                Talla: null,
                Pulso: null,
                Sato2: null,
                Fc: null,
                Fr: null,

                // DATOS ATENCION
                IdTipoServicio: this.IdTipoServicio,
                IdServicio: this.IdServicioIngreso,
                IdServicioEnvio: null,
                IdOrigenAtencion: null,
                IdTipoGravedad: null,
                IdEmpleado: null,
                IdMotivoAtencion: null,
                IdDiagnosticoIngreso: null,
                IdTipoDiagnostico: null,
                DiagnosticoIngreso: null,
                IdSubClasificacionDx: null,
                SeEnviaAServicio: true,

                IdAtencion: null,
                IdVisita: null,

                // PACIENTE
                // SinHistoria: true,
                // IdPaciente: null,
                IdDocIdentidad: 1, //DNI
                NroDocumento: null,
                ApellidosNombres: null,
                IdTipoEdad: 1,
                IdTipoSexo: null,
                Edad: null,

                ApellidoPaterno: null,
                ApellidoMaterno: null,
                PrimerNombre: null,
                SegundoNombre: null,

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
                medicos: [],
                motivosAtencion: [],
                documentosIdentidad: [],
                subclasificacionesDx: [],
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

    computed: {
        hasErrorSV() {
            const errors = this.form.errors.errors
            const fields = ['Presion','Temp','Peso','Talla','Pulso']
            return Object.keys(errors).some(e => fields.includes(e))
        },
    },

    methods: {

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

            if(!this.loadedMeta) await this.getMeta()

            if(action!='create'){
                this.form.fill(item)
                this.consultaFiliacionSis()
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
                const {data} = await this.form.submit(method, url)
                // return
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

        // no usado
        async buscarPaciente() {
            try {
                this.loadingBuscarPaciente = true

                const params = {
                    IdDocIdentidad: this.form.IdDocIdentidad,
                    NroDocumento: this.form.NroDocumento,
                }

                const { data } = await this.form.get('/buscar/persona', {params})
                const paciente = data.data

                if(paciente){
                    this.form.Edad = paciente.Edad
                    this.form.IdTipoEdad = paciente.IdTipoEdad
                    this.form.IdTipoSexo = paciente.IdTipoSexo
                    this.form.ApellidosNombres = [paciente.ApellidoPaterno, paciente.ApellidoMaterno, paciente.PrimerNombre, paciente.SegundoNombre].join(" ")

                    this.consultaFiliacionSis()

                }else{
                    this.form.Edad = null
                    this.form.IdTipoEdad = 1
                    this.form.IdTipoSexo = null
                    this.form.ApellidosNombres = null
                    this.$toast('warning', 'Sin resultados')
                }
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingBuscarPaciente = false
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
                    this.form.ApellidosNombres = [persona.ApellidoMaterno, persona.ApellidoPaterno, persona.Nombres].join(" ")
                    this.consultaFiliacionSis()
                }else {
                    this.toast('warning', 'No se encontraron resultados');
                }
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingBuscarPaciente = false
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
                if(data.status){
                    this.form.IdSiaSis = data.filiacion.idSiasis
                    this.form.CodigoEstablAdscripcion = data.filiacion.CodigoEstablAdscripcion
                    this.filiacion = data.filiacion
                }else {
                    this.form.IdSiasis = null
                    this.form.CodigoEstablAdscripcion = null
                }
            } catch (error) {
                this.$toast('error', 'Error al consultar la filiacion.')
            } finally {
                this.loadingFiliacion = false
            }
        }
    }
}
</script>

<style>

</style>
