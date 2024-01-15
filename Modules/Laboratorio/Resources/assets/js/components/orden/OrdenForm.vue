<template>
    <v-dialog persistent v-model="showDialog" max-width="1400px">
        <v-card>
            <v-card-title class="title font-weight-regular justify-space-between">
                <span>{{ currentTitle }}</span>
                <v-avatar color="primary lighten-2" class="subheading white--text" size="24" v-text="step">
                </v-avatar>
            </v-card-title>
            <v-card-text>
                <v-window v-model="step">
                    <v-window-item :value="1">
                        <v-card>
                            <v-card-text>
                                <!-- Es Programa-->
                                <v-row justify="space-between">
                                    <v-col cols="auto" class="py-0">
                                        <div class="d-flex flex-row">
                                            <div class="p-2">Es programa? *</div>
                                            <div class="p-2">
                                                <input type="radio" id="one" value="true" v-model="form.EsPrograma" />
                                                <label for="one">SI</label>
                                            </div>
                                            <div class="p-2">
                                                <input type="radio" id="two" value="false" v-model="form.EsPrograma" />
                                                <label for="two">NO</label>
                                            </div>
                                            <div class="p-2 red--text" v-if="form.errors.has('EsPrograma')">
                                                *{{ form.errors.get("EsPrograma") }}
                                            </div>
                                        </div>
                                    </v-col>
                                    <v-col cols="auto" class="py-0 grey--text">
                                        <div class="d-flex flex-row">
                                            <div class="p-2 small">
                                                Buscar automáticamente Ordenes previas 24hrs del
                                                paciente seleccionado?
                                            </div>
                                            <div class="p-2">
                                                <input type="radio" id="oneSearch" value="true"
                                                    v-model="automaticSearchOrdenPrevias" />
                                                <label for="oneSearch" class="small">SI</label>
                                            </div>
                                            <div class="p-2 small">
                                                <input type="radio" id="twoSearch" value="false"
                                                    v-model="automaticSearchOrdenPrevias" />
                                                <label for="twoSearch">NO</label>
                                            </div>
                                        </div>
                                    </v-col>
                                </v-row>
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="row">
                                            <div class="col-12">
                                                <fieldset>
                                                    <legend
                                                        style="display: flex !important; justify-content: space-around !important;">
                                                        <div class="form-check form-check-inline">
                                                            <input type="radio" class="form-check-input" name="procedencia"
                                                                id="cf_paciente" v-model="tab" value="1" />
                                                            <label class="form-check-label" for="cf_paciente">
                                                                Paciente (Con N° de cuenta)
                                                            </label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input type="radio" class="form-check-input" id="cf_boleta"
                                                                name="procedencia" v-model="tab" value="0" />
                                                            <label class="form-check-label" for="cf_boleta">
                                                                Particular (Con Boleta)
                                                            </label>
                                                        </div>
                                                    </legend>
                                                    <v-tabs-items v-model="tab">
                                                        <v-tab-item value="1">
                                                            <v-card>
                                                                <v-card-text>
                                                                    <div class="row">
                                                                        <div class="col-sm-12 col-md-2">
                                                                            <v-text-field dense hide-details
                                                                                label="N°Orden Med" v-model="form.orden_id"
                                                                                @click:append="
                                                                                    getOrdenMed(form.orden_id)
                                                                                    "
                                                                                @keyup.enter="getOrdenMed(form.orden_id)"
                                                                                append-icon="mdi-magnify" clearable
                                                                                clear-icon="mdi-close-circle"></v-text-field>
                                                                        </div>
                                                                        <div class="col-sm-12 col-md-10">
                                                                            <SearchPacienteAndCuenta
                                                                                :error="form.errors.has('atencion_id')"
                                                                                :errorMessages="form.errors.get('atencion_id')
                                                                                    " ref="nroCuentaRef"
                                                                                @selected="handlerAtencion($event)"
                                                                                @onlyPaciente="
                                                                                    handlerPaciente($event)
                                                                                    " @cleared="cleanForm">
                                                                            </SearchPacienteAndCuenta>
                                                                        </div>
                                                                    </div>
                                                                </v-card-text>
                                                            </v-card>
                                                        </v-tab-item>
                                                        <v-tab-item value="0">
                                                            <v-card>
                                                                <v-card-text>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <v-btn-toggle multiple>
                                                                                <v-text-field dense hide-details outlined
                                                                                    label="SERIE"
                                                                                    v-model="boleta.serie"></v-text-field>
                                                                                <v-text-field dense hide-details outlined
                                                                                    label="CORRELATIVO"
                                                                                    v-model="boleta.nro_doc"
                                                                                    append-icon="mdi-account-search-outline"
                                                                                    clearable clear-icon="mdi-close-circle"
                                                                                    @click:append="searchComprobante"
                                                                                    @click:clear="cleanForm"
                                                                                    v-on:keyup.enter="searchComprobante"></v-text-field>
                                                                            </v-btn-toggle>
                                                                        </div>
                                                                    </div>
                                                                </v-card-text>
                                                            </v-card>
                                                        </v-tab-item>
                                                    </v-tabs-items>
                                                </fieldset>
                                            </div>
                                            <div class="col-md-3">
                                                <v-select :items="tiposReferencias" v-model="form.TipoReferencia" dense
                                                    outlined hide-details="auto" label="TIPO REF"
                                                    :error-messages="form.errors.get('TipoReferencia')"></v-select>
                                            </div>
                                            <div class="col-md-3">
                                                <v-text-field dense outlined hide-details="auto" label="N° Correlativo"
                                                    v-model="form.CodigoReferencia"
                                                    :error-messages="form.errors.get('CodigoReferencia')"></v-text-field>
                                            </div>
                                            <div class="col-md-6">
                                                <v-autocomplete :error-messages="form.errors.get('IdMedicoTratante')"
                                                    tabIndex="-4" dense outlined hide-details="auto" label="Medico Tratante"
                                                    v-model="form.IdMedicoTratante" :items="medicos" item-value="IdMedico"
                                                    item-text="ApellidosNombres">
                                                </v-autocomplete>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <v-autocomplete :error-messages="form.errors.get('IdTomaMuestra')" dense
                                                    outlined label="Toma Muestra" hide-details="auto"
                                                    v-model="form.IdTomaMuestra" :items="personal">
                                                </v-autocomplete>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <v-autocomplete :error-messages="form.errors.get('IdProcedencia')" dense
                                                    outlined label="Especialidad" v-model="form.IdProcedencia"
                                                    :items="procedencias" item-value="IdDepartamento" item-text="Nombre"
                                                    clearable tabIndex="-3">
                                                </v-autocomplete>
                                            </div>
                                            <div class="col-md-6">
                                                <v-autocomplete :error-messages="form.errors.get('IdServicio')" dense
                                                    outlined label="Servicio" tabIndex="-2" v-model="form.IdServicio"
                                                    :items="servicios" item-value="IdServicio" item-text="Nombre">
                                                </v-autocomplete>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <table width="100%">
                                            <thead>
                                                <tr>
                                                    <th colspan="2">Datos Paciente</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>H.C:</td>
                                                    <td>
                                                        <v-text-field dense flat readonly v-model="form.NroHistoriaClinica"
                                                            hide-details="auto" :error-messages="form.errors.get('NroHistoriaClinica')
                                                                " type="text" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>N°Cuenta:</td>
                                                    <td>
                                                        <v-text-field dense flat v-model="form.id_atencion"
                                                            hide-details="auto"
                                                            :error-messages="form.errors.get('id_atencion')" type="text" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Paciente:</td>
                                                    <td>
                                                        <v-text-field dense flat readonly v-model="form.ApellidosNombres"
                                                            hide-details="auto" :error-messages="form.errors.get('ApellidosNombres')
                                                                " type="text" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>N° Doc:</td>
                                                    <td>
                                                        <v-text-field dense flat readonly v-model="form.NroDocumento"
                                                            hide-details="auto"
                                                            :error-messages="form.errors.get('NroDocumento')" type="text" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Sexo:</td>
                                                    <td>
                                                        <v-select dense :items="sexos" flat :readonly="!isExterno"
                                                            v-model="form.Sexo" hide-details="auto"
                                                            :error-messages="form.errors.get('Sexo')" type="text" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Fecha Nacimiento:</td>
                                                    <td>
                                                        <v-text-field dense flat :readonly="!isExterno"
                                                            v-model="paciente.FechaNacimientoText" hide-details="auto"
                                                            :error-messages="form.errors.get('FechaNacimiento')
                                                                " type="date" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Edad:</td>
                                                    <td>
                                                        <v-text-field dense flat :readonly="!isExterno" v-model="form.Edad"
                                                            hide-details="auto" :error-messages="form.errors.get('Edad')"
                                                            type="text" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Dirección:</td>
                                                    <td>
                                                        <v-text-field dense flat readonly v-model="form.DireccionDomicilio"
                                                            hide-details="auto" :error-messages="form.errors.get('DireccionDomicilio')
                                                                " type="text" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Seguro:</td>
                                                    <td>
                                                        <v-select dense :items="fuentesFinanciamiento" flat
                                                            v-model="form.IdTipoSeguro" item-value="IdFuenteFinanciamiento"
                                                            item-text="Descripcion" hide-details="auto"
                                                            :error-messages="form.errors.get('TipoSeguro')" />
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Confirmar:</td>
                                                    <td>
                                                        <v-checkbox dense v-model="form.EsNueva" hide-details="auto"
                                                            :error-messages="form.errors.get('EsNueva')"
                                                            label="REGISTRAR NUEVA ORDEN" />
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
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
                    <v-icon left dark color="white" class="mx-0">
                        mdi-close-box-outline
                    </v-icon>
                    Cancelar
                </v-btn>
                <v-btn :disabled="step === 1" @click="step--" v-if="step != 1" color="blue-grey" class="white--text">
                    <v-icon left dark color="white" class="mx-0">
                        mdi-arrow-left-bold-box-outline
                    </v-icon>
                    Atrás
                </v-btn>
                <v-spacer></v-spacer>
                <v-btn :disabled="step === 3 || loading" color="primary" :loading="loading" depressed @click="siguiente">
                    <v-icon left dark color="white" class="mx-0">
                        {{ textoBotonSiguiente === 'Siguiente' ? 'mdi-arrow-right-bold-box-outline' : 'mdi-content-save' }}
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
import { mapActions, mapGetters } from "vuex";
export default {
    components: {
        ModalOrdenesPrevias,
        ExamenesForm,
    },
    data: () => ({
        loading: false,
        showDialog: false,
        automaticSearchOrdenPrevias: true,
        dialogoBusquedaOrdenesPrevias: false,
        step: 1,
        tab: "1",
        currentTitle: "Orden de Laboratorio",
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
        fuentesFinanciamiento: [],
        ordenesPrevias: [],
        isEditable: true,
    }),
    computed: {
        ...mapGetters({
            personal: "GET_EMPLEADOS",
            medicos: "GET_MEDICOS",
            serviciosRaw: "GET_SERVICIOS",
        }),
        isExterno() {
            this.form.EsExterno = this.tab == "0";
            return true;
            return this.form.EsExterno;
        },
        textoBotonSiguiente() {
            if (this.step != 2) {
                return "Siguiente";
            } else {
                return "Guardar orden";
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
                    this.form.TipoSeguro = temp.Descripcion;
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
                    this.form.DescripcionMedicoTratante = temp.ApellidosNombres;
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
            fetchMedicos: "FETCH_MEDICOS",
            fetchServicios: "FETCH_SERVICIOS",
            fetchOrdenMed: "FETCH_ORDEN_MED",
        }),
        openForm() {
            this.showDialog = true;
            this.fetchMedicos();
            this.fetchEmpleados();
            this.getTipoServicios();
            this.getFuentesFinanciamiento();
            this.fetchServicios();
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
        getTipoServicios() {
            axios
                .post(`/api/procedencias/listar-select`)
                .then(({ data }) => {
                    if (data.message == "OK") {
                        this.procedencias = data.procedencias;
                    } else {
                        this.swalMessage(data.message);
                    }
                })
                .catch((error) => {
                    if (error.response) {
                        if (error.response.status === 401) {
                        }
                    } else if (error.request) {
                        // console.log(error.request);
                    } else {
                        // console.log("Error", error.message);
                    }
                    // console.log(error.config);
                });
        },
        getProcedencias() {
            axios
                .post(`/api/tipos_servicios/listar-select`)
                .then(({ data }) => {
                    if (data.message == "OK") {
                        this.procedencias = data.procedencias;
                    } else {
                        this.swalMessage(data.message);
                    }
                })
                .catch((error) => {
                    if (error.response) {
                        if (error.response.status === 401) {
                        }
                    } else if (error.request) {
                        // console.log(error.request);
                    } else {
                        // console.log("Error", error.message);
                    }
                    // console.log(error.config);
                });
        },
        getFuentesFinanciamiento() {
            axios
                .post(`/api/fuentes-financiamiento/listar-select`)
                .then(({ data }) => {
                    if (data.message == "OK") {
                        this.fuentesFinanciamiento = data.fuentesFinanciamiento;
                    } else {
                        this.swalMessage(data.message);
                    }
                })
                .catch((error) => {
                    if (error.response) {
                        if (error.response.status === 401) {
                        }
                    } else if (error.request) {
                        // console.log(error.request);
                    } else {
                        // console.log("Error", error.message);
                    }
                    // console.log(error.config);
                });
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
        buscarOrdenesPrevias(automatic) {
            if (automatic == true) {
                axios
                    .post(`/api/laboratorio/orden/buscar-previas`, {
                        paciente: this.paciente,
                    })
                    .then(({ data }) => {
                        if (data.message == "OK") {
                            this.ordenesPrevias = data.resultado;
                            if (this.ordenesPrevias.length > 0) {
                                this.dialogoBusquedaOrdenesPrevias = true;
                            }
                        }
                    })
                    .catch((error) => {
                        if (error.response) {
                            if (error.response.status === 401) {
                            }
                        } else if (error.request) {
                            // console.log(error.request);
                        } else {
                            // console.log("Error", error.message);
                        }
                        // console.log(error.config);
                    });
            }
        },
        searchComprobante() {
            this.loading_btn = true;
            axios
                .get(
                    `/laboratorio/buscar/caja-comprobante?serie=${this.boleta.serie}&nro_doc=${this.boleta.nro_doc}`
                )
                .then(({ data }) => {
                    console.log(data);
                    if (data.comprobante.length > 0) {
                        this.cargarComprobante(data.comprobante[0]);
                    } else {
                        Toast.fire({
                            icon: "warning",
                            title:
                                "No se encontraron exámenes asociados a esta comprobante de pago",
                        });
                    }
                })
                .catch((error) => {
                    Toast.fire({
                        icon: "error",
                        title: error.response.data.message,
                    });
                })
                .finally(() => {
                    this.loading_btn = false;
                });
        },
        async getOrdenMed(ordenId) {
            try {
                let data = await this.fetchOrdenMed(ordenId);
                if (data) {
                    this.form.TipoReferencia = "N° Orden";
                    this.form.CodigoReferencia = ordenId;
                    this.handlerAtencion(data);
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
            this.form.IdServicio = atencion.IdServicioIngreso;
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
        },

        save() {
            //examenes
            let examenes = this.$store.getters.GET_EXAMENES_ORDEN;
            this.form.examenes = examenes;
            //Empleado
            let id = this.$store.getters.GET_USER_ID;
            this.form.IdEmpleado = id;
            this.loading = true;
            this.form
                .post(`/api/laboratorio/orden/store`)
                .then(({ data }) => {
                    if (data.status == "200") {
                        Toast.fire({
                            icon: "success",
                            title: data.message,
                        });
                        this.closeDialog();
                        //this.$router.push({ name: "laboratorio.orden.index" });
                    } else {
                        if (data.status == "500") {
                            this.swalMessage(data.message);
                        } else {
                            this.swalMessage(data.message);
                        }
                    }
                })
                .catch((error) => {
                    if (error.response.status == 422) {
                        Toast.fire({
                            icon: "error",
                            title: "Los datos ingresados no son validos",
                        });
                        //this.errors = error.response.data.errors;
                        this.step = 1;
                        if (this.errors.examenes) {
                            this.swalMessage("No se seleccionado ningún examen");
                        }
                    } else {
                        Toast.fire({
                            icon: "error",
                            title: error.response.data.message,
                        });
                        //this.limpiarFormulario();
                    }
                    // console.log(error.config);
                })
                .finally(() => {
                    this.loading = false;
                });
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

<style></style>
