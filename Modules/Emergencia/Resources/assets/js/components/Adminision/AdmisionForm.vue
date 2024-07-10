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
                                    <!-- IdOrigenAtencion -->
                                    <v-col cols="12">
                                        <v-select dense outlined
                                            :items="meta.origenes"
                                            label="Origen"
                                            v-model="form.IdOrigenAtencion"
                                            hide-details="auto"
                                            :error="form.errors.has('IdOrigenAtencion')"
                                            :error-messages="form.errors.get('IdOrigenAtencion')"
                                            @change="changeOrigenAtencion()"
                                        ></v-select>
                                    </v-col>
                                    <!-- IdServicioIngreso -->
                                    <v-col cols="12">
                                        <v-autocomplete dense outlined
                                            :items="serviciosIngreso"
                                            item-value="IdServicio"
                                            item-text="Nombre"
                                            :label="`Servicio ${form.IdServicioIngreso||''}`"
                                            v-model="form.IdServicioIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('IdServicioIngreso')"
                                            :error-messages="form.errors.get('IdServicioIngreso')"
                                            @change="handleServicioIngreso"
                                        ></v-autocomplete>
                                    </v-col>
                                    <!-- FechaHoraIngreso -->
                                    <v-col cols="12">
                                        <v-text-field dense outlined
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
                                        <v-autocomplete dense outlined
                                            :items="medicosIngreso"
                                            :label="`Medico ${form.IdMedicoIngreso||''}`"
                                            v-model="form.IdMedicoIngreso"
                                            hide-details="auto"
                                            :error="form.errors.has('IdMedicoIngreso')"
                                            :error-messages="form.errors.get('IdMedicoIngreso')"
                                            :loading="loadingMedicos"
                                        ></v-autocomplete>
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
                                    <!-- IdCamaIngreso -->
                                    <v-col cols="12" v-if="form.EsObservacionEmergencia==1">
                                        <v-select dense outlined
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
                                        <v-select dense outlined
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
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2">
                                        <b>REFERENCIA</b>

                                        <v-spacer></v-spacer>
                                        <v-btn color="#339DBF" x-small rounded outlined
                                            @click="openBuscarReferencia()"
                                            v-if="showBtnRefcon"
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

                    <!-- CAUSAS EXTERNAS DE MORBILIDAD -->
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

                <BtnFua :form="form"/>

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
import BuscarTriaje from './BuscarTriaje.vue'

import InfoPaciente from '@moduleCE/components/Admision/InfoPaciente.vue'
import InfoFiliacion from '@moduleCE/components/Admision/InfoFiliacion.vue'
import PacienteForm from '@moduleArchivo/components/Paciente/PacienteForm.vue'

import BtnFua from './BtnFua.vue'

import { mapState } from 'vuex'

export default {
    components: {
        AtencionCausasEM,
        BuscarTriaje,

        InfoPaciente,
        InfoFiliacion,
        PacienteForm,
        BtnFua,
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
            camasIngreso: [],

            index: null,
            action: null,
            searching: false,

            paciente: {},

            loadingMedicos: false,
            loadingCamas: false,

            deudasText: null,


            generandoFua: false,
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

        showBtnRefcon() {
            // OrigenAtencion=Referencia, FuenteFinanciamiento=SIS
            return ['create', 'edit'].includes(this.action)
                && this.form.IdOrigenAtencion==21
                && this.form.IdFuenteFinanciamiento==3
                // && this._adscriptoOtroEstab
                && !this._tieneIdReferencia
        },

        _servicioIngreso() {
            return this.servicios.find(x => x.IdServicio == this.form.IdServicioIngreso)
        }
    },

    methods: {

        // TODO: verificar 3 metodos
        openBuscarReferencia() {
            const payload = {
                IdTipoDocumento: this.form.Paciente.IdDocIdentidad,
                NumeroDocumento: this.form.Paciente.NroDocumento,
                blockNumeroDocumento: true,
            }
            this.$refs.ConsultaReferencia.open(payload)
        },

        handleConsultaReferencia(data) {
            this.form.IdTipoReferenciaOrigen = 1 // ES MINSA
            this.form.IdEstablecimientoOrigen = data.EstabOrigen.IdEstablecimiento;
            this.form.NroReferenciaOrigen = data.NumeroReferencia;
            this.form.FechaReferencia = data.FechaEnvio? this.$moment(data.FechaEnvio).format('YYYY-MM-DD'): null;
            this.form.EstablecimientoOrigen = `${data.EstabOrigen.Codigo} - ${data.EstabOrigen.Nombre}`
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
                this.consultaFiliacionSis(this.form.Paciente.IdPaciente)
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

            this.form.IdEstadoCuenta = 1 // ABIERTO
            this.form.IdEstadoAtencion = 1 // REGISTRADO

            this.getMedicosPorEspecialidad()
            // this.getMedicosPorServicio()

            if(this.form.EsObservacionEmergencia==1) {
                this.getCamasPorServicio()
            }

            if(item.Paciente) {
                this.form.Paciente = item.Paciente
                this.form.IdPaciente = item.Paciente.IdPaciente
                this.form.IdTipoEdad = item.Paciente.IdTipoEdad
                this.form.Edad = item.Paciente.Edad
                this.consultaFiliacionSis(this.form.Paciente.IdPaciente)
            }else {
                const payload = {
                    IdDocIdentidad: item.IdDocIdentidad,
                    NroDocumento: item.NroDocumento,
                    ApellidoMaterno: item.ApellidoMaterno,
                    ApellidoPaterno: item.ApellidoPaterno,
                    Nombres: item.Nombres,
                    IdTipoEdad: item.IdTipoEdad,
                    Edad: item.Edad,
                    IdTipoSexo: item.IdTipoSexo,
                }
                this.$refs.PacienteForm.open({action: 'create', item: null, payload})
            }
        },

        handlePacienteForm({action, item}) {
            this.setPaciente(item)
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

        // ok
        changeOrigenAtencion() {
            this.form.IdTipoReferenciaOrigen = null
            this.form.NroReferenciaOrigen = null
            this.form.IdEstablecimientoOrigen = null
            this.form.EstablecimientoOrigen = null
        },

        openForm({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()

            this.dialog = true
            this.action = action
            this.index = index

            this.$nextTick( () => {
                this.$refs.AtencionCausasEM.resetCombos()
            })

            if(action!='create'){
                this.IdAtencion = item.IdAtencion
                this.getItem()
            }else{
                this.form.IdEstadoCuenta = 1 // ABIERTO
                this.form.IdEstadoAtencion = 1 // REGISTRADO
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
