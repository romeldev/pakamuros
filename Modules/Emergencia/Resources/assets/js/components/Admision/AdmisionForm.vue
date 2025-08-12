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
                        <v-spacer></v-spacer>
                        <v-btn dark fab x-small color="error" @click="close()">
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                    </v-col>
                </v-row>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12">
                        <InfoPaciente
                            ref="InfoPaciente"
                            :loading="loading"
                            :Paciente="form.Paciente"
                            @change="setPaciente($event)"
                            @remove="removePaciente()"
                        />
                        <error-message class="ml-2" :message="this.form.errors.get('Paciente.IdPaciente')"></error-message>
                    </v-col>

                    <!-- ATENCION -->
                    <v-col cols="12" sm="6">
                        <v-card outlined>
                            <v-card-subtitle class="d-flex py-2">
                                <b>ATENCIÓN</b>
                            </v-card-subtitle>
                            <v-divider class="my-0"></v-divider>
                            <v-card-text>
                                <v-row>
                                    <!-- IdTipoServicio -->
                                    <v-col cols="12">
                                        <v-select dense outlined
                                            :items="_tiposServicios"
                                            label="Tipo de servicio"
                                            v-model="form.IdTipoServicio"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoServicio')"
                                            :error-messages="form.errors.get('IdTipoServicio')"
                                            @change="changeTipoServicio()"
                                        ></v-select>
                                    </v-col>

                                    <!-- IdTriajeIngreso (solo emergencia) -->
                                    <v-col cols="12" v-if="form.IdTipoServicio===2">
                                        <v-text-field dense outlined
                                            style="background-color: rgba(213, 141, 149, 0.3);"
                                            label="Triaje de Ingreso"
                                            v-model="form.IdTriajeIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTriajeIngreso')"
                                            :error-messages="form.errors.get('IdTriajeIngreso')"
                                            @keypress.enter="onBuscarTriajeIngreso()"
                                            :loading="searchingTriajeIngreso"
                                            :disabled="_disabledTriaje"
                                            @keypress="onlyNumber($event)"
                                        >
                                            <template #append>
                                                <v-btn icon small v-if="action==='create' && triajeIngresoEncontrado===false"
                                                    @click="onBuscarTriajeIngreso()"
                                                >
                                                    <v-icon color="primary">mdi-magnify</v-icon>
                                                </v-btn>
                                                <v-btn icon small v-if="action==='create' && triajeIngresoEncontrado===true"
                                                    @click="onRemoveTriajeIngreso()"
                                                >
                                                    <v-icon small color="error">mdi-delete</v-icon>
                                                </v-btn>
                                            </template>
                                        </v-text-field>
                                    </v-col>

                                    <!-- IdCuentaOrigen -->
                                    <v-col cols="12" v-if="form.IdTipoServicio===3">
                                        <v-text-field dense outlined
                                            style="background-color: rgba(186, 222, 251, 0.3);"
                                            label="Cuenta de Origen"
                                            v-model="form.IdCuentaOrigen"
                                            hide-details="auto"
                                            :error="form.errors.has('IdCuentaOrigen')"
                                            :error-messages="form.errors.get('IdCuentaOrigen')"
                                            @keypress.enter="onBuscarCuentaOrigen()"
                                            :loading="searchingCuentaOrigen"
                                            :disabled="_disabledCuentaOrigen"
                                        >
                                            <template #append>
                                                <v-btn icon small v-if="action==='create' && cuentaOrigenEncontrada===false"
                                                    @click="onBuscarCuentaOrigen()"
                                                >
                                                    <v-icon color="primary">mdi-magnify</v-icon>
                                                </v-btn>
                                                <v-btn icon small v-if="action==='create' && cuentaOrigenEncontrada===true"
                                                    @click="onRemoveCuentaOrigen()"
                                                >
                                                    <v-icon small color="error">mdi-delete</v-icon>
                                                </v-btn>
                                            </template>
                                        </v-text-field>
                                    </v-col>
                                    
                                    <!-- IdOrigenAtencion -->
                                    <v-col cols="12">
                                        <v-autocomplete dense outlined
                                            :items="_origenesAtencion"
                                            label="Origen"
                                            v-model="form.IdOrigenAtencion"
                                            hide-details="auto"
                                            :error="form.errors.has('IdOrigenAtencion')"
                                            :error-messages="form.errors.get('IdOrigenAtencion')"
                                            @change="changeOrigenAtencion()"
                                        ></v-autocomplete>
                                    </v-col>
                                    
                                    <!-- IdServicioIngreso -->
                                    <v-col cols="12">
                                        <v-autocomplete dense outlined
                                            :items="_serviciosIngreso"
                                            item-value="IdServicio"
                                            item-text="Nombre"
                                            :label="`Consultorio ${form.IdServicioIngreso||''}`"
                                            v-model="form.IdServicioIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('IdServicioIngreso')"
                                            :error-messages="form.errors.get('IdServicioIngreso')"
                                        ></v-autocomplete>
                                    </v-col>
                                    <!-- IdMedicoIngreso -->
                                    <v-col cols="12">
                                        <v-autocomplete dense outlined
                                            :items="_medicosIngreso"
                                            :label="`Profesional de la Salud ${form.IdMedicoIngreso||''}`"
                                            v-model="form.IdMedicoIngreso"
                                            hide-details="auto"
                                            :value="form.Medico"
                                            :error="form.errors.has('IdMedicoIngreso')"
                                            :error-messages="form.errors.get('IdMedicoIngreso')"
                                            :loading="loadingMedicos"
                                        ></v-autocomplete>
                                    </v-col>
                                    <!-- FechaHoraIngreso -->
                                    <v-col cols="12">
                                        <v-text-field dense outlined
                                            type="datetime-local"
                                            label="Fecha Ingreso"
                                            v-model="form.FechaHoraIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('FechaHoraIngreso')"
                                            :error-messages="form.errors.get('FechaHoraIngreso')"
                                        ></v-text-field>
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
                                            :items="meta.edades"
                                            label="Tipo de edad"
                                            v-model="form.IdTipoEdad"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoEdad')"
                                            :error-messages="form.errors.get('IdTipoEdad')"
                                        ></v-select>
                                    </v-col>
                                    <!-- IdTipoGravedad -->
                                    <v-col cols="12" v-if="form.IdTipoServicio === 2">
                                        <v-autocomplete dense outlined
                                            :items="meta.gravedades"
                                            label="Gravedad"
                                            v-model="form.IdTipoGravedad"
                                            hide-details="auto"
                                            :error="form.errors.has('IdTipoGravedad')"
                                            :error-messages="form.errors.get('IdTipoGravedad')"
                                        ></v-autocomplete>
                                    </v-col>
                                    <!-- NombreAcompaniante -->
                                    <v-col cols="12">
                                        <v-text-field dense outlined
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

                    <!-- FINANCIAMIENTO  Y REFERENCIA -->
                    <v-col cols="12" sm="6">
                        <v-row>
                            <!-- FINANCIAMIENTO -->
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2">
                                        <b>FINANCIAMIENTO</b>
                                        <v-spacer></v-spacer>

                                        <ConsultaAseguradoSusalud
                                            class="mr-2"
                                            ref="ConsultaAseguradoSusalud"
                                            @select="handleSelectAseguradoSusalud"
                                            :IdDocIdentidad="form.Paciente.IdDocIdentidad"
                                            :NroDocumento="form.Paciente.NroDocumento"
                                        />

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
                                                <v-autocomplete dense outlined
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
                                                ></v-autocomplete>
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
                                            <!-- IdCuenta -->
                                            <v-col cols="12">
                                                <v-text-field dense outlined
                                                    label="Cuenta"
                                                    v-model="form.IdCuenta"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdCuenta')"
                                                    :error-messages="form.errors.get('IdCuenta')"
                                                    disabled
                                                ></v-text-field>
                                            </v-col>
                                            <v-col cols="12" v-if="form.IdFuenteFinanciamiento===3">
                                                <InfoFiliacion :info="form.Filiacion" />
                                                <span class="text-caption red--text pl-3"
                                                    v-if="form.errors.has('Filiacion.FechaCaducidad')"
                                                    v-html="form.errors.get('Filiacion.FechaCaducidad')"
                                                ></span>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-card>
                            </v-col>

                            <!-- REFERENCIA -->
                            <v-col cols="12" v-if="esReferencia">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2">
                                        <b>REFERENCIA</b>

                                        <v-spacer></v-spacer>
                                        <v-btn color="#339DBF" x-small rounded outlined
                                            @click="openBuscarReferencia()"
                                            v-if="_showBtnRefcon"
                                        >
                                            <v-icon small>mdi-magnify</v-icon>REFCON
                                        </v-btn>

                                        <!-- IdReferenciaOrigen -->
                                        <v-chip color="#339DBF" small rounded outlined
                                            v-if="_tieneIdReferencia"
                                        >
                                            <span class="font-weight-bold">
                                                ID: {{ form.IdReferenciaOrigen }}
                                            </span>
                                            <v-icon small right @click="removeReferencia()" v-if="action=='create'">mdi-close-circle</v-icon>
                                        </v-chip>

                                    </v-card-subtitle>
                                    <v-divider class="my-0"></v-divider>
                                    <v-card-text>
                                        <v-row>
                                            <!-- IdTipoReferenciaOrigen -->
                                            <v-col cols="12">
                                                <v-select dense outlined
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
                                                    :readonly="_tieneIdReferencia"
                                                    :clearable="!_tieneIdReferencia"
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
                                                    :append-icon="form.IdTipoReferenciaOrigen? ( !_tieneIdReferencia? 'mdi-magnify': null): null"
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
                                                    :readonly="_tieneIdReferencia"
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
                                                    :disabled="!form.IdTipoReferenciaOrigen "
                                                    :readonly="_tieneIdReferencia"
                                                ></v-text-field>
                                            </v-col>
                                            <v-col cols="12" v-if="form.errors.has('IdReferenciaOrigen')">
                                                <v-alert dense outlined type="error">
                                                    {{ form.errors.get('IdReferenciaOrigen') }}
                                                </v-alert>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                        </v-row>
                    </v-col>

                    <!-- CAUSAS EXTERNAS DE MORBILIDAD (solo emergencia)-->
                    <v-col cols="12" v-show="form.IdTipoServicio === 2">
                        <AtencionCausasEM
                            ref="AtencionCausasEM"
                            :form="form"
                            :causas-em="meta.causasEM"
                        />
                    </v-col>

                    <v-col cols="12">
                        <DiagnosticosIngreso
                            ref="DiagnosticosIngreso"
                            :form="form"
                            formKey="DiagnosticosIngreso"
                        />
                        <error-message :message="form.errors.get('DiagnosticosIngreso')" class="ml-2 mt-1"></error-message>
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

                <BtnFua :form="form" v-if="showBtnFua"/>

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

        <BuscarEstablecimiento ref="BuscarEstablecimiento"
            @click:select="setEstablecimiento($event)"
        />

        <PacienteForm ref="PacienteForm"
            @submited="handlePacienteForm"
        />

        <ConsultaReferencia ref="ConsultaReferencia" can-select @click:select="handleConsultaReferencia" />

    </v-dialog>
