<template>
    <div class="container">
        <v-row>
            <v-col cols="12">
                <h4>Reporte: Consumo por cuenta</h4>
                <hr class="mb-1 pb-1">
            </v-col>
        </v-row>

        <v-row class="mt-0 pt-0">
            <v-col cols="12" md="4">
                <v-text-field
                    dense
                    v-model="nroCuenta"
                    type="number"
                    label="N° de cuenta"
                    append-icon="mdi-account-search-outline"
                    clearable
                    clear-icon="mdi-close-circle"
                    :readonly="!enableTextFieldNroCuenta"
                    @click:append="buscarInterfaz"
                    @click:clear="limpiarVista"
                    v-on:keyup.enter="buscarInterfaz"
                ></v-text-field>
            </v-col>

            <v-col cols="12" md="8">
                <v-text-field
                    dense
                    v-model="outputs.descripcion"
                    label="Descripción de cuenta"
                    disabled
                ></v-text-field>
                <v-row class="">
                    <v-col cols="12" md="4">
                        <v-text-field
                            dense
                            v-model="outputs.nroHistoria"
                            label="N° HC"
                            disabled
                        ></v-text-field>
                    </v-col>

                    <v-col cols="12" md="8">
                        <v-text-field
                            dense
                            v-model="outputs.nombrePaciente"
                            label="Paciente"
                            disabled
                        ></v-text-field>
                    </v-col>
                </v-row>

                <!-- Tipo de reporte -->
                <v-row class="mt-0 pt-0">
                    <v-col cols="12">
                        <fieldset class="border pl-2">
                            <legend class="w-auto">
                                <label>Tipo de reporte</label>
                            </legend>

                            <input type="radio" name="radio_opcion" id="radio_mensual" value="mensual" v-model="tipoReporte" disabled> <label for="radio_mensual">Mensual</label>
                            <input type="radio" name="radio_opcion" id="radio_detallado" value="detallado" v-model="tipoReporte" disabled> <label for="radio_detallado">Detallado</label>

                            <div class="d-block">
                                <input type="checkbox" v-model="incluirOrigen" id="label_filtro_ginecologia">
                                <label for="label_filtro_ginecologia"> &nbsp; Incluir cuentas relacionadas (Emergencia, si las hubiera)</label>
                                <v-text-field
                                    dense
                                    v-model="nroCuentaRelacionada"
                                    label="N° de cuenta relacionada"
                                    disabled
                                ></v-text-field>

                            </div>


                            <v-select
                                dense
                                outlined
                                v-model="comboMensualSeleccion"
                                :items="comboMensualOpciones"
                                label="Seleccione mes de análisis"
                                item-value="mes"
                                item-text="descrip_mes"
                            ></v-select>
                        </fieldset>
                    </v-col>
                </v-row>

                <!-- Boton buscar -->
                <v-row class="mt-0 pt-0">
                    <v-col cols="12">
                        <v-btn color="primary" @click="generarPdf">Ver reporte</v-btn>
                    </v-col>
                </v-row>

            </v-col>
        </v-row>

        <modal-paciente
            :showModal.sync="dialogPaciente"
            :return.sync="paciente"
        ></modal-paciente>

        <modal-atencion
            :showModal.sync="dialogAtencion"
            :searchParam="paciente.IdPaciente"
            :return.sync="atencion"
        ></modal-atencion>

    </div>
</template>

<script>
import ModalPaciente from "./ModalPaciente";
import ModalAtencion from "./ModalAtencion";

