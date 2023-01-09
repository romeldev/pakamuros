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

                <fieldset class="border pl-2">
                    <legend class="w-auto">
                        <label>Cuentas relacionadas</label>
                    </legend>

                    <div class="d-block">
                        <v-text-field
                            dense
                            v-model="nroCuentaRelacionada"
                            label="N° de cuenta relacionada encontrada (emergencia): "
                            disabled
                        ></v-text-field>
                    </div>

                    <v-select
                        multiple
                        chips
                        class="mr-1"
                        dense
                        outlined
                        v-model="comboAtencionesSeleccion"
                        :items="comboAtencionesOpciones"
                        label="Incluir otras cuentas en reporte"
                        item-value="value"
                        hint="Seleccione cuentas a incluir, o deje en blanco"
                        persistent-hint
                    >

                        <template v-slot:prepend-item>
                            <v-list-item
                                ripple
                                @click="toggle"
                            >
                                <v-list-item-action>
                                    <v-icon :color="comboAtencionesSeleccion.length > 0 ? 'primary' : ''">
                                        {{ icon }}
                                    </v-icon>
                                </v-list-item-action>
                                <v-list-item-content>
                                    <v-list-item-title>
                                        Seleccionar todo
                                    </v-list-item-title>
                                </v-list-item-content>
                            </v-list-item>
                            <v-divider class="mt-2"></v-divider>
                        </template>

                        <template v-slot:item="{ active, item, attrs, on }">
                            <v-list-item v-on="on" v-bind="attrs" #default="{ active }">
                                <v-list-item-action>
                                    <v-checkbox :input-value="active"></v-checkbox>
                                </v-list-item-action>
                                <v-list-item-content>
                                    <v-list-item-title>
                                        <v-row no-gutters align="center">
                                            <v-chip class="mr-1" text-color="black" color="grey lighten-3" small
                                            >N°C: {{ item.IdCuentaAtencion }}</v-chip>
                                            <v-chip class="mr-1" text-color="black" color="grey lighten-3" small
                                            >F. Ingreso: {{ item.FechaIngreso }}</v-chip>
                                            <v-chip class="mr-1" text-color="black" color="grey lighten-3" small
                                            >FF: {{ item.FuenteFinanciamiento }}</v-chip>
                                            <v-chip class="mr-1" text-color="black" color="blue-grey lighten-4" small
                                            >N° Recetas: {{ item.NroRecetas }}</v-chip>
                                            <v-chip class="mr-1" text-color="black" color="grey lighten-3" small
                                            >{{ item.Servicio }}</v-chip>
                                            <v-spacer></v-spacer>
                                            <v-chip text-color="white" :color="item.Color" small
                                            >{{ item.TipoServicio }}</v-chip>
                                        </v-row>
                                    </v-list-item-title>
                                </v-list-item-content>
                            </v-list-item>
                        </template>

                        <template v-slot:selection="{ item, index }">
                            <v-chip v-if="index === 0" class="mt-1">
                                <span>{{ item.IdCuentaAtencion }}</span>
                            </v-chip>
                            <span
                                v-if="index === 1"
                                class="grey--text text-caption"
                            >
                          (+{{ comboAtencionesSeleccion.length - 1 }} cuenta(s))
                        </span>
                        </template>


                        <template v-slot:append-item>
                            <v-divider class="mb-2"></v-divider>
                            <v-list-item disabled>
                                <v-list-item-avatar color="grey lighten-3">
                                    <v-icon>
                                        mdi-alert-circle-outline
                                    </v-icon>
                                </v-list-item-avatar>

                                <v-list-item-content v-if="likesAllAtenciones">
                                    <v-list-item-title>
                                        Has seleccionado todas las cuentas del paciente
                                    </v-list-item-title>
                                </v-list-item-content>

                                <v-list-item-content v-else-if="likesSomeAtenciones">
                                    <v-list-item-title>
                                        Atenciones adicionales a incluir:
                                    </v-list-item-title>
                                    <v-list-item-subtitle>
                                        {{ comboAtencionesSeleccion.length }}
                                    </v-list-item-subtitle>
                                </v-list-item-content>

                                <v-list-item-content v-else>
                                    <v-list-item-title>
                                        Si no deseas incluir cuentas relacionadas...
                                    </v-list-item-title>
                                    <v-list-item-subtitle>
                                        No selecciones ninguna opción en esta lista
                                    </v-list-item-subtitle>
                                </v-list-item-content>
                            </v-list-item>
                        </template>

                    </v-select>

                </fieldset>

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

                            <v-select
                                dense
                                outlined
                                v-model="tiposFinanciamientoSelected"
                                :items="tiposFinanciamiento"
                                label="Seleccione tipos de financiamiento"
                                multiple
                            ></v-select>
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
                        <v-btn color="primary" @click="generarPdf" :loading="loading">Ver reporte</v-btn>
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

        // Combo atenciones
        comboAtencionesOpciones: [],
        comboAtencionesSeleccion: [],

        // Combo mensual
        comboMensualOpciones: [],
        comboMensualSeleccion: null,
        tiposFinanciamiento: [],
        tiposFinanciamientoSelected: [],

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

        comboAtencionesOpciones: function (val)
        {
            if (this.comboAtencionesOpciones.length > 0)
            {
                if (this.nroCuentaRelacionada != undefined && this.nroCuentaRelacionada != 0)
                {
                    let objeto = this.comboAtencionesOpciones.find(row => row.IdCuentaAtencion == this.nroCuentaRelacionada);
                    this.comboAtencionesSeleccion.push(objeto.IdCuentaAtencion);
                }
            }
        },

        comboAtencionesSeleccion: function (val)
        {
            this.listarComboMeses();
            this.listarTipoFinanciamientos();
        },

        atencion: function (val) {
            if (this.atencion.IdAtencion !== null)
            {
                this.nroCuenta = this.atencion.IdCuentaAtencion;
                this.buscarCuenta();
            }
        },
        tiposFinanciamiento: function (val) {
            //selected all
            this.tiposFinanciamientoSelected = this.tiposFinanciamiento.map(item => item.value);
        },
    },
    computed:
        {
            likesAllAtenciones () {
                return this.comboAtencionesSeleccion.length === this.comboAtencionesOpciones.length
            },
            likesSomeAtenciones () {
                return this.comboAtencionesSeleccion.length > 0 && !this.likesAllAtenciones
            },
            icon () {
                if (this.likesAllAtenciones) return 'mdi-close-box'
                if (this.likesSomeAtenciones) return 'mdi-minus-box'
                return 'mdi-checkbox-blank-outline'
            },

            cuentasString()
            {
                let cuentaString  = (this.comboAtencionesSeleccion.length>0)?this.nroCuenta+",":this.nroCuenta;
                return `${cuentaString}${this.comboAtencionesSeleccion}`;
            },
            tiposFinanciamientoString(){
                return this.tiposFinanciamientoSelected.join(',');
            }

        },
    mounted() {
        this.inicializar();
    },
    methods: {
        inicializar() {
            this.limpiarVista();
        },

        toggle () {
            this.$nextTick(() => {
                if (this.likesAllAtenciones) {
                    this.comboAtencionesSeleccion = []
                } else {
                    this.comboAtencionesSeleccion = this.comboAtencionesOpciones.slice()
                }
            })
        },

        limpiarVista()
        {
            this.nroCuenta = '';
            this.nroCuentaRelacionada = '';
            this.enableTextFieldNroCuenta = true;
            this.tiposFinanciamientoSelected = [];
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
            this.comboAtencionesOpciones = [];
            this.comboAtencionesSeleccion = [];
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

        listarComboMeses()
        {
            if(this.cuentasString.length>0)
            {
                this.loading = true;
                axios.get("/api/farmacia/reportes/consumo_cuenta/meses/"+this.cuentasString)
                    .then(({data}) => {
                        this.comboMensualOpciones = data;
                        this.loading = false;
                    });
            }
        },

        listarTipoFinanciamientos()
        {
            if(this.cuentasString.length>0)
            {
                this.loading = true;
                axios.get("/api/farmacia/reportes/consumo_cuenta/tipos_financiamiento/"+this.cuentasString)
                    .then(({data}) => {
                        this.tiposFinanciamiento = data;
                    }).finally(() => {
                        this.loading = false;
                    });
            }
        },

        buscarCuenta()
        {
            this.loading = true;
            axios.post("/api/farmacia/reportes/consumo_cuenta/componentes", {nroCuenta: this.nroCuenta})
                .then(({data}) => {
                    if(data.status === 500) {
                        this.enableTextFieldNroCuenta = true;
                        this.$store.dispatch("TOASTR_MESSAGE", {message:data.message, icon:"error"});
                        this.setOutputs();
                    } else
                    {
                        this.enableTextFieldNroCuenta   = false;
                        this.outputs                    = data.result;
                        this.comboMensualOpciones       = data.result.meses;
                        this.nroCuentaRelacionada       = data.result.nroCuentaRelacionada;
                        this.comboAtencionesOpciones    = data.result.lista_atenciones;
                        this.tiposFinanciamiento   = data.result.tipos_financiamiento;
                    }
                    this.loading = false;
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

            // Concatenar cuentas
            let query = "?";
            query = query + `tipo=${this.tipoReporte}&`;
            query = query + `cuentas=${this.cuentasString}&`;
            query = query + `tiposfinanciamiento=${this.tiposFinanciamientoString}&`;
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
