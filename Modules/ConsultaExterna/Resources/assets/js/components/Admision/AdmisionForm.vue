<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined :loading="loading">
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()" tabindex="-1">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- PACIENTE -->
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle class="d-flex py-2">
                                <b>PACIENTE</b>
                                <v-btn  x-small class="ml-3" color="blue" rounded outlined
                                    @click="$refs.BuscarPaciente.open()"
                                    v-if="!loading"
                                >
                                    <v-icon small left>mdi-magnify</v-icon>Buscar
                                </v-btn>
                                <v-spacer></v-spacer>
                            </v-card-subtitle>
                            <v-card-text v-if="form.Paciente.IdPaciente">
                                <v-icon v-if="form.Paciente.IdTipoSexo==1" color="blue darken-4">mdi-human-male</v-icon> 
                                <v-icon v-if="form.Paciente.IdTipoSexo==2" color="pink darken-1">mdi-human-female</v-icon>
                                <span>{{ form.Paciente.ApellidosNombres }}</span>
                                <span> | Doc: {{ form.Paciente.NroDocumento }}</span>
                                <span> | Historia: {{ form.Paciente.NroDocumento }}</span>


                                <v-btn small icon class="ml-1" color="green"
                                    @click="$refs.PacienteForm.openForm({ action: 'edit', item: form.Paciente })"
                                    title="Editar paciente"
                                >
                                    <v-icon small>mdi-pencil</v-icon>
                                </v-btn>
                                <v-btn small icon class="ml-1" color="error"
                                    @click="removePaciente()"
                                    title="Quitar paciente"
                                >
                                    <v-icon small>mdi-delete</v-icon>
                                </v-btn>
                            </v-card-text>
                        </v-card>

                        <error-message class="ml-2" :message="this.form.errors.get('Paciente.IdPaciente')"></error-message>
                    </v-col>
                    <!-- CITA -->
                    <v-col cols="12" sm="6">
                        <v-card outlined>
                            <v-card-subtitle class="d-flex py-2">
                                <b>CITA</b>
                            </v-card-subtitle>
                            <v-divider class="my-0"></v-divider>
                            <v-card-text>
                                <v-row>
                                    <!-- IdTipoServicio -->
                                    <v-col cols="12">
                                        <v-select dense outlined
                                            :items="meta.tiposServicios"
                                            label="Tipo de servicio"
                                            v-model="form.IdTipoServicio"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoServicio')"
                                            :error-messages="form.errors.get('IdTipoServicio')"
                                            disabled
                                        ></v-select>
                                    </v-col>
                                    <!-- IdOrigenAtencion -->
                                    <v-col cols="12">
                                        <v-select dense outlined
                                            :items="meta.origenesAtencion"
                                            label="Origen de atención"
                                            v-model="form.IdOrigenAtencion"
                                            hide-details="auto"
                                            :error="form.errors.has('IdOrigenAtencion')"
                                            :error-messages="form.errors.get('IdOrigenAtencion')"
                                        ></v-select>
                                    </v-col>
                                    <!-- IdEspecialidad -->
                                    <v-col cols="12">
                                        <v-select dense outlined
                                            :items="meta.especialidades"
                                            label="Especialidad"
                                            v-model="form.IdEspecialidad"
                                            hide-details="auto"
                                            :error="form.errors.has('IdEspecialidad')"
                                            :error-messages="form.errors.get('IdEspecialidad')"
                                            disabled
                                        ></v-select>
                                    </v-col>
                                    <!-- IdServicioIngreso -->
                                    <v-col cols="12">
                                        <v-select dense outlined
                                            :items="meta.servicios"
                                            label="Servicio"
                                            v-model="form.IdServicioIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('IdServicioIngreso')"
                                            :error-messages="form.errors.get('IdServicioIngreso')"
                                            disabled
                                        ></v-select>
                                    </v-col>
                                    <!-- IdMedicoIngreso -->
                                    <v-col cols="12">
                                        <v-select dense outlined
                                            :items="meta.medicos"
                                            label="Profesional de la salud"
                                            v-model="form.IdMedicoIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('IdMedicoIngreso')"
                                            :error-messages="form.errors.get('IdMedicoIngreso')"
                                            disabled
                                        ></v-select>
                                    </v-col>
                                    <!-- FechaIngreso -->
                                    <v-col cols="12">
                                        <v-text-field dense outlined
                                            type="date"
                                            label="Fecha"
                                            v-model="form.FechaIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('FechaIngreso')"
                                            :error-messages="form.errors.get('FechaIngreso')"
                                            disabled
                                        ></v-text-field>
                                    </v-col>
                                    <!-- HoraInicio -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense outlined
                                            type="time"
                                            label="Hora Inicio"
                                            v-model="form.HoraInicio"
                                            hide-details="auto"
                                            :error="form.errors.has('HoraInicio')"
                                            :error-messages="form.errors.get('HoraInicio')"
                                            disabled
                                        ></v-text-field>
                                    </v-col>
                                    <!-- HoraFin -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense outlined
                                            type="time"
                                            label="Hora Fin"
                                            v-model="form.HoraFin"
                                            hide-details="auto"
                                            :error="form.errors.has('HoraFin')"
                                            :error-messages="form.errors.get('HoraFin')"
                                            disabled
                                        ></v-text-field>
                                    </v-col>
                                    <!-- IdProductoCita -->
                                    <v-col cols="12">
                                        <v-select dense outlined
                                            :items="_tiposConsulta"
                                            label="Tipo de consulta"
                                            v-model="form.IdProductoCita"
                                            hide-details="auto"
                                            :error="form.errors.has('IdProductoCita')"
                                            :error-messages="form.errors.get('IdProductoCita')"
                                        ></v-select>
                                    </v-col>
                                    <!-- Edad -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense outlined
                                            label="Edad"
                                            v-model="form.Edad"
                                            hide-details="auto"
                                            :error="form.errors.has('Edad')"
                                            :error-messages="form.errors.get('Edad')"
                                        ></v-text-field>
                                    </v-col>
                                    <!-- IdTipoEdad -->
                                    <v-col cols="12" sm="6">
                                        <v-select dense outlined
                                            :items="meta.tiposEdad"
                                            label="Tipo de edad"
                                            v-model="form.IdTipoEdad"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoEdad')"
                                            :error-messages="form.errors.get('IdTipoEdad')"
                                        ></v-select>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <!-- FINANCIAMIENTO y REFERENCIA -->
                    <v-col cols="12" sm="6">
                        <v-row>
                            <!-- FINANCIAMIENTO -->
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2">
                                        <b>FINANCIAMIENTO</b>
                                        
                                        <v-spacer></v-spacer>
                                        <ConsultaFiliacionSis
                                            ref="ConsultaFiliacion"
                                            @click:accept="handleConsultaFiliacion"
                                            show-open-btn
                                        />

                                    </v-card-subtitle>
                                    <v-divider class="my-0"></v-divider>
                                    <v-card-text>
                                        <v-row>
                                            <!-- IdFuenteFinanciamiento -->
                                            <v-col cols="12">
                                                <v-select dense outlined
                                                    :items="meta.fuentesFinanciamiento"
                                                    label="Fuente de financiamiento"
                                                    v-model="form.IdFuenteFinanciamiento"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdFuenteFinanciamiento')"
                                                    :error-messages="form.errors.get('IdFuenteFinanciamiento')"
                                                    @change="() => {
                                                        form.IdTipoFinanciamiento = null
                                                        form.Filiacion.IdSiaSis = null
                                                        form.Filiacion.CodigoAsegurado = null
                                                    }"
                                                ></v-select>
                                            </v-col>
                                            <!-- IdTipoFinanciamiento -->
                                            <v-col cols="12">
                                                <v-select dense outlined
                                                    :items="_tiposFinanciamiento"
                                                    label="Tipo de financiamiento"
                                                    v-model="form.IdTipoFinanciamiento"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoFinanciamiento')"
                                                    :error-messages="form.errors.get('IdTipoFinanciamiento')"
                                                ></v-select>
                                            </v-col>
                                            <!-- Filiacion.IdSiaSis -->
                                            <!-- <v-col cols="12">
                                                <v-text-field dense outlined
                                                    :label="`Afiliacion ${form.Filiacion.IdSiaSis|| ''}`"
                                                    v-model="form.Filiacion.CodigoAsegurado"
                                                    hide-details="auto"
                                                    :error="form.errors.has('Filiacion.IdSiaSis')"
                                                    :error-messages="form.errors.get('Filiacion.IdSiaSis')"
                                                    disabled
                                                ></v-text-field>
                                            </v-col> -->

                                            
                                            <v-col cols="12" v-if="form.IdFuenteFinanciamiento===3">
                                                <InfoFiliacion :info="form.Filiacion" />

                                                <span class="text-caption red--text pl-3"
                                                    v-if="form.errors.has('Filiacion.FechaCaducidad')"
                                                    v-html="form.errors.get('Filiacion.FechaCaducidad')"
                                                ></span>
                                            </v-col>

                                            <!-- IdCuenta -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    label="Cuenta"
                                                    v-model="form.IdCuenta"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdCuenta')"
                                                    :error-messages="form.errors.get('IdCuenta')"
                                                    disabled
                                                ></v-text-field>
                                            </v-col>
                                            <!-- IdOrdenPago -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    label="Orden de pago"
                                                    v-model="form.IdOrdenPago"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdOrdenPago')"
                                                    :error-messages="form.errors.get('IdOrdenPago')"
                                                    disabled
                                                ></v-text-field>
                                            </v-col>
                                            <!-- NroExpediente -->
                                            <v-col cols="12">
                                                <v-text-field dense outlined
                                                    label="N° Expediente (Casos Especiales)"
                                                    v-model="form.NroExpediente"
                                                    hide-details="auto"
                                                    :error="form.errors.has('NroExpediente')"
                                                    :error-messages="form.errors.get('NroExpediente')"
                                                ></v-text-field>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                            <!-- REFERENCIA -->
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2">
                                        <b>REFERENCIA</b>
                                    </v-card-subtitle>
                                    <v-divider class="my-0"></v-divider>
                                    <v-card-text>
                                        <v-row>
                                            <!-- IdTipoReferenciaOrigen -->
                                            <v-col cols="12">
                                                <v-select dense outlined clearable
                                                    :items="meta.tiposReferencia"
                                                    label="Tipo"
                                                    v-model="form.IdTipoReferenciaOrigen"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoReferenciaOrigen')"
                                                    :error-messages="form.errors.get('IdTipoReferenciaOrigen')"
                                                    @change="() => {
                                                        form.IdEstablecimientoOrigen = null
                                                        form.EstablecimientoOrigen = null
                                                        form.NroReferenciaOrigen = null
                                                        form.FechaReferencia = null
                                                    }"
                                                ></v-select>
                                            </v-col>
                                            <!-- IdEstablecimientoOrigen -->
                                            <v-col cols="12">
                                                <v-text-field dense outlined
                                                    label="Establecimiento"
                                                    v-model="form.EstablecimientoOrigen"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdEstablecimientoOrigen')"
                                                    :error-messages="form.errors.get('IdEstablecimientoOrigen')"
                                                    :append-icon="form.IdTipoReferenciaOrigen? 'mdi-magnify': null"
                                                    @click:append="openSearchEstablecimiento()"
                                                    readonly
                                                    :disabled="!form.IdTipoReferenciaOrigen"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- NroReferenciaOrigen -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    label="Numero"
                                                    v-model="form.NroReferenciaOrigen"
                                                    hide-details="auto"
                                                    :error="form.errors.has('NroReferenciaOrigen')"
                                                    :error-messages="form.errors.get('NroReferenciaOrigen')"
                                                    :disabled="!form.IdTipoReferenciaOrigen"
                                                ></v-text-field>
                                            </v-col>
                                            <!-- FechaReferencia -->
                                            <v-col cols="12" sm="6">
                                                <v-text-field dense outlined
                                                    type="date"
                                                    label="Fecha"
                                                    v-model="form.FechaReferencia"
                                                    hide-details="auto"
                                                    :error="form.errors.has('FechaReferencia')"
                                                    :error-messages="form.errors.get('FechaReferencia')"
                                                    :disabled="!form.IdTipoReferenciaOrigen"
                                                ></v-text-field>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                        </v-row>
                    </v-col>

                    <v-col cols="12" class="py-0" v-if="_deleteErrors.length">
                        <v-alert text color="warning" class="mb-0">
                            <ul class="mb-0">
                                <li v-for="error, key in _deleteErrors" :key="key">
                                    {{ error }}
                                </li>
                            </ul>
                        </v-alert>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-chip color="orange"
                    text-color="white"
                    v-if="form.EsCitaAdicional"
                >
                    <v-icon left small> mdi-star</v-icon>
                    Es cita adicional
                </v-chip>

                <v-spacer />

                

                <div v-if="_generarFuaEnCita && this.form.IdAtencion" class="mr-3">
                    <v-btn
                        v-if="!form.IdFua"
                        @click="openFuaForm()"
                        color="warning"
                    >
                        <v-icon left>mdi-auto-fix</v-icon>
                        Generar FUA
                    </v-btn>
                    <v-btn v-else
                        @click="openFuaForm('report')"
                        color="info"
                    >
                        <v-icon left>mdi-table</v-icon>
                        FUA
                    </v-btn>
                </div>

                <v-btn color="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Agregar
                </v-btn>
                <v-btn color="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Modificar
                </v-btn>
                <v-btn color="error"
                    v-if="action=='delete'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>

        <PacienteForm ref="PacienteForm"
            @onSelect="setPaciente($event)"
        />

        <BuscarPaciente ref="BuscarPaciente"
            @click:select="setPaciente($event)"
            @click:new="$refs.PacienteForm.openForm({action: 'create'})"
        />

        <PrintTicket ref="PrintTicket"/>
        <FuaForm ref="FuaForm"  @submited="handleFuaForm"/>

        <BuscarEstablecimiento ref="BuscarEstablecimiento"
            @click:select="setEstablecimiento($event)"
        />
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex';
// import PacienteForm from '@moduleEmer/components/Paciente/PacienteForm.vue'
import PacienteForm from '@moduleArchivo/components/Paciente/PacienteForm.vue'
import BuscarPaciente from './BuscarPaciente.vue'
import ErrorMessage from '../../../../../../../resources/js/components/common/ErrorMessage.vue'
import InfoFiliacion from './InfoFiliacion.vue'
import PrintTicket from './PrintTicket.vue'
import FuaForm from '@moduleSIS/components/Fua/FuaForm.vue'

