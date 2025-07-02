<template>
    <v-dialog v-model="dialog" scrollable width="800" persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- DATOS HISTORIA -->
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle class="pt-2 pb-2 d-flex white--text" dark style="background-color: #144c6f">
                                DATOS HISTORIA</v-card-subtitle>
                            <v-divider class="ma-0"></v-divider>
                            <v-card-text>
                                <v-row dense>
                                    <!-- IdDocIdentidad -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-select dense outlined
                                            :items="meta.documentos"
                                            label="Tipo Documento"
                                            v-model="form.IdDocIdentidad"
                                            hide-details="auto"
                                            :error="form.errors.has('IdDocIdentidad')"
                                            :error-messages="form.errors.get('IdDocIdentidad')"
                                            :readonly="readonly"
                                        ></v-select>
                                    </v-col>
                                    <!-- NroDocumento -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-text-field dense outlined
                                            label="N° Documento"
                                            v-model="form.NroDocumento"
                                            hide-details="auto"
                                            :error="form.errors.has('NroDocumento')"
                                            :error-messages="form.errors.get('NroDocumento')"
                                            append-icon="mdi-magnify"
                                            @click:append="searchPaciente()"
                                            @keyup.enter="searchPaciente()"
                                            @keypress="onlyNumber($event)"
                                            :loading="searching"
                                            :disabled="searching || readonly"
                                        ></v-text-field>
                                    </v-col>

                                    <!-- IdTipoNumeracion -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-select dense outlined
                                            :items="meta.numeraciones"
                                            type="number"
                                            label="Tipo"
                                            v-model="form.IdTipoNumeracion"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoNumeracion')"
                                            :error-messages="form.errors.get('IdTipoNumeracion')"
                                            disabled
                                        ></v-select>
                                        <!-- :disabled="!isNew" -->
                                    </v-col>
                                    <!-- NroHistoriaClinica -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-text-field dense
                                            label="Numero" outlined
                                            v-model="form.NroHistoriaClinica"
                                            hide-details="auto"
                                            :error="form.errors.has('NroHistoriaClinica')"
                                            :error-messages="form.errors.get('NroHistoriaClinica')"
                                            :disabled="!esHistoriaManual"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- FechaCreacion -->
                                    <v-col cols="12" sm="6" md="4">
                                        <v-text-field dense
                                            type="date" outlined
                                            label="Fecha de Creación"
                                            v-model="form.FechaCreacion"
                                            hide-details="auto"
                                            :error="form.errors.has('FechaCreacion')"
                                            :error-messages="form.errors.get('FechaCreacion')"
                                            :disabled="!esHistoriaManual"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- nn -->
                                    <!-- <v-col cols="12" sm="6" md="4">
                                        <v-checkbox dense
                                            label="No Identificado"
                                            v-model="form.nn"
                                            hide-details="auto"
                                            :error="form.errors.has('nn')"
                                            :error-messages="form.errors.get('nn')"
                                        ></v-checkbox>
                                    </v-col> -->
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <!-- DATOS PACIENTE -->
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle class="pt-2 pb-2 d-flex white--text" dark style="background-color: #144c6f">
                                DATOS PACIENTE</v-card-subtitle>
                            <v-divider class="ma-0"></v-divider>
                            <v-card-text>
                                        <v-row dense>
                                            <!-- ApellidoPaterno -->
                                            <v-col cols="12" sm="6" md="4">
                                                <v-text-field dense outlined
                                                    label="Apellido Paterno"
                                                    v-model="form.ApellidoPaterno"
                                                    hide-details="auto"
                                                    :error="form.errors.has('ApellidoPaterno')"
                                                    :error-messages="form.errors.get('ApellidoPaterno')"
                                                    :readonly="readonly"
                                                    :clearable="clearable"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- ApellidoMaterno -->
                                            <v-col cols="12" sm="6" md="4">
                                                <v-text-field dense outlined
                                                    label="Apellido Materno"
                                                    v-model="form.ApellidoMaterno"
                                                    hide-details="auto"
                                                    :error="form.errors.has('ApellidoMaterno')"
                                                    :error-messages="form.errors.get('ApellidoMaterno')"
                                                    :readonly="readonly"
                                                    :clearable="clearable"
                                                ></v-text-field>
                                            </v-col>


                                            <!-- PrimerNombre -->
                                            <v-col cols="12" sm="6" md="4">
                                                <v-text-field dense outlined
                                                    label="Primer Nombre"
                                                    v-model="form.PrimerNombre"
                                                    hide-details="auto"
                                                    :error="form.errors.has('PrimerNombre')"
                                                    :error-messages="form.errors.get('PrimerNombre')"
                                                    :readonly="readonly"
                                                    :clearable="clearable"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- SegundoNombre -->
                                            <v-col cols="12" sm="6" md="4">
                                                <v-text-field dense outlined
                                                    label="Segundo Nombre"
                                                    v-model="form.SegundoNombre"
                                                    hide-details="auto"
                                                    :error="form.errors.has('SegundoNombre')"
                                                    :error-messages="form.errors.get('SegundoNombre')"
                                                    :readonly="readonly"
                                                    :clearable="clearable"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- TercerNombre -->
                                            <v-col cols="12" sm="6" md="4">
                                                <v-text-field dense outlined
                                                    label="Tercer Nombre"
                                                    v-model="form.TercerNombre"
                                                    hide-details="auto"
                                                    :error="form.errors.has('TercerNombre')"
                                                    :error-messages="form.errors.get('TercerNombre')"
                                                    :readonly="readonly"
                                                    :clearable="clearable"
                                                ></v-text-field>
                                            </v-col>

                                            <!-- IdTipoSexo -->
                                            <v-col cols="12" sm="6" md="4">
                                                <v-select dense outlined
                                                    :items="meta.sexos"
                                                    label="Sexo"
                                                    v-model="form.IdTipoSexo"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoSexo')"
                                                    :error-messages="form.errors.get('IdTipoSexo')"
                                                    :readonly="readonly"
                                                    :clearable="clearable"
                                                ></v-select>
                                            </v-col>

                                            <!-- FechaNacimiento -->
                                            <v-col cols="12" sm="6" md="4">
                                                <v-text-field dense
                                                    type="date" outlined
                                                    label="Fecha Nacimiento"
                                                    v-model="form.FechaNacimiento"
                                                    hide-details="auto" :max="today" 
                                                    :error="form.errors.has('FechaNacimiento')"
                                                    :error-messages="form.errors.get('FechaNacimiento')"
                                                    :readonly="readonly"
                                                    :clearable="clearable"
                                                ></v-text-field>
                                            </v-col>

                                            <!-- IdEtnia -->
                                            <v-col cols="12" sm="6" md="4">
                                                <v-autocomplete dense
                                                    :items="meta.etnias"
                                                    label="Etnia" outlined
                                                    v-model="form.IdEtnia"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdEtnia')"
                                                    :error-messages="form.errors.get('IdEtnia')"
                                                    :readonly="readonly"
                                                ></v-autocomplete>
                                            </v-col>
                                            <!-- IdIdioma -->
                                            <v-col cols="12" sm="6" md="4">
                                                <v-autocomplete dense
                                                    :items="meta.idiomas"
                                                    label="Idioma Materno" outlined
                                                    v-model="form.IdIdioma"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdIdioma')"
                                                    :error-messages="form.errors.get('IdIdioma')"
                                                    :readonly="readonly"
                                                ></v-autocomplete>
                                            </v-col>
                                            <!-- Edad -->
                                            <v-col cols="6" sm="6" md="4">
                                                <v-text-field dense
                                                    type="number" min="0"
                                                    label="Edad" outlined
                                                    v-model="form.Edad"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Edad')"
                                                    :error-messages="form.errors.get('Edad')"
                                                    disabled
                                                ></v-text-field>
                                            </v-col>

                                            <!-- IdTipoEdad -->
                                            <v-col cols="6" sm="6" md="4">
                                                <v-select dense
                                                    :items="meta.edades"
                                                    label="Tiempo Edad" outlined
                                                    v-model="form.IdTipoEdad"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoEdad')"
                                                    :error-messages="form.errors.get('IdTipoEdad')"
                                                    disabled
                                                ></v-select>
                                            </v-col>
                                            <!-- NroOrdenHijo -->
                                            <v-col cols="12" sm="6" md="4">
                                                <v-text-field dense
                                                    type="number" outlined
                                                    label="Número Hijo"
                                                    v-model="form.NroOrdenHijo"
                                                    hide-details="auto"
                                                    :error="form.errors.has('NroOrdenHijo')"
                                                    :error-messages="form.errors.get('NroOrdenHijo')"
                                                    :readonly="readonly"
                                                    :clearable="clearable"
                                                ></v-text-field>
                                            </v-col>
                                            <v-col cols="6" sm="6" md="4">
                                                <v-checkbox class="custom-checkbox"
                                                    hide-details="auto" dense
                                                    v-model="form.TieneTelefono"
                                                    label="Tiene Teléfono"
                                                ></v-checkbox>
                                            </v-col>
                                            <!-- Telefono -->
                                            <v-col cols="6" sm="6" md="4">
                                                <v-text-field dense
                                                    type="tel" outlined
                                                    label="Teléfono"
                                                    v-model="form.Telefono"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Telefono')"
                                                    :error-messages="form.errors.get('Telefono')"
                                                    @keypress="onlyNumber($event)"
                                                    :readonly="readonly || !tieneTelefono"
                                                    :clearable="clearable"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- IdEstadoCivil -->
                                            <v-col cols="12" sm="6" md="4">
                                                <v-select dense outlined
                                                    :items="meta.civiles"
                                                    label="Estado Civil"
                                                    v-model="form.IdEstadoCivil"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdEstadoCivil')"
                                                    :error-messages="form.errors.get('IdEstadoCivil')"
                                                    :readonly="readonly"
                                                    :clearable="clearable"
                                                ></v-select>
                                            </v-col>
                                            <!-- Email -->
                                            <v-col cols="12" sm="6" md="8">
                                                <v-text-field dense
                                                    type="Email" outlined
                                                    label="Correo"
                                                    v-model="form.Email"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Email')"
                                                    :error-messages="form.errors.get('Email')"
                                                    :readonly="readonly"
                                                    :clearable="clearable"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- IdGradoInstruccion -->
                                            <v-col cols="12" sm="6" md="4">
                                                <v-select dense outlined
                                                    :items="meta.instrucciones"
                                                    label="Grado de Instruccion"
                                                    v-model="form.IdGradoInstruccion"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdGradoInstruccion')"
                                                    :error-messages="form.errors.get('IdGradoInstruccion')"
                                                    :readonly="readonly"
                                                    :clearable="clearable"
                                                ></v-select>
                                            </v-col>

                                            <!-- IdTipoOcupacion -->
                                            <v-col cols="12" sm="6" md="6">
                                                <v-autocomplete dense outlined
                                                    :items="meta.ocupaciones"
                                                    label="Ocupación"
                                                    v-model="form.IdTipoOcupacion"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoOcupacion')"
                                                    :error-messages="form.errors.get('IdTipoOcupacion')"
                                                    :readonly="readonly"
                                                    :clearable="clearable"
                                                ></v-autocomplete>
                                            </v-col>

                                            <!-- IdProcedencia -->
                                            <v-col cols="12" sm="6" md="6">
                                                <v-select dense outlined
                                                    :items="meta.procedencias"
                                                    label="Procedencia"
                                                    v-model="form.IdProcedencia"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdProcedencia')"
                                                    :error-messages="form.errors.get('IdProcedencia')"
                                                    :readonly="readonly"
                                                    :clearable="clearable"
                                                ></v-select>
                                            </v-col>
                                            <!-- Observacion -->
                                            <v-col cols="12" sm="6" md="8">
                                                <v-textarea dense rows="1"
                                                    label="Observacion" outlined
                                                    v-model="form.Observacion"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Observacion')"
                                                    :error-messages="form.errors.get('Observacion')"
                                                    :readonly="readonly"
                                                    :clearable="clearable"
                                                ></v-textarea>
                                            </v-col>
                                        </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <!-- DATOS MADRE PADRE (TUTOR) -->
                    <v-col cols="12">
                        <PacienteTutor
                            ref="PacienteTutor"
                            :form="form"
                            :documentos="meta.documentos"
                            :clearable="clearable"
                            :readonly="readonly"
                        />
                    </v-col>
                    <!-- DATOS UBIGEO -->
                    <v-col cols="12">
                        <PacienteUbigeo
                            ref="PacienteUbigeo"
                            :paises="meta.paises"
                            :form="form"
                            :clearable="clearable"
                            :readonly="readonly"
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
import PacienteUbigeo from './PacienteUbigeo.vue'
import PacienteTutor from './PacienteTutor.vue'

