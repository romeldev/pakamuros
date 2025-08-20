<template>
    <v-dialog persistent v-model="showDialog" width="1250" scrollable :fullscreen="$vuetify.breakpoint.mdAndDown">
        <v-card>
            <v-card-title>
                <v-icon left>mdi-file-document-edit</v-icon>
                <span>{{ currentTitle }}</span> <v-spacer></v-spacer>
                <v-avatar color="primary" class="white--text" size="24" v-text="step">
                </v-avatar>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pt-3">
                <v-window v-model="step">
                    <v-window-item :value="1">
                        <v-card>
                            <v-card-text class="mt-0 pt-0">
                                <!-- Es Programa-->
                                <v-row dense>
                                    <!-- Columna Es Programa -->
                                    <v-col cols="12" sm="5" md="7" class="d-flex align-center justify-center">
                                        <div class="d-flex align-center">
                                            <b class="ml-2 mr-2 mt-1">¿Es programa?*</b>
                                            <v-radio-group
                                                v-model="form.EsPrograma"
                                                :error="form.errors.has('EsPrograma')"
                                                :error-messages="form.errors.get('EsPrograma')"
                                                row dense hide-details="auto" class="mt-0"
                                            >
                                                <v-radio dense label="SI" class="custom-checkbox mr-2" :value="true"></v-radio>
                                                <v-radio dense label="NO" class="custom-checkbox" :value="false"></v-radio>
                                            </v-radio-group>
                                            <!-- <div v-if="form.errors.has('EsPrograma')" class="red--text ml-2">
                                                *{{ form.errors.get("EsPrograma") }}
                                            </div> -->
                                        </div>
                                    </v-col>

                                    <!-- Columna Búsqueda Automática -->
                                    <v-col cols="12" sm="7" md="5" class="d-flex align-center justify-center">
                                        <div class="d-flex align-center">
                                            <v-tooltip top>
                                                <template v-slot:activator="{ on, attrs }">
                                                    <b class="ml-2 mr-2 mt-1" v-bind="attrs" v-on="on" style="cursor: help;">Buscar órdenes</b>
                                                </template>
                                                <span>¿Buscar automáticamente Órdenes previas 24h del Paciente seleccionado?</span>
                                                </v-tooltip>
                                            <v-radio-group
                                                v-model="automaticSearchOrdenPrevias"
                                                row dense hide-details class="mt-0"
                                            >
                                                <v-radio dense label="SI" class="custom-checkbox mr-2" :value="true"></v-radio>
                                                <v-radio dense label="NO" class="custom-checkbox" :value="false"></v-radio>
                                            </v-radio-group>
                                        </div>
                                    </v-col>
                                </v-row>
                                <v-row>
                                    <v-col cols="12" sm="12" md="7">
                                        <v-card>
                                            <!-- <v-card-subtitle class="pt-2 pb-2"> -->
                                                <v-tabs v-model="tab" grow background-color="#144c6f" dark>
                                                    <v-tab :value="0">Paciente (N° Cuenta)</v-tab>
                                                    <v-tab :value="1">Particular (Boleta)</v-tab>
                                                </v-tabs>
                                            <!-- </v-card-subtitle> -->
                                            <v-divider class="ma-0"></v-divider>
                                            <v-card-text>
                                                <v-tabs-items v-model="tab">
                                                    <!-- Tab Paciente -->
                                                    <v-tab-item :value="0">
                                                        <v-row class="pr-1 pt-1">
                                                            <v-col cols="12" sm="4" md="4">
                                                                <OrdenSrvField
                                                                    v-model="form.orden_id"
                                                                    :puntoCarga="[2, 3]"
                                                                    @keydown:enter="getOrdenMed(form.orden_id)"
                                                                    @handleItem="handleOrden"
                                                                />
                                                            </v-col>
                                                            <v-col cols="12" sm="8" md="8">
                                                                <SearchPacienteAndCuenta
                                                                    :error="form.errors.has('atencion_id')"
                                                                    :error-messages="form.errors.get('atencion_id')"
                                                                    ref="nroCuentaRef"
                                                                    @selected="handlerAtencion($event)"
                                                                    @onlyPaciente="handlerPaciente($event)"
                                                                    @cleared="cleanForm"
                                                                />
                                                            </v-col>
                                                        </v-row>
                                                    </v-tab-item>

                                                    <!-- Tab Particular -->
                                                    <v-tab-item :value="1">
                                                        <v-row class="pr-1 pt-1">
                                                            <v-col cols="12" sm="6" md="6">
                                                                <v-text-field
                                                                    dense
                                                                    outlined
                                                                    label="N° Serie"
                                                                    v-model="boleta.serie"
                                                                    hide-details
                                                                ></v-text-field>
                                                            </v-col>
                                                            <v-col cols="12" sm="6" md="6">
                                                                <v-text-field
                                                                    dense
                                                                    outlined
                                                                    label="Correlativo"
                                                                    v-model="boleta.nro_doc"
                                                                    append-icon="mdi-account-search-outline"
                                                                    clearable
                                                                    clear-icon="mdi-close-circle"
                                                                    @click:append="searchComprobante"
                                                                    @click:clear="cleanForm"
                                                                    @keyup.enter="searchComprobante"
                                                                    hide-details
                                                                ></v-text-field>
                                                            </v-col>
                                                        </v-row>
                                                    </v-tab-item>
                                                </v-tabs-items>
                                            </v-card-text>
                                        </v-card>
                                        <!-- <v-card class="elevation-0 mt-3">
                                            <v-card-text> -->
                                                <v-row class="mt-3">
                                                    <v-col cols="6" sm="3" md="3">
                                                        <v-autocomplete :items="tiposReferencias" v-model="form.TipoReferencia" dense
                                                            outlined hide-details="auto" label="Tipo Referencia"
                                                            :error-messages="form.errors.get('TipoReferencia')">
                                                        </v-autocomplete>
                                                    </v-col>
                                                    <v-col cols="6" sm="3" md="3">
                                                        <v-text-field dense outlined hide-details="auto" label="N° Correlativo"
                                                            v-model="form.CodigoReferencia"
                                                            :error-messages="form.errors.get('CodigoReferencia')">
                                                        </v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" sm="6" md="6">
                                                        <v-autocomplete :error-messages="form.errors.get('IdMedicoTratante')"
                                                            tabIndex="-4" dense outlined hide-details="auto"
                                                            label="Medico Tratante" v-model="form.IdMedicoTratante"
                                                            :items="medicos">
                                                        </v-autocomplete>
                                                    </v-col>
                                                    <v-col cols="12" sm="4" md="6">
                                                        <v-autocomplete :error-messages="form.errors.get('IdTomaMuestra')" dense
                                                            outlined label="Toma Muestra" hide-details="auto"
                                                            v-model="form.IdTomaMuestra" :items="personal">
                                                        </v-autocomplete>
                                                    </v-col>
                                                    <v-col cols="12" sm="4" md="6">
                                                        <v-autocomplete :error-messages="form.errors.get('IdProcedencia')" dense
                                                            outlined label="Especialidad" v-model="form.IdProcedencia" hide-details="auto"
                                                            :items="procedencias" item-value="IdDepartamento" item-text="Nombre"
                                                            clearable tabIndex="-3">
                                                        </v-autocomplete>
                                                    </v-col>
                                                    <v-col cols="12" sm="4" md="12">
                                                        <v-autocomplete :error-messages="form.errors.get('IdServicio')" dense
                                                            outlined label="Servicio" tabIndex="-2" v-model="form.IdServicio"
                                                            :items="servicios" item-value="IdServicio" hide-details="auto" item-text="Nombre">
                                                        </v-autocomplete>
                                                    </v-col>
                                                </v-row>
                                            <!-- </v-card-text>
                                        </v-card> -->
                                    </v-col>
                                    <v-col cols="12" sm="12" md="5">
                                        <v-card>
                                            <v-card-subtitle class="pt-2 pb-2 d-flex white--text justify-center align-center" dark style="background-color: #144c6f">
                                                DATOS PACIENTE
                                            </v-card-subtitle>
                                            <v-divider class="ma-0"></v-divider>
                                            <v-card-text>
                                                <v-row dense>
                                                    <v-col cols="12" sm="6" md="6">
                                                        <v-text-field dense outlined readonly type="text" label="N° Historia Clínica"
                                                            v-model="form.NroHistoriaClinica" hide-details="auto"
                                                            :error-messages="form.errors.get('NroHistoriaClinica')">
                                                        </v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" sm="6" md="6">
                                                        <v-text-field dense outlined v-model="form.id_atencion"
                                                                hide-details="auto" type="text" label="N° Cuenta"
                                                                :error-messages="form.errors.get('id_atencion')">
                                                        </v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" sm="6" md="12">
                                                        <v-text-field dense outlined readonly label="Paciente"
                                                                v-model="form.ApellidosNombres" hide-details="auto"
                                                                :error-messages="form.errors.get('ApellidosNombres')">
                                                        </v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" sm="6" md="6">
                                                        <v-text-field dense outlined readonly v-model="form.NroDocumento"
                                                                hide-details="auto" type="text" label="N° Documento"
                                                                :error-messages="form.errors.get('NroDocumento')">
                                                        </v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" sm="6" md="6">
                                                        <v-select dense :items="sexos" outlined :readonly="!isExterno"
                                                                v-model="form.Sexo" hide-details="auto" label="Sexo"
                                                                :error-messages="form.errors.get('Sexo')">
                                                        </v-select>
                                                    </v-col>
                                                    <v-col cols="6" sm="6" md="6">
                                                        <v-text-field dense outlined :readonly="!isExterno" type="date" label="F. Nacimiento"
                                                                v-model="paciente.FechaNacimientoText" hide-details="auto"
                                                                :error-messages="form.errors.get('FechaNacimiento')">
                                                        </v-text-field>
                                                    </v-col>
                                                    <v-col cols="6" sm="6" md="6">
                                                        <v-text-field dense outlined :readonly="!isExterno"
                                                                v-model="form.Edad" hide-details="auto" label="Edad"
                                                                :error-messages="form.errors.get('Edad')" type="text">
                                                        </v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" sm="6" md="12">
                                                        <v-text-field dense outlined readonly type="text" label="Dirección"
                                                                v-model="form.DireccionDomicilio" hide-details="auto"
                                                                :error-messages="form.errors.get('DireccionDomicilio')">
                                                        </v-text-field>
                                                    </v-col>
                                                    <v-col cols="12" sm="6" md="12">
                                                        <v-autocomplete dense :items="fuentesFinanciamiento" outlined
                                                                v-model="form.IdTipoSeguro" hide-details="auto" label="F. Financiamiento"
                                                                item-value="IdFuenteFinanciamiento" item-text="Descripcion"
                                                                :error-messages="form.errors.get('TipoSeguro')">
                                                        </v-autocomplete>
                                                    </v-col>
                                                    <v-col cols="auto">
                                                        <v-checkbox dense v-model="form.EsNueva" hide-details="auto"
                                                                :error-messages="form.errors.get('EsNueva')"
                                                                label="Registrar Nueva Orden" class="custom-checkbox">
                                                        </v-checkbox>
                                                    </v-col>
                                                </v-row>
                                            </v-card-text>
                                        </v-card>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-window-item>
                    <v-window-item eager :value="2">
                        <ExamenesForm ref="exmsForm"></ExamenesForm>
                    </v-window-item>
                </v-window>
            </v-card-text>
            <v-card-actions app class="text--accent-3 pb-5" style="height: 3rem">
                <v-btn v-if="step === 1" @click="closeDialog" color="error">
                    <v-icon dark color="white" size="20">
                        mdi-close-box-outline
                    </v-icon>
                    Cancelar
                </v-btn>
                <v-btn :disabled="step === 1" @click="step--" v-if="step != 1" color="warning" class="white--text">
                    <v-icon dark color="white" size="20">
                        mdi-arrow-left-bold-box-outline
                    </v-icon>
                    Atrás
                </v-btn>
                <v-spacer></v-spacer>
                <v-btn :disabled="step === 3 || form.busy" color="primary" :loading="form.busy" depressed
                    @click="siguiente">
                    <v-icon size="20" dark color="white">
                        {{ textoBotonSiguiente === 'Siguiente' ? 'mdi-arrow-right-bold-box-outline' : ''
                        }}
                    </v-icon>
                    {{ textoBotonSiguiente }}
                </v-btn>
            </v-card-actions>
        </v-card>
        <ModalOrdenesPrevias :showModal.sync="dialogoBusquedaOrdenesPrevias" :paciente="paciente"
            :ordenesPrevias="ordenesPrevias">
        </ModalOrdenesPrevias>

    </v-dialog>