export default {
    components: {
        BuscarPaciente,
        PacienteForm,
        ErrorMessage,
        InfoFiliacion,
        PrintTicket,
        FuaForm,
    },
    data() {
        return {
            icon: 'mdi-folder-account',
            title: 'ADMISIÓN - CE',
            apiResource: '/externa/admisiones',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdAtencion: null,
                IdTipoServicio: null,
                IdOrigenAtencion: null,
                IdEspecialidad: null,
                IdServicioIngreso: null,
                IdMedicoIngreso: null,
                FechaIngreso: null,
                HoraInicio: null,
                HoraFin: null,
                IdTipoEdad: null,
                Edad: null,
                IdFua: null, // (new)

                // Financiamiento:
                IdFuenteFinanciamiento: null,
                IdTipoFinanciamiento: null,
                IdCuenta: null,
                IdOrdenPago: null,

                // Referencia (datos adicionales):
                IdTipoReferenciaOrigen: null,
                IdEstablecimientoOrigen: null,
                NroReferenciaOrigen: null,
                FechaReferencia: null, // (citas)
                NroExpediente: null,

                IdProgramacion: null,

                Paciente: {
                    IdPaciente: null,
                    NroDocumento: null,
                    ApellidosNombres: null,
                    FechaNacimiento: null,
                    IdTipoSexo: null,
                },

                Filiacion: {
                    IdSiaSis: null,
                    CodigoAsegurado: null,
                    CodigoEstab: null,
                    UbicacionEstab: null,
                    DescripcionEstab: null,

                    Estado: null,
                    FechaCaducidad: null,
                },

                EstablecimientoOrigen: null,

                EsCitaAdicional: null,
                IdEstadoCuenta: null,
                IdEstadoAtencion: null,
                IdEstadoCita: null,
                IdProductoCita: null,
                IdCita: null,
                EsCitaAdicional: false,
            }),

            action: null,

            meta: {
                tiposServicios: [],
                origenesAtencion: [],
                especialidades: [],
                medicos: [],
                fuentesFinanciamiento: [],
                tiposFinanciamiento: [],
                tiposReferencia: [],
                tiposEdad: [],
                servicios: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            loadingProgramacion: false,
            searchingFiliacion: false,
        }
    },

    mounted() {
    },

    computed: {
        ...mapState({
            config: state => state.system.config,
        }),

        _codigoEstab() {
            return this.config.CodigoEstablecimiento
        },

        _tiposFinanciamiento() {
            return this.meta.fuentesFinanciamiento.find(item => item.value==this.form.IdFuenteFinanciamiento)?.tarifas || []
        },

        _tiposConsulta() {
            return this.meta.especialidades.find(item => item.value==this.form.IdEspecialidad)?.productos || []
        },

        _deleteErrors() {
            let errors = []

            const keys = ['Atencion', 'Consumos', 'Triaje']

            keys.forEach(key => {
                if(this.form.errors.has(key)) {
                    errors.push(this.form.errors.get(key))
                }
            })
            return errors
        },

        _generarFuaEnCita() {
            return this.meta.servicios.find(s => s.value==this.form.IdServicioIngreso)?.GeneraFuaEnCita || false
        },
    },

    methods: {
        openFuaForm() {
            if(!this.form.IdFua) {
                this.$refs.FuaForm.open({action: 'create', item: {IdAtencion: this.form.IdAtencion, Manual: true}})
            }else {
                // this.$refs.FuaForm.open({action: 'edit', item: {IdFua: this.form.IdFua}})
                // abrir path en otra ventana
                const url = `/sis/fuas/${this.form.IdFua}/pdf`
                window.open(url, '_blank')
            }
        },

        handleFuaForm({action, item}) {
            // console.log('handleFuaForm', data)
            this.form.IdFua = item.IdFua
        },

        openSearchEstablecimiento() {
            const noMinsa = this.form.IdTipoReferenciaOrigen!=1
            this.$refs.BuscarEstablecimiento.openForm(noMinsa)
        },

        setEstablecimiento({item}) {
            this.form.IdEstablecimientoOrigen = item.IdEstablecimiento
            this.form.EstablecimientoOrigen = `${item.Codigo} - ${item.Nombre}`
        },

        removePaciente() {
            this.form.Paciente.IdPaciente = null
            this.form.Paciente.NroDocumento = null
            this.form.Paciente.ApellidosNombres = null
            this.form.Paciente.FechaNacimiento = null

            this.form.IdTipoEdad = null
            this.form.Edad = null

            this.form.Filiacion.IdSiaSis = null
            this.form.Filiacion.CodigoAsegurado = null
        },

        setPaciente(data) {
            const beforeIdPaciente = this.form.Paciente.IdPaciente
            this.form.Paciente.IdPaciente = data.IdPaciente
            this.form.Paciente.NroDocumento = data.NroDocumento
            this.form.Paciente.ApellidosNombres = data.ApellidosNombres
            this.form.Paciente.FechaNacimiento = data.FechaNacimiento
            this.form.Paciente.IdTipoSexo = data.IdTipoSexo

            this.form.IdTipoEdad = data.IdTipoEdad
            this.form.Edad = data.Edad

            // TODO: consultar si tiene sis

            if(beforeIdPaciente!=data.IdPaciente){
                this.form.Filiacion.IdSiaSis = null
                this.form.Filiacion.CodigoAsegurado = null
                this.form.Filiacion.CodigoEstab = null
                this.form.Filiacion.UbicacionEstab = null
                this.form.Filiacion.DescripcionEstab = null
                this.form.Filiacion.Estado = null
                this.form.Filiacion.FechaCaducidad = null

                this.form.IdFuenteFinanciamiento = null
                this.form.IdTipoFinanciamiento = null
                this.consultaFiliacionSis(this.form.Paciente.IdPaciente)
            }

        },

        async open({action, item=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(action=='create') {
                this.$nextTick(() => {
                    this.$refs.BuscarPaciente.open()
                })
            }

            if(!this.loadedMeta) await this.getMeta()
            if(action==='create') {
                const programacion = await this.getProgramacion(item.IdProgramacion)
                this.form.IdProgramacion = programacion.IdProgramacion
                this.form.IdTipoServicio = programacion.IdTipoServicio
                this.form.IdEspecialidad = programacion.IdEspecialidad
                this.form.IdServicioIngreso = programacion.IdServicio
                this.form.IdMedicoIngreso = programacion.IdMedico
                this.form.FechaIngreso =  this.$moment(programacion.Fecha).format('YYYY-MM-DD')
                this.form.HoraInicio = item.HoraInicio
                this.form.HoraFin = item.HoraFin
                this.form.EsCitaAdicional = false
                this.form.IdOrigenAtencion = 10 // CE - Domicilio
                this.form.IdEstadoCuenta = 1 // ABIERTO
                this.form.IdEstadoAtencion = 1 // REGISTRADO
                this.form.IdEstadoCita = 1 // SEPARADA
                this.form.EsCitaAdicional  = item.EsCitaAdicional

                if( this._tiposConsulta.length > 0) {
                    this.form.IdProductoCita = this._tiposConsulta[0].value
                }
            }else {
                const admision = await this.getAdmision(item.IdAtencion)
                admision.FechaIngreso = admision.FechaIngreso? this.$moment(admision.FechaIngreso).format('YYYY-MM-DD'): null
                admision.FechaReferencia = admision.FechaReferencia? this.$moment(admision.FechaReferencia).format('YYYY-MM-DD'): null
                this.form.fill(admision)
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getProgramacion(id) {
            try {
                this.loadingProgramacion = true
                const {data} = await this.form.get(`/externa/programaciones-medicas/${id}`)
                return data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al obtener la programación')
            } finally {
                this.loadingProgramacion = false
            }
        },

        async getAdmision(id) {
            try {
                this.loading = true
                const {data} = await this.form.get(`${this.apiResource}/${id}`)
                return data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al obtener los datos de la admisión')
            } finally {
                this.loading = false
            }
        },

        async consultaFiliacionSis(IdPaciente){
            this.$refs.ConsultaFiliacion.form.TipoBusqueda = 'PorIdPaciente'
            this.$refs.ConsultaFiliacion.form.IdPaciente = IdPaciente
            const data = await this.$refs.ConsultaFiliacion.getData()
            this.$refs.ConsultaFiliacion.clickAccept();
            this.$refs.ConsultaFiliacion.closeForm()
        },

        handleConsultaFiliacion({filiacion}) {

            if(filiacion!==null) {
                this.$refs.ConsultaFiliacion.closeForm()
                this.form.Filiacion.IdSiaSis = filiacion.idSiasis
                this.form.Filiacion.CodigoAsegurado = filiacion.CodigoAsegurado
                this.form.Filiacion.CodigoEstab = filiacion.CodigoEstablAdscripcion
                this.form.Filiacion.UbicacionEstab = filiacion.DescEESSUbigeo
                this.form.Filiacion.DescripcionEstab = filiacion.Establecimiento
                this.form.Filiacion.Estado = filiacion.Estado
                this.form.Filiacion.FechaCaducidad = filiacion.FechaCaducidad

                // configurar financiamiento en sis
                this.form.IdFuenteFinanciamiento = 3
                this.form.IdTipoFinanciamiento = 2

                if(this.form.Filiacion.CodigoEstab!==this._codigoEstab) {
                    this.form.IdTipoReferenciaOrigen = 1
                }
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaAdmisionForm',
                }
                const {data} = await this.form.get('/externa/common', {params})
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al obtener los metadatos')
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdAtencion}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Cita registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                    this.$refs.PrintTicket.open(data.data.IdAtencion)

                    let formData = data.data
                    formData.FechaIngreso = this.$moment(formData.FechaIngreso).format('YYYY-MM-DD')
                    formData.FechaReferencia = formData.FechaReferencia? this.$moment(formData.FechaReferencia).format('YYYY-MM-DD'): null
                    this.form.fill(data.data)
                    this.action = 'show'

                    if(!this._generarFuaEnCita) {
                        this.close()
                    }
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Cita actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                    this.close()
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Cita eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
                    this.close()
                }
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