export default {
    name: "ReporteConsumoCuenta",
    components: {
        ModalPaciente,
        ModalAtencion,

    },
    data: () => ({
        // Interfaz
        nroCuenta: '',
        nroCuentaRelacionada: '',
        tipoReporte: 'mensual',
        incluirOrigen: true,
        solicitud_modal_atencion: true,
        enableTextFieldNroCuenta: true,
        outputs: {},

        // Paciente
        dialogPaciente: false,
        paciente: {},

        // Atencion
        dialogAtencion: false,
        atencion: {
            fuente_financiamiento: {}
        },

        // Combo mensual
        comboMensualOpciones: [],
        comboMensualSeleccion: null,

        // Otros
        loading: false,

    }),
    watch: {
        dialogPaciente: function (val)
        {
            if(val === false && this.solicitud_modal_atencion && this.paciente.IdPaciente != undefined)
            {
                this.solicitud_modal_atencion = false;
                this.seleccionarCuenta();
            }
        },

        atencion: function (val) {
            if (this.atencion.IdAtencion !== null)
            {
                this.nroCuenta = this.atencion.IdAtencion;
                this.buscarCuenta();
            }
        },
    },
    computed:
        {

        },
    mounted() {
        this.inicializar();
    },
    methods: {

        inicializar() {
            this.limpiarVista();
        },

        limpiarVista()
        {
            this.nroCuenta = '';
            this.nroCuentaRelacionada = '';
            this.enableTextFieldNroCuenta = true;
            this.setPaciente();
            this.setAtencion();
            this.setOutputs();
        },

        setOutputs()
        {
            this.outputs = {
                descripcion: '',
                nroHistoria: '',
                nombrePaciente: '',
            }
            this.nroCuentaRelacionada = '';
            this.comboMensualOpciones = [];
            this.comboMensualSeleccion = null;
        },

        setPaciente()
        {
            this.paciente = {
                ApellidosNombres: null,
                DireccionDomicilio: null,
                FechaNacimiento: null,
                IdPaciente: null,
                IdTipoSexo: null,
                NroDocumento: null,
                NroHistoriaClinica: null,
            };
        },

        setAtencion()
        {
            this.atencion = {
                Edad: null,
                FechaEgreso: null,
                FechaIngreso: null,
                FuenteFinanciamiento: null,
                IdAtencion: null,
                Medico: null,
                NroRecetas: null,
                Servicio: null
            };
        },

        tooglePaciente()
        {
            this.solicitud_modal_atencion = true;
            this.dialogPaciente = true;
            this.setAtencion()
        },

        seleccionarCuenta() {
            if (this.paciente.IdPaciente == undefined) {
                this.solicitud_modal_atencion = true;
                this.dialogPaciente = true;
                return;
            }
            this.dialogAtencion = true;
        },

        buscarInterfaz()
        {
            if (this.nroCuenta == null || this.nroCuenta.length < 1)
            {
                this.tooglePaciente();
            }
            else
            {
                this.buscarCuenta();
            }
        },

        buscarCuenta()
        {
            axios.post("/api/farmacia/reportes/consumo_cuenta/componentes", {nroCuenta: this.nroCuenta})
                .then(({data}) => {
                    if(data.status === 500) {
                        this.enableTextFieldNroCuenta = true;
                        this.$store.dispatch("TOASTR_MESSAGE", {message:data.message, icon:"error"});
                        this.setOutputs();
                    } else
                    {
                        this.enableTextFieldNroCuenta = false;
                        this.outputs                = data.result;
                        this.comboMensualOpciones   = data.meses;
                        this.nroCuentaRelacionada   = data.nroCuentaRelacionada;
                    }
            })
        },

        generarPdf()
        {
            // Validacion de campos antes de ejecutar metodo
            if(this.nroCuenta == null)
            {
                this.$store.dispatch("TOASTR_MESSAGE", {message:"Debes indicar el número de cuenta ", icon:"error"});
                return;
            }

            if(this.nroCuenta.length < 1)
            {
                this.$store.dispatch("TOASTR_MESSAGE", {message:"Debes indicar el número de cuenta ", icon:"error"});
                return;
            }

            if(this.tipoReporte === 'mensual' && this.comboMensualSeleccion == null)
            {
                this.$store.dispatch("TOASTR_MESSAGE", {message:"Debes indicar el mes de análisis ", icon:"error"});
                return;
            }
            let query = "?";
            query = query + `tipo=${this.tipoReporte}&`;
            query = query + `nro_cuenta=${this.nroCuenta}&`;
            query = query + `incluir_origen=${this.incluirOrigen}&`;
            query = query + `mes=${this.comboMensualSeleccion}`;
            window.open(
                `/farmacia/reportes/consumo_cuenta/${query}`,
                "_blank"
            );
        },
    },
};
</script>

<style scoped>

legend {
    font-size: 1em;
}

</style>