export default {
    components: {
        PacienteUbigeo,
        PacienteTutor,
    },

    data() {
        return {
            icon: 'mdi-folder-account-outline',
            title: 'PACIENTE',
            dialog: false,
            saving: false,
            loading: false,
            today: new Date().toISOString().substr(0, 10), // Formato YYYY-MM-DD

            form: new Form({
                IdPaciente: null,

                // DATOS HISTORIA
                IdDocIdentidad: 1, // DNI
                NroDocumento: null,
                NroHistoriaClinica: null,
                IdTipoNumeracion: 1, // Automatica

                // DATOS PACIENTE
                ApellidoPaterno: null,
                ApellidoMaterno: null,
                PrimerNombre: null,
                SegundoNombre: null,
                TercerNombre: null,
                FechaNacimiento: null,
                IdTipoSexo: null,
                NroOrdenHijo: null,
                IdEtnia: 80,
                IdIdioma: 101,
                Observacion: null,
                IdEstadoCivil: null,
                IdGradoInstruccion: null,
                Telefono: null,
                TieneTelefono: true,
                IdProcedencia: null,
                IdTipoOcupacion: null,
                Email: null,
                NombrePadre: null,

                // DATOS MADRE TUTOR
                madreTipoDocumento: null,
                madreDocumento: null,
                madreApellidoPaterno: null,
                madreApellidoMaterno: null,
                madrePrimerNombre: null,
                madreSegundoNombre: null,

                // DATOS PADRE (new)
                padreTipoDocumento: null,
                padreDocumento: null,
                padreApellidoPaterno: null,
                padreApellidoMaterno: null,
                padrePrimerNombre: null,
                padreSegundoNombre: null,

                // DATOS UBIGEO
                IdPaisDomicilio: 166,
                IdDistritoDomicilio: null,
                IdCentroPobladoDomicilio: null,
                DireccionDomicilio: null,

                IdPaisProcedencia: 166,
                IdDistritoProcedencia: null,
                IdCentroPobladoProcedencia: null,

                IdPaisNacimiento: 166,
                IdDistritoNacimiento: null,
                IdCentroPobladoNacimiento: null,

                DistritoDomicilio: null,
                DistritoProcedencia: null,
                DistritoNacimiento: null,

                FechaCreacion: null,
                Edad: null,
                IdTipoEdad: null,
                // NombreMadre: null,
                // FichaFamiliar: null,
                // GrupoSanguineo: null,
                // FactorRh: null,
                // UsoWebReniec: null,
                // Autogenerado: null,
                // Sector: null,
                // Sectorista: null,
            }),

            meta: {
                documentos: [],
                sexos: [],
                etnias: [],
                idiomas: [],
                edades: [],
                civiles: [],
                instrucciones: [],
                procedencias: [],
                ocupaciones: [],
                numeraciones: [],
                paises: [],
            },

            loadingMeta: false,
            loadedMeta: false,

            procedenciaIgualQueDomicilio: false,
            nacimientoIgualQueDomicilio: false,

            showBuscadorDistritoDomicilio: false,
            showBuscadorDistritoProcedencia: false,
            showBuscadorDistritoNacimiento: false,

            IdPacinete: null,

            index: null,
            action: null,
            searching: false,
        }
    },

    watch: {
        'form.FechaNacimiento': {
            immediate: true,
            handler(value) {
                this.calEdad(value)
            }
        },
        'form.TieneTelefono':{
            handler(value){
                if (!value) {
                    this.form.Telefono = null
                }
            }
        }
    },

    computed: {
        esHistoriaManual() {
            return this.form.IdTipoNumeracion=='2'
        },

        isNew() {
            return this.action==='create'
        },
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },
        tieneTelefono(){
            return this.form.TieneTelefono === true
        }
    },

    mounted() {
        // this.getMeta()
    },

    methods: {
        async searchPaciente() {
            try {
                this.searching = true
                const params = {
                    IdDocIdentidad: this.form.IdDocIdentidad,
                    NroDocumento: this.form.NroDocumento,
                }

                const {data} = await this.form.get('/emergencia/pacientes/buscar/reniec-local', {params})

                if(data.source == 'NINGUNO'){
                    this.form.reset()
                    this.$toast('warning', data.message)
                    return
                }
                if(data.source=='LOCAL') {
                    this.form.reset()
                    this.$toast('warning', 'Ya existe un paciente con el mismo tipo y numero de documento')
                    return
                }

                if(!data.success) {
                    this.form.reset()
                    if(data.message.includes('Error: 5114')){
                        this.$toast('warning', 'No se encontraron resultados')
                        return
                    }
                    this.$toast('warning', data.message)
                    return
                }


                // setear formulario con los datos de reniec

                const persona = data.data

                this.form.ApellidoPaterno = persona.ApellidoPaterno
                this.form.ApellidoMaterno = persona.ApellidoMaterno
                this.form.PrimerNombre = persona.PrimerNombre
                this.form.SegundoNombre = persona.SegundoNombre
                this.form.TercerNombre = persona.TercerNombre
                this.form.IdTipoSexo = persona.IdTipoSexo
                this.form.FechaNacimiento = persona.FechaNacimiento? this.$moment(persona.FechaNacimiento).format('YYYY-MM-DD'): null
                this.form.DireccionDomicilio = persona.DireccionDomicilio
                this.form.IdPaisDomicilio = persona.IdPaisDomicilio

                // this.form.IdDistritoDomicilio = persona.IdDistritoDomicilio // se asigna en handleBuscadorDistrito
                // this.form.DistritoDomicilio = persona.Distrito

                if(persona.IdDistritoDomicilio) {
                    const distrito = {
                        IdDistrito: persona.IdDistritoDomicilio,
                        NombreDistrito: persona.Distrito,
                        IdProvincia: persona.IdProvinciaDomicilio,
                        NombreProvincia: persona.Provincia,
                        IdDepartamento: persona.IdDepartamentoDomicilio,
                        NombreDepartamento: persona.Departamento
                    }
                    this.$refs.PacienteUbigeo.handleBuscadorDistrito({action: 'select', ubigeo: distrito }, 'Domicilio')
                }
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.searching = false
            }
        },
        onlyNumber(event) {
            const charCode = event.which ? event.which : event.keyCode;
            if (charCode < 48 || charCode > 57) {
            event.preventDefault(); // Evita la entrada si no es un número (0-9)
            }
        },
        calEdad(fechaHora) {
            this.form.Edad = null
            this.form.IdTipoEdad = null
            if(!fechaHora) return

            const years = this.$moment().diff(fechaHora, 'years',false);
            const months = this.$moment().diff(fechaHora, 'months',false);
            const days = this.$moment().diff(fechaHora, 'days',false);
            const hours = this.$moment().diff(fechaHora, 'hours',false);

            if(years > 0) {
                this.form.Edad = years
                this.form.IdTipoEdad = 1
            }else if( months > 0){
                this.form.Edad = months
                this.form.IdTipoEdad = 2
            }else if( days > 0) {
                this.form.Edad = days
                this.form.IdTipoEdad = 3
            }else {
                this.form.Edad = hours
                this.form.IdTipoEdad = 4
            }
        },

        openForm({action='create', item=null, index=null, payload=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.index = index

            !this.loadedMeta && this.getMeta()

            if(action!='create'){
                this.IdPaciente = item.IdPaciente
                this.getItem()
            }else{
                this.form.FechaCreacion = this.$moment().format('YYYY-MM-DD')

                if(payload) {
                    this.form.IdDocIdentidad = payload.IdDocIdentidad
                    this.form.NroDocumento = payload.NroDocumento
                    this.form.ApellidoPaterno = payload.ApellidoPaterno
                    this.form.ApellidoMaterno = payload.ApellidoMaterno
                    this.form.PrimerNombre = payload.Nombres
                    this.form.IdTipoSexo = payload.IdTipoSexo
                    this.form.IdTipoEdad = payload.IdTipoEdad
                    this.form.Edad = payload.Edad
                    if(this.form.IdDocIdentidad==1){ // si es dni buscar automaticamente en local y reniec
                        this.searchPaciente()
                    }
                }
            }

            this.$nextTick(() => {
                this.$refs.PacienteTutor.tab = 'tab-madre'
                this.$refs.PacienteUbigeo.tab = 'tab-domicilio'
                this.$refs.PacienteUbigeo.procedenciaIgualQueDomicilio = false
                this.$refs.PacienteUbigeo.nacimientoIgualQueDomicilio = false
            })
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaPacienteForm' }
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
                const {data} = await this.form.get(`/emergencia/pacientes/${this.IdPaciente}`)
                const item = data.data
                item.FechaCreacion = this.$moment(item.FechaCreacion).format('YYYY-MM-DD')
                item.FechaNacimiento = this.$moment(item.FechaNacimiento).format('YYYY-MM-DD')
                this.form.fill(item)
                this.$refs.PacienteUbigeo.autoloadCP()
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
                const url = method=='POST'? `/emergencia/pacientes`: `/emergencia/pacientes/${this.IdPaciente}`
                const { data } = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Paciente Registrado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Paciente Actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Paciente Eliminado!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                this.closeForm()
            } catch (error) {
                if(error.response && error.response.status == 422){
                    if(this.form.errors.has('autogenerado'))  this.$toast('error', this.form.errors.get('autogenerado'))
                }else {
                    this.$toast('error', error.message)
                }
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style scoped>
    .custom-checkbox >>> .v-label {
        margin: 0px !important;
    }
    .custom-checkbox{
        margin: 0px !important;
    }
</style>