</template>

<script>
import AtencionCausasEM from './AdmisionCausasEM.vue'

import InfoPaciente from '@moduleCE/components/Admision/InfoPaciente.vue'
import InfoFiliacion from '@moduleCE/components/Admision/InfoFiliacion.vue'
import PacienteForm from '@moduleArchivo/components/Paciente/PacienteForm.vue'
import DiagnosticosIngreso from './DiagnosticosIngreso.vue'
import ConsultaAseguradoSusalud from '@moduleSusalud/components/Acreditacion/BtnConsultaAsegurado.vue'

import BtnFua from './BtnFua.vue'

import { mapState } from 'vuex'

export default {
    components: {
        AtencionCausasEM,
        InfoPaciente,
        InfoFiliacion,
        PacienteForm,
        BtnFua,
        DiagnosticosIngreso,
        ConsultaAseguradoSusalud,
    },

    data() {
        return {
            icon: 'mdi-clipboard-file-outline',
            title: 'ADMISIÓN',
            dialog: false,
            saving: false,
            loading: false,

            IdAtencion: null,
            form: new Form({
                IdTipoServicio: null,
                TieneTriaje: false,
                IdTriajeIngreso: null,
                IdPaciente: null,
                // ATENCION
                IdAtencion: null,
                IdCuenta: null,
                IdOrigenAtencion: null,
                IdServicioIngreso: null,
                FechaHoraIngreso: null,
                IdMedicoIngreso: null,
                Edad: null,
                IdTipoEdad: null, //años
                IdTipoSexo: null,
                RecienNacido: null,
                IdTipoGravedad: null,
                NombreAcompaniante: null,

                // FINANCIAMIENTO
                IdFuenteFinanciamiento: null,
                IdTipoFinanciamiento: null,
                CodigoPrestacion: null,
                IdSiaSis: null,
                CodigoEstablAdscripcion: null,

                // REFERENCIA
                IdTipoReferenciaOrigen: null,
                IdEstablecimientoOrigen: null,
                NroReferenciaOrigen: null,
                EstablecimientoOrigen: null,
                FechaReferencia: null,
                IdReferenciaOrigen: null,


                //control
                IdEspecialidad: null,
                EsObservacionEmergencia: null,

                // Causas externas de morvilidad
                Causas: {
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
                },

                Paciente: {
                    IdPaciente: null,
                    DocIdentidad: null,
                    IdDocIdentidad: null,
                    NroDocumento: null,
                    ApellidosNombres: null,
                    FechaNacimiento: null,
                    IdTipoSexo: null,
                    TipoSexo: null,
                    NumeroHistoria: null,
                    NumeroArchivo: null,
                    Imagen: null,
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

                IdEstadoCuenta: null,
                IdEstadoAtencion: null,
                IdFua: null,
                IdEstadoFua: null,

                DiagnosticosIngreso: [],
                IdCuentaOrigen: null,
            }),

            servicioIngreso: null,

            action: 'create',

            meta: {
                servicioTipos: [],  //OK
                origenes: [],       //OK
                gravedades: [],
                tiposReferencia: [],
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

            index: null,
            action: null,
            searching: false,

            paciente: {},

            loadingMedicos: false,

            deudasText: null,

            generandoFua: false,

            searchingTriajeIngreso: null,
            triajeIngresoEncontrado: false, // bloquea buscar nuevo triaje

            searchingCuentaOrigen: null,
            cuentaOrigenEncontrada: false, // bloquea buscar nueva cuenta origen

            validarUnicoIngreso:{
                exist: false,
                data: {}
            },

            showBtnFua: false,

            TIPO_FINANCIAMIENTO_SIS: 2
        }
    },

    mounted() {
        // this.getMeta()
        
    },

    computed: {
        tieneTriaje() {
            return !!this.form.IdTriajeIngreso
        },
        ...mapState({
            tiposServicios: (state) => state.repo.maestras.tiposServicios,
            origenesAtencion: (state) => state.repo.maestras.origenesAtencion,
            servicios: (state) => state.repo.maestras.servicios,
            medicos: (state) => state.repo.maestras.medicos,

            tiposFinanciamiento: (state) => state.repo.maestras.tiposFinanciamiento,
            fuentesFinanciamiento: (state) => state.repo.maestras.fuentesFinanciamiento,
            consultaAutomaticaAsegurado: (state) => state.system.config.AdmisionConsultaAutomaticaAsegurado,
        }),

        _tiposServicios() {
            return this.tiposServicios.filter( x => [2, 3].includes(x.IdTipoServicio))
        },

        _origenesAtencion() {
            if(this.form.IdTipoServicio === 2) {
                return this.origenesAtencion.filter( x => x.IdTipoServicio === 2)
            }else if(this.form.IdTipoServicio === 3) {
                return this.origenesAtencion.filter( x => x.TipoServicioHosp == 1)
            // }
            // else if(this.form.IdTipoServicio === 1) {
            //     return this.origenesAtencion.filter( x => x.IdTipoServicio == 1)
            }else {
                return []
            }
        },

        _serviciosIngreso() {
            return this.servicios.filter( x => x.IdTipoServicio === this.form.IdTipoServicio)
        },

        _medicosIngreso() {
            return this.medicos.filter( x => x.Servicios.includes(this.form.IdServicioIngreso))
        },

        serviciosIngreso() {
            return this.servicios.filter( x => x.IdTipoServicio==2)
        },

        servicioSeleccionado() {
            return this.serviciosIngreso.find( x => x.IdServicio==this.form.IdServicioIngreso) || {}
        },

        ...mapState({
            config: state => state.system.config,
        }),

        _codigoEstab() {
            return this.config.CodigoEstablecimiento
        },

        _tiposFinanciamiento() {
            return this.meta.fuentesFinanciamiento.find(item => item.value==this.form.IdFuenteFinanciamiento)?.tarifas || []
        },

        _tieneIdReferencia(){
            return !!this.form.IdReferenciaOrigen
        },

        _adscriptoOtroEstab() {
            if(this.form.Filiacion.CodigoEstab && this._codigoEstab){
                return this.form.Filiacion.CodigoEstab !== this._codigoEstab
            }else {
                return false;
            }
        },

        _showBtnRefcon() {
            // OrigenAtencion=Referencia, FuenteFinanciamiento=SIS
            return ['create', 'edit'].includes(this.action)
                && (this.form.IdOrigenAtencion==21 || this.form.IdOrigenAtencion==33)
                && this.form.IdFuenteFinanciamiento==3
                // && this._adscriptoOtroEstab
                && !this._tieneIdReferencia
        },

        _servicioIngreso() {
            return this.servicios.find(x => x.IdServicio == this.form.IdServicioIngreso)
        },

        _disabledTriaje() {
            if(this.action=='create' && this.triajeIngresoEncontrado===true || this.searchingTriajeIngreso) {
                return true
            }

            if(this.action=='edit') {
                return true
            }

            return false
        },

        _disabledCuentaOrigen() {
            if(this.action=='create' && this.cuentaOrigenEncontrada===true || this.searchingCuentaOrigen) {
                return true
            }

            if(this.action=='edit') {
                return true
            }

            return false
        },

        esReferencia(){
            let origen = this.origenesAtencion.find(origen => origen.IdOrigenAtencion == this.form.IdOrigenAtencion)
            return origen?.Codigo == 'R'
        }
    },

    methods: {
        handleBuscadorMedico(medico) {
            this.form.IdMedico = medico.IdMedico
            this.form.Medico = medico.ApellidosNombres
        },
        handleSelectAseguradoSusalud({querySource, item}) {
            // console.log('handleSelectAseguradoSusalud', item, tipoFinanciamiento)
            const coAseguradora = item.coAseguradora || null;

            const tipoFinanciamiento = this.tiposFinanciamiento.find(x => x.CodigoIafas == coAseguradora)

            if(tipoFinanciamiento) {

                const fuenteFinanciamiento = this.fuentesFinanciamiento.filter(fuente => {
                    return  fuente.esActivo == 1 && fuente.tarifas.some(tarifa => tarifa.idTipoFinanciamiento == tipoFinanciamiento.IdTipoFinanciamiento)
                })[0] || null

                if(fuenteFinanciamiento) {
                    this.form.IdTipoFinanciamiento = tipoFinanciamiento.value;
                    this.form.IdFuenteFinanciamiento = fuenteFinanciamiento.value;
                }

                if(fuenteFinanciamiento.value === 3 && this.form.Paciente.IdPaciente) { // SIS
                    this.consultaFiliacionSis(this.form.Paciente.IdPaciente)
                }
            }
        },

        // TODO: verificar 3 metodos
        openBuscarReferencia() {
            const payload = {
                IdTipoDocumento: this.form.Paciente.IdDocIdentidad,
                NumeroDocumento: this.form.Paciente.NroDocumento,
                blockNumeroDocumento: true,
            }
            this.$refs.ConsultaReferencia.open(payload)
        },
        onlyNumber(event) {
            const charCode = event.which || event.keyCode;
            
            // Teclas permitidas para todos los campos
            const commonAllowedKeys = [
                48,49,50,51,52,53,54,55,56,57  // números 0-9
            ];
            
            // Bloquear cualquier otra tecla no permitida
            if (!commonAllowedKeys.includes(charCode)) {
                event.preventDefault();
            }
        },
        handleConsultaReferencia(data) {
            this.form.IdTipoReferenciaOrigen = 1 // ES MINSA
            this.form.IdEstablecimientoOrigen = data.IpressOrigen.IdEstablecimiento;
            this.form.NroReferenciaOrigen = data.NumeroReferencia;
            this.form.FechaReferencia = data.FechaEnvio? this.$moment(data.FechaEnvio).format('YYYY-MM-DD'): null;
            this.form.EstablecimientoOrigen = `${data.IpressOrigen.Codigo} - ${data.IpressOrigen.Nombre}`;
            this.form.IdReferenciaOrigen = data.IdReferencia
        },

        removeReferencia(){
            this.form.IdEstablecimientoOrigen = null
            this.form.NroReferenciaOrigen = null
            this.form.FechaReferencia = null
            this.form.EstablecimientoOrigen = null
            this.form.IdReferenciaOrigen = null
        },

        // ok
        openSearchEstablecimiento() {
            const noMinsa = this.form.IdTipoReferenciaOrigen!=1
            this.$refs.BuscarEstablecimiento.openForm(noMinsa)
        },

        // ok
        setEstablecimiento({item}) {
            this.form.IdEstablecimientoOrigen = item.IdEstablecimiento
            this.form.EstablecimientoOrigen = `${item.Codigo} - ${item.Nombre}`
        },

        // ok
        setPaciente(data){
            const beforeIdPaciente = this.form.Paciente.IdPaciente

            this.form.IdPaciente = data.IdPaciente
            this.form.Paciente.IdPaciente = data.IdPaciente
            this.form.Paciente.DocIdentidad = data.DocIdentidad
            this.form.Paciente.IdDocIdentidad = data.IdDocIdentidad
            this.form.Paciente.NroDocumento = data.NroDocumento
            this.form.Paciente.ApellidosNombres = data.ApellidosNombres
            this.form.Paciente.FechaNacimiento = data.FechaNacimiento
            this.form.Paciente.IdTipoSexo = data.IdTipoSexo
            this.form.Paciente.TipoSexo = data.TipoSexo
            this.form.Paciente.NumeroHistoria = data.NumeroHistoria
            this.form.Paciente.NumeroArchivo = data.NumeroArchivo
            this.form.Paciente.Imagen = data.Imagen

            this.form.IdTipoEdad = data.IdTipoEdad
            this.form.Edad = data.Edad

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

                if(this.consultaAutomaticaAsegurado) {
                    this.$refs.ConsultaAseguradoSusalud.search(data.IdDocIdentidad, data.NroDocumento)
                }else {
                    this.consultaFiliacionSis(this.form.Paciente.IdPaciente)
                }
            }
        },

        // ok
        async consultaFiliacionSis(IdPaciente){
            this.$refs.ConsultaFiliacion.form.TipoBusqueda = 'PorIdPaciente'
            this.$refs.ConsultaFiliacion.form.IdPaciente = IdPaciente
            const data = await this.$refs.ConsultaFiliacion.getData()
            this.$refs.ConsultaFiliacion.clickAccept();
            this.$refs.ConsultaFiliacion.closeForm()
        },

        // ok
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

                // if(this.form.Filiacion.CodigoEstab!==this._codigoEstab) {
                //     this.form.IdTipoReferenciaOrigen = 1
                // }
            }
        },

        // ok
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


        handlePacienteForm({action, item}) {
            this.setPaciente(item)
        },

        changeTipoServicio() {
            this.form.IdCuentaOrigen = null
            this.form.IdOrigenAtencion = null
            this.form.IdServicioIngreso = null
            this.form.IdMedicoIngreso = null
            this.form.IdTipoGravedad = null
            this.changeOrigenAtencion()
            this.clearMorvilidad()

            this.form.IdTriajeIngreso = null
            this.form.IdCuentaOrigen = null
        },

        changeOrigenAtencion() {
            this.form.IdTipoReferenciaOrigen = null
            this.form.NroReferenciaOrigen = null
            this.form.IdEstablecimientoOrigen = null
            this.form.EstablecimientoOrigen = null
        },

        clearMorvilidad() {
            this.form.IdCausaExternaMorbilidad = null
            this.form.IdLugarEvento = null
            this.form.IdTipoEvento = null
            this.form.IdSeguridad = null
            this.form.IdRelacionAgresorVictima = null
            this.form.IdClaseAccidente = null
            this.form.IdTipoVehiculo = null
            this.form.IdTipoTransporte = null
            this.form.IdUbicacionLesionado = null
            this.form.IdPosicionLesionadoALAB = null
            this.form.IdGrupoOcupacionalALAB = null
            this.form.IdTipoAgenteAGAN = null
        },

        open({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()

            this.dialog = true
            this.action = action
            this.index = index
            this.showBtnFua = false
            this.$nextTick(() => {
                this.$refs.DiagnosticosIngreso.resetInputs();
            })

            this.$nextTick( () => {
                this.$refs.AtencionCausasEM.resetCombos()
            })
            //asignar medico automatico
            if(this.$user().IdMedico){
                this.form.IdMedico = this.$user().IdMedico
                this.form.Medico = this.$user().ApellidosNombres
            }

            if(action!='create'){
                this.IdAtencion = item.IdAtencion
                this.getItem()
            }else{
                this.form.IdTipoServicio = item?.IdTipoServicio || null
                this.form.IdEstadoCuenta = 1 // ABIERTO
                this.form.IdEstadoAtencion = 1 // REGISTRADO
                this.form.FechaHoraIngreso = this.$moment().format('YYYY-MM-DDTHH:mm')
            }

            !this.loadedMeta && this.getMeta()
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.paciente = {}
            this.deudasText = null
            this.dialog = false
            this.triajeIngresoEncontrado = false
            this.cuentaOrigenEncontrada = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaAdmisionForm' }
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
                item.FechaReferencia = item.FechaReferencia? this.$moment(item.FechaReferencia).format('YYYY-MM-DD'): null
                this.form.fill(item)
                if(item.IdFuenteFinanciamiento == 3) this.showBtnFua = true
                if(this.form.IdCausaExternaMorbilidad) this.$refs.AtencionCausasEM.loadDataSelects()

            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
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
                this.close()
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

        async onBuscarTriajeIngreso() {
            try {
                this.searchingTriajeIngreso = true
                const { data } = await axios.get(`/emergencia/admisiones/buscar/triaje-ingreso?IdTriaje=${this.form.IdTriajeIngreso}`)
                
                let admision = data.data
                admision.FechaHoraIngreso = this.$moment(admision.FechaHoraIngreso).format('YYYY-MM-DDTHH:mm')
                this.form.fill(admision)

                if(!admision.IdPaciente) {
                    const payload = admision.PacientePayload
                    this.$refs.PacienteForm.open({action: 'create', item: null, payload})
                }else {
                    if(this.consultaAutomaticaAsegurado) {
                        this.$refs.ConsultaAseguradoSusalud.search(this.form.Paciente.IdDocIdentidad, this.form.Paciente.NroDocumento)
                    }else {
                        this.consultaFiliacionSis(this.form.Paciente.IdPaciente)
                    }
                }


                this.triajeIngresoEncontrado = true 
            } catch (err) {
                if(err.response.status===422) {
                    const errors = err.response.data.errors
                    let messages = []
                    Object.keys(errors).forEach(key => {
                        console.log(errors[key].forEach( x => messages.push(x)))
                    });
                    this.$toast('warning', messages.join('<br>'), { position: 'toast-top-center' })              
                }else {
                    this.$toast('error', 'Ocurrió un error al buscar el triaje')
                }
            } finally {
                this.searchingTriajeIngreso = false
            }
        },

        async onRemoveTriajeIngreso() {
            const tmp = JSON.parse(JSON.stringify(this.form.data()))
            this.form.clear()
            this.form.reset();
            this.form.IdTipoServicio = tmp.IdTipoServicio
            this.form.IdEstadoCuenta = 1 // ABIERTO
            this.form.IdEstadoAtencion = 1 // REGISTRADO
            this.form.FechaHoraIngreso = this.$moment().format('YYYY-MM-DDTHH:mm')
            this.triajeIngresoEncontrado = false
        },

        async onBuscarCuentaOrigen() {
            try {
                this.searchingCuentaOrigen = true
                const { data } = await axios.get(`/emergencia/admisiones/buscar/cuenta-origen?IdCuenta=${this.form.IdCuentaOrigen}`)
                
                let admision = data.data
                admision.FechaHoraIngreso = this.$moment(admision.FechaHoraIngreso).format('YYYY-MM-DDTHH:mm')
                admision.FechaReferencia = admision.FechaReferencia? this.$moment(admision.FechaReferencia).format('YYYY-MM-DD'): null;
                this.form.fill(admision)

                // consultar filiacion por IdPaciente
                if(admision.IdTipoFinanciamiento == this.TIPO_FINANCIAMIENTO_SIS){ // si la cuenta de origen es Sis
                    // this.consultaFiliacionSis(admision.IdPaciente)
                    if(this.consultaAutomaticaAsegurado) {
                        this.$refs.ConsultaAseguradoSusalud.search(admision.Paciente.IdDocIdentidad, admision.Paciente.NroDocumento)
                    }else {
                        this.consultaFiliacionSis(admision.IdPaciente)
                    }
                }
                this.cuentaOrigenEncontrada = true
                
                // if(!admision.IdPaciente) {
                //     const payload = admision.PacientePayload
                //     this.$refs.PacienteForm.open({action: 'create', item: null, payload})
                // }
                // this.triajeIngresoEncontrado = true 
            } catch (err) {
                if(err.response.status===422) {
                    const errors = err.response.data.errors
                    let messages = []
                    Object.keys(errors).forEach(key => {
                        console.log(errors[key].forEach( x => messages.push(x)))
                    });
                    this.$toast('warning', messages.join('<br>'), { position: 'toast-top-center' })              
                }else {
                    this.$toast('error', 'Ocurrió un error al buscar la cuenta de origen')
                }
            } finally {
                this.searchingCuentaOrigen = false
            }
        },

        async onRemoveCuentaOrigen() {
            const tmp = JSON.parse(JSON.stringify(this.form.data()))
            this.form.clear()
            this.form.reset();
            this.form.IdTipoServicio = tmp.IdTipoServicio
            this.form.IdEstadoCuenta = 1 // ABIERTO
            this.form.IdEstadoAtencion = 1 // REGISTRADO
            this.form.FechaHoraIngreso = this.$moment().format('YYYY-MM-DDTHH:mm')
            this.cuentaOrigenEncontrada = false
        },

        async validarUnicoIngresoEnElDiaAlServicio(){
            try {
                const params = {
                IdPaciente: this.form.IdPaciente,
                IdTipoServicio: this.form.IdTipoServicio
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