</template>

<script>
import ModalOrdenesPrevias from "./ModalOrdenesPrevias.vue";
import ExamenesForm from "./FormularioExamenes.vue";
import { mapActions, mapGetters, mapState } from "vuex";
import ParametroFormVue from '../../../../../../General/Resources/assets/js/components/Parametro/ParametroForm.vue';
export default {
    components: {
        ModalOrdenesPrevias,
        ExamenesForm,
    },
    data: () => ({
        showDialog: false,
        automaticSearchOrdenPrevias: true,
        dialogoBusquedaOrdenesPrevias: false,
        api: "/lab/orden",
        step: 1,
        tab: 0,
        currentTitle: "ORDEN DE LABORATORIO",
        newForm: {
            paciente: null,
            cuenta: null,
            boleta: null,
        },
        form: new Form({
            EsNueva: null,
            IdOrdenLaboratorio: "",
            EsExterno: false,
            TipoReferencia: "",
            CodigoReferencia: "",
            Fecha: "",
            //Paciente
            IdPaciente: "",
            ApellidosNombres: "",
            NroHistoriaClinica: "",
            NroDocumento: "",
            DireccionDomicilio: "",
            Sexo: "",
            Edad: "",
            //Diagnostico
            IdDiagnostico: "",
            DescripcionDiagnostico: "",
            CodigoCIE10: "",
            //Medico Tratante
            IdMedicoTratante: "",
            DescripcionMedicoTratante: "",
            //
            IdTomaMuestra: "",
            IdBioquimicaInmunologia: "",
            IdHematologiaInmunologiaEco: "",
            TriajeCOVID: false,
            //Seguro
            IdTipoSeguro: 2,
            TipoSeguro: "",
            CodigoSeguro: "",
            //Procedencia
            IdProcedencia: null,
            DescripcionProcedencia: "",
            //Servicio
            IdServicio: null,
            DescripcionServicio: "",
            examenes: {},
            IdEmpleado: null,
            Cama: null,
            Estado: "Ingresado",
            EsPrograma: null,
            id_atencion: null,
            orden_id: null,
        }),
        paciente: new Form({
            IdPaciente: "",
            ApellidosNombres: "",
            NroHistoriaClinica: "",
            NroDocumento: "",
            DireccionDomicilio: "",
            Sexo: "",
            Edad: "",
            FechaNacimientoText: "",
        }),
        atencion: new Form({
            fuenteFinanciamientoText: null,
        }),
        boleta: new Form({
            serie: null,
            nro_doc: null,
        }),
        sexos: [],
        tiposReferencias: [],
        procedencias: [],
        ordenesPrevias: [],
        isEditable: true,
    }),
    computed: {
        ...mapState({
            _fuentesFinanciamiento: state => state.repo.maestras.fuentesFinanciamiento || [],
            medicos: state => state.repo.maestras.medicos || [],
            serviciosRaw: state => state.repo.maestras.servicios || [],
        }),
        ...mapGetters({
            personal: "GET_EMPLEADOS",
            // serviciosRaw: "GET_SERVICIOS",
        }),
        isExterno() {
            this.form.EsExterno = this.tab == 0;
            return true;
            return this.form.EsExterno;
        },
        textoBotonSiguiente() {
            if (this.step != 2) {
                return "Siguiente";
            } else {
                return "Guardar";
            }
        },
        servicios() {
            if (this.form.IdProcedencia) {
                return this.serviciosRaw.filter(
                    (servicio) => servicio.IdDepartamento == this.form.IdProcedencia
                );
            } else {
                return this.serviciosRaw;
            }
        },
        fuentesFinanciamiento() {
            return this._fuentesFinanciamiento.sort((a, b) => a.text.localeCompare(b.text));
        }
    },
    watch: {
        tab(val) {
            this.cleanForm();
        },
        "paciente.FechaNacimientoText": {
            handler: function (newVal) {
                if (newVal) {
                    this.edadPaciente();
                }
            },
        },
        "form.IdTipoSeguro": {
            handler: function (newVal) {
                this.form.TipoSeguro = null;
                if (newVal) {
                    let temp = this.fuentesFinanciamiento.find(
                        (elem) => elem.IdFuenteFinanciamiento == this.form.IdTipoSeguro
                    );
                    this.form.TipoSeguro = temp?.Descripcion;
                }
            },
        },
        "form.IdMedicoTratante": {
            handler: function (newVal) {
                this.form.DescripcionMedicoTratante = null;
                if (newVal) {
                    let temp = this.medicos.find(
                        (elem) => elem.IdMedico == this.form.IdMedicoTratante
                    );
                    this.form.DescripcionMedicoTratante = temp.text;
                }
            },
        },
        "form.IdProcedencia": {
            handler: function (newVal) {
                this.form.DescripcionProcedencia = null;
                if (newVal) {
                    let temp = this.procedencias.find(
                        (elem) => elem.IdDepartamento == this.form.IdProcedencia
                    );
                    this.form.DescripcionProcedencia = temp.Nombre;
                }
            },
        },
        "form.IdServicio": {
            handler: function (newVal) {
                this.form.DescripcionServicio = null;
                if (newVal) {
                    let temp = this.servicios.find(
                        (elem) => elem.IdServicio == this.form.IdServicio
                    );
                    this.form.DescripcionServicio = temp.Nombre;
                    if (!this.form.IdProcedencia) {
                        this.form.IdProcedencia = parseInt(temp.IdDepartamento);
                    }
                }
            },
        },
    },
    created() {
        this.tiposReferencias = [
            "N° Boleta",
            "N° Receta",
            "N° Referencia",
            "N° Orden",
            "Otros",
        ];
        this.sexos = ["Masculino", "Femenino"];
    },
    methods: {
        ...mapActions({
            clearExamenesOrden: "CLEAR_EXAMENES_ORDEN",
            fetchEmpleados: "FETCH_EMPLEADOS",
            // fetchServicios: "FETCH_SERVICIOS",
            fetchOrdenMed: "FETCH_ORDEN_MED",
        }),
        openForm() {
            this.showDialog = true;
            this.fetchEmpleados();
            this.getProcedencias();
        },
        closeDialog() {
            this.cleanForm();
            this.showDialog = false;
            this.$refs.exmsForm.reset();
            this.step = 1;
            this.tab = "1";
        },
        cleanForm() {
            this.form.clear();
            this.form.reset();
            this.boleta.clear();
            this.boleta.reset();
            this.atencion.clear();
            this.atencion.reset();
            this.paciente.clear();
            this.paciente.reset();
            this.clearExamenesOrden();
            this.$refs.nroCuentaRef.limpiarInput();
            this.newForm = {
                paciente: null,
                cuenta: null,
                boleta: null,
            };
        },
        async getProcedencias() {
            try {
                let { data } = await axios.post(`/api/procedencias/listar-select`);
                if (data.message != "OK") return this.swalMessage(data.message);
                this.procedencias = data.procedencias;
            } catch (error) {
                this.$toast2('error', error)
            }
        },
        siguiente() {
            if (this.step != 2) {
                if (this.contadorAtenciones > 0 && this.atencion.IdAtencion == null) {
                    this.swalMessage(
                        "La atención es un dato obligatorio del paciente, seleccione la atención por favor"
                    );
                } else {
                    this.step++;
                }
            } else {
                this.save();
            }
        },
        async buscarOrdenesPrevias(automatic) {
            if (!automatic) return;
            try {
                let params = {
                    service: "buscarPrevias",
                    ...this.paciente.data(),
                }
                let { data } = await axios.get(`/lab/common`, { params });
                this.ordenesPrevias = data;
                this.dialogoBusquedaOrdenesPrevias = this.ordenesPrevias.length > 0;
            } catch (error) {
                this.$toast2('error', error)
            }
        },
        async searchComprobante() {
            this.form.busy = true;
            try {
                let { data } = await axios.get(`/laboratorio/buscar/caja-comprobante?serie=${this.boleta.serie}&nro_doc=${this.boleta.nro_doc}`);
                if (data.comprobante.length > 0) {
                    this.cargarComprobante(data.comprobante[0]);
                } else {
                    Toast.fire({ icon: "warning", title: "No se encontraron exámenes asociados a esta comprobante de pago" });
                }
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                this.form.busy = false;
            }
        },
        async handleOrden(data) {
            await this.getOrdenMed(data.IdReceta);
        },
        async getOrdenMed(ordenId) {
            try {
                let data = await this.fetchOrdenMed(ordenId);
                if (data) {
                    this.form.TipoReferencia = "N° Orden";
                    this.form.CodigoReferencia = ordenId;
                    this.handlerAtencion(data);
                    this.form.IdMedicoTratante = data.orden.idMedicoReceta;
                }
            } catch (error) {
                this.$store.dispatch("SHOW_ERROR", error);
            }
        },
        handlerAtencion(data) {
            let paciente = data.paciente;
            let atencion = data.atencion;
            if (atencion.IdTipoFinanciamiento == 1 && !this.form.EsPrograma) {
                this.cleanForm();
                return this.$store.dispatch("SHOW_WARNING", {
                    message:
                        "LOS PACIENTES PARTICULARES SE INGRESAN MEDIANTE LA OPCIÓN PARTICULAR(CON BOLETA)",
                });
            }
            this.form.innerAssignForm(paciente);
            this.form.IdMedicoTratante = atencion.IdMedicoIngreso;
            this.paciente.innerAssignForm(data.paciente);
            this.atencion.innerAssignForm(atencion);
            this.form.IdTipoSeguro = atencion.IdFuenteFinanciamiento;
            this.form.id_atencion = atencion.IdCuentaAtencion;
            this.form.IdServicio = atencion.IdServicioActual;
            //this.form.IdProcedencia = atencion.IdTipoServicio;
            this.form.Edad = atencion.EdadText;
            this.buscarOrdenesPrevias(this.automaticSearchOrdenPrevias);
        },
        handlerPaciente(data) {
            let paciente = data.paciente;
            this.form.innerAssignForm(paciente);
            this.paciente.innerAssignForm(data.paciente);
            this.buscarOrdenesPrevias(this.automaticSearchOrdenPrevias);
        },
        cargarComprobante(data) {
            this.form.innerAssignForm(data);
            this.paciente.FechaNacimientoText = data.FechaNacimiento;
            this.form.id_atencion = data.IdCuentaAtencion;
            this.atencion.fuenteFinanciamientoText = "PRIVADO";
            this.form.TipoReferencia = "N° Boleta";
            this.form.CodigoReferencia = data.serie + "-" + data.nro_doc;
            this.form.IdReceta = data.IdReceta;
        },
        async save() {
            //examenes
            let examenes = this.$store.getters.GET_EXAMENES_ORDEN;
            this.form.examenes = examenes;
            //Empleado
            try {
                let { data } = await this.form.post(this.api);
                this.$toast2('success', data)
                this.closeDialog();
            } catch (error) {
                if (error.response?.status == 422) {
                    Toast.fire({ icon: "error", title: "Los datos ingresados no son validos" });
                    this.step = 1;
                    if (this.errors.examenes) { this.swalMessage("No se seleccionado ningún examen") }
                } else {
                    Toast.fire({ icon: "error", title: error.response.data.message });
                }
            }
        },
        swalMessage(message, title = "Advertencia!", icon = "warning") {
            Swal.fire({
                title: title,
                text: message,
                icon: icon,
                confirmButtonText: "Ok",
            });
        },
        edadPaciente() {
            if (this.paciente.FechaNacimientoText != null) {
                let fecha = this.paciente.FechaNacimientoText;
                let edad = Moment(fecha).fromNow(true);
                this.form.Edad = edad;
            }
        },
    },
};
</script>

<style scoped>
    .custom-checkbox >>> .v-label {
        margin: 0px !important;
    }

    .custom-checkbox{
        margin: 0px !important;
    }

</style>
