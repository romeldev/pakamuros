<template>
    <div class="container">
        <v-row>
            <v-col cols="12">
                <h4>Reporte: Consumo por paciente (farmacia)</h4>
                <hr class="mb-1 pb-1">

                <v-row>
                    <v-col cols="12">
                        <fieldset class="border pl-2 pr-2">
                            <legend class="w-auto">
                                Seleccione al paciente
                            </legend>

                            <v-row class="mt-0 pt-0">
                                <v-col cols="12" md="3">
                                    <v-text-field label="N° HC" v-model="paciente.NroHistoriaClinica"
                                                  disabled></v-text-field>
                                </v-col>

                                <v-col cols="12" md="8">
                                    <v-text-field label="Apellidos y nombres del paciente"
                                                  v-model="paciente.ApellidosNombres" disabled></v-text-field>
                                </v-col>

                                <v-col cols="12" md="1">
                                    <v-btn block color="dark" @click="tooglePaciente">
                                        <v-icon>mdi-account-search</v-icon>
                                    </v-btn>
                                </v-col>
                            </v-row>

                        </fieldset>
                    </v-col>
                </v-row>

                <v-row>
                    <v-col md="5" cols="12">
                        <fieldset class="border pl-2">
                            <legend class="w-auto">
                                <input type="radio" name="radio_opcion" id="radio_fecha" value="buscar_fecha"
                                       v-model="tipo_busqueda">&nbsp;<label for="radio_fecha">Filtrar por
                                fechas</label>
                            </legend>
                            <v-dialog
                                ref="dialog"
                                v-model="modalSeleccionarFecha"
                                :return-value.sync="date"
                                persistent
                                width="290px"
                            >
                                <template v-slot:activator="{ on, attrs }">
                                    <div class="row">
                                        <v-col cols="12" lg="6">
                                            <v-text-field
                                                v-model="fechaInicio"
                                                type="date"
                                                label="Fecha de inicio"
                                                prepend-icon="mdi-calendar"
                                                readonly
                                                v-bind="attrs"
                                                v-on="on"
                                            ></v-text-field>
                                        </v-col>

                                        <v-col cols="12" lg="6">
                                            <v-text-field
                                                v-model="fechaFin"
                                                type="date"
                                                label="Fecha de fin"
                                                prepend-icon="mdi-calendar"
                                                readonly
                                                v-bind="attrs"
                                                v-on="on"
                                            ></v-text-field>
                                        </v-col>
                                    </div>
                                </template>
                                <v-date-picker
                                    v-model="dates"
                                    range
                                >
                                    <v-spacer></v-spacer>
                                    <v-btn
                                        text
                                        color="primary"
                                        @click="modalSeleccionarFecha = false"
                                    >
                                        Cancelar
                                    </v-btn>
                                    <v-btn
                                        text
                                        color="primary"
                                        @click="$refs.dialog.save(dates)"
                                    >
                                        OK
                                    </v-btn>
                                </v-date-picker>
                            </v-dialog>
                        </fieldset>

                    </v-col>

                    <v-col md="7" cols="12">
                        <fieldset class="border pl-2 pr-2">
                            <legend class="w-auto">
                                <input type="radio" name="radio_opcion" id="radio_cuenta" value="buscar_cuenta"
                                       v-model="tipo_busqueda">&nbsp;<label for="radio_cuenta">Filtrar por N°
                                de cuenta</label>
                            </legend>
                            <v-row class="mt-0 pt-0">

                                <v-col cols="12" lg="3">
                                    <v-text-field label="N° Cuenta" v-model="atencion.IdCuentaAtencion"
                                                  disabled></v-text-field>
                                </v-col>

                                <v-col cols="12" lg="3">
                                    <v-text-field label="Plan financiamiento"
                                                  v-model="atencion.FuenteFinanciamiento"
                                                  disabled></v-text-field>
                                </v-col>

                                <v-col cols="12" lg="3">
                                    <v-text-field label="F. Ing." v-model="atencion.FechaIngreso"
                                                  disabled></v-text-field>
                                </v-col>

                                <v-col cols="12" lg="3">
                                    <v-btn-toggle>
                                        <v-btn color="dark" @click="seleccionarCuenta">
                                            <v-icon>mdi-folder-search</v-icon>
                                        </v-btn>

                                        <v-btn color="error" @click="setAtencion">
                                            <v-icon color="red">mdi-close</v-icon>
                                        </v-btn>
                                    </v-btn-toggle>

                                </v-col>
                            </v-row>
                        </fieldset>
                    </v-col>
                </v-row>
            </v-col>
        </v-row>

        <v-row class="mt-0 pt-0">
            <v-col cols="12" md="5">
                <fieldset class="border pl-2">
                    <legend class="w-auto">
                        <input type="checkbox" v-model="filtro_ginecologia" id="label_filtro_ginecologia">
                        <label for="label_filtro_ginecologia"> &nbsp; Buscar perfil</label>
                    </legend>

                    <v-select
                        v-model="comboPerfilSelected"
                        :items="comboPerfil"
                        label="Seleccionar perfil"
                        item-value="idFactPaquete"
                        item-text="Descripcion"
                        :disabled="!filtro_ginecologia"
                    ></v-select>
                </fieldset>
            </v-col>

            <v-col cols="12" md="7" class="align-self-center">
                <v-btn block color="primary" @click="verReporte">
                    <v-icon dark>
                        mdi-eye
                    </v-icon>
                    &nbsp; Ver reporte
                </v-btn>

                <v-btn block color="deep-dark" class="mt-2" @click="generarPdf">
                    <v-icon dark>
                        mdi-file-document
                    </v-icon>
                    &nbsp; Generar PDF
                </v-btn>
            </v-col>
        </v-row>
        <v-row>
            <v-col cols="12" class="pb-0">
                <v-card>
                    <v-card-title>
                        <v-text-field
                            v-model="consumoBuscar"
                            append-icon="mdi-magnify"
                            label="Buscar en resultados de búsqueda por: Consumo"
                            single-line
                            hide-details
                        ></v-text-field>
                    </v-card-title>

                    <v-data-table
                        dense
                        :search="consumoBuscar"
                        :sort-by.sync="consumoSortBy"
                        :sort-desc.sync="consumoSortDesc"
                        :headers="cabeceraConsumo"
                        :items="listadoConsumo"
                        :items-per-page="5"
                    ></v-data-table>
                </v-card>
            </v-col>
        </v-row>

<!--        Reporte de consumo por perfil -->
        <v-row v-if="filtro_ginecologia">
            <v-col cols="12" class="pb-0">
                <v-card>
                    <v-card-title>
                        <v-text-field
                            v-model="perfilBuscar"
                            append-icon="mdi-magnify"
                            label="Buscar en resultados de búsqueda por: Perfil"
                            single-line
                            hide-details
                        ></v-text-field>
                    </v-card-title>

                    <v-data-table
                        dense
                        :search="perfilBuscar"
                        :sort-by.sync="perfilSortBy"
                        :sort-desc.sync="perfilSortDesc"
                        :headers="cabeceraPerfil"
                        :items="listadoPerfil"
                        :items-per-page="5"
                    ></v-data-table>
                </v-card>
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
    name: "ReporteConsumoDiagnostico",
    components: {
        ModalPaciente,
        ModalAtencion,

    },
    data: () => ({
        // Interfaz
        tipo_busqueda: "buscar_fecha",
        filtro_ginecologia: false,
        solicitud_modal_atencion: false,

        // Perfil
        comboPerfilSelected: null,
        comboPerfil: [],

        // Paciente
        paciente: {},
        dialogPaciente: false,

        // Atencion
        atencion: {
            fuente_financiamiento: {}
        },
        dialogAtencion: false,

        // Tabla resultados (consumo)
        consumoSortBy: "cod_diagnostico",
        consumoSortDesc: true,
        listadoConsumo: [],
        cabeceraConsumo: [],
        consumoBuscar: '',

        // Tabla resultados (perfil)
        perfilSortBy: "descrip_paquete",
        perfilSortDesc: true,
        listadoPerfil: [],
        cabeceraPerfil: [],
        perfilBuscar: '',

        // Otros
        loading: false,
        modalSeleccionarFecha: false,
        dates: [new Date().toISOString().substr(0, 10), new Date().toISOString().substr(0, 10)],
        date: null

    }),
    watch: {

        tipo_busqueda: function(val)
        {
            if(this.tipo_busqueda === 'buscar_fecha')
            {
                this.setAtencion();
            }
        },
        paciente: function(val) {
            this.atencion.IdCuentaAtencion = null;
            this.atencion.FuenteFinanciamiento = null;
        },

        dialogPaciente: function (val)
        {
            if(val === false && this.solicitud_modal_atencion && this.paciente.IdPaciente != undefined)
            {
                this.solicitud_modal_atencion = false;
                this.seleccionarCuenta();
            }
        },

        filtro_ginecologia: function(val)
        {
            if(!val)
            {
                this.comboPerfilSelected = null;
                this.listadoPerfil = []
            }
        }
    },
    computed:
        {
            maximaFecha() {
                let fecha = new Date();
                fecha.setMonth(fecha.getMonth() - 1);
                return fecha.toISOString().substr(0, 7);
            },

            fechaInicio() {
                return (this.dates.length > 0) ? this.dates[0] : null;
            },

            fechaFin() {
                return (this.dates.length > 1) ? this.dates[1] : null;
            },

            descripcionAtencion()
            {
                let descripcion = '';
                descripcion+="F. Ingreso"
                return descripcion;
            }
        },
    mounted() {
        this.inicializar();
    },
    methods: {
        inicializar() {
            this.setCabeceraConsumo();
            this.setCabeceraPerfil();
            this.setAtencion();
            this.setPaciente();
            this.setComboPerfil();
        },

        setCabeceraConsumo()
        {
            this.cabeceraConsumo = [
                {text: "CÓDIGO", value: "codigo"},
                {text: "PRODUCTO", value: "denominacion"},
                {text: "P.U.", value: "precio"},
                {text: "CIE10", value: "cod_diagnostico"},
                {text: "DIAG", value: "diagnostico"},
            ]
        },

        setCabeceraPerfil()
        {
            this.cabeceraPerfil = [
                {text: "PAQUETE", value: "descrip_paquete"},
                {text: "CÓDIGO", value: "codigo"},
                {text: "PRODUCTO", value: "denominacion"},
                {text: "CANT. PAQUETE", value: "cant_paquete"},
                {text: "CANT. CONSUMO", value: "cant_consumo"},
                {text: "DIFERENCIA", value: "cant_diferencia"},
            ]
        },

        tooglePaciente()
        {
            this.dialogPaciente = true;
            this.setAtencion()
        },

        setAtencion()
        {
            this.atencion = {
                Edad: null,
                FechaEgreso: null,
                FechaIngreso: null,
                FuenteFinanciamiento: null,
                IdAtencion: null,
                IdCuentaAtencion: null,
                Medico: null,
                NroRecetas: null,
                Servicio: null
            };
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

        setComboPerfil()
        {
            axios.post("/api/farmacia/consumo_paciente/componentes", {
                solicitud: 'combo-perfil',
            }).then(({data}) => {
                this.comboPerfil = data;
            })
        },

        getListadoConsumo()
        {
            axios.post("/api/farmacia/consumo_paciente/componentes", {
                solicitud: 'listado-consumo',
                IdPaciente: this.paciente.IdPaciente,
                IdAtencion: this.atencion.IdAtencion,
                IdCuentaAtencion: this.atencion.IdCuentaAtencion,
                FechaInicio: this.fechaInicio,
                FechaFin: this.fechaFin,
            }).then(({data}) => {
                this.cabeceraConsumo = data.cabecera;
                this.listadoConsumo = data.listado;

                if (data.listado.length === 0)
                {
                    this.$store.dispatch("TOASTR_MESSAGE", {message:"No se han encontrado resultados de consumo", icon:"error"});
                }
            });
        },

        getListadoPerfil()
        {

            if(this.comboPerfilSelected == undefined) { return; }
            axios.post("/api/farmacia/consumo_paciente/componentes", {
                solicitud: 'listado-perfil',
                IdPaciente: this.paciente.IdPaciente,
                IdAtencion: this.atencion.IdAtencion,
                IdCuentaAtencion: this.atencion.IdCuentaAtencion,
                FechaInicio: this.fechaInicio,
                FechaFin: this.fechaFin,
                IdPerfil: this.comboPerfilSelected
            }).then(({data}) => {
                this.listadoPerfil = data;
            });
        },

        verReporte() {

            // Validacion de campos antes de ejecutar metodo
            if(this.tipo_busqueda === 'buscar_fecha' && this.paciente.IdPaciente == null)
            {
                this.$store.dispatch("TOASTR_MESSAGE", {message:"Debes indicar el paciente ", icon:"error"});
                return;
            }

            if(this.tipo_busqueda === 'buscar_fecha' && (this.fechaInicio == undefined || this.fechaFin == undefined))
            {
                this.$store.dispatch("TOASTR_MESSAGE", {message:"Debes indicar las fechas", icon:"error"});
                return;
            }
            if(this.tipo_busqueda === 'buscar_cuenta' && this.atencion.IdAtencion == undefined)
            {
                this.$store.dispatch("TOASTR_MESSAGE", {message:"Debes seleccionar una cuenta.", icon:"error"});
                return;
            }


            this.consumoBuscar = '';
            this.perfilBuscar = '';

            this.getListadoConsumo();
            this.getListadoPerfil();
        },

        seleccionarCuenta() {
            if (this.paciente.IdPaciente == undefined) {
                this.solicitud_modal_atencion = true;
                this.dialogPaciente = true;
                return;
            }
            this.tipo_busqueda = "buscar_cuenta";
            this.dialogAtencion = true;
        },

        generarPdf() {

            // Validacion de campos antes de ejecutar metodo
            if(this.tipo_busqueda === 'buscar_fecha' && this.paciente.IdPaciente == null)
            {
                this.$store.dispatch("TOASTR_MESSAGE", {message:"Debes indicar el paciente ", icon:"error"});
                return;
            }

            if(this.tipo_busqueda === 'buscar_fecha' && (this.fechaInicio == undefined || this.fechaFin == undefined))
            {
                this.$store.dispatch("TOASTR_MESSAGE", {message:"Debes indicar las fechas", icon:"error"});
                return;
            }
            if(this.tipo_busqueda === 'buscar_cuenta' && this.atencion.IdAtencion == undefined)
            {
                this.$store.dispatch("TOASTR_MESSAGE", {message:"Debes seleccionar una cuenta.", icon:"error"});
                return;
            }

            let query = "?";
            let tempIdAtencion = (this.atencion.IdAtencion == undefined)?0:this.atencion.IdAtencion;
            let tempIdCuentaAtencion = (this.atencion.IdCuentaAtencion == undefined)?0:this.atencion.IdCuentaAtencion;
            query = query + `solicitud=listado-consumo&`;
            query = query + `IdPaciente=${this.paciente.IdPaciente}&`;
            query = query + `IdAtencion=${tempIdAtencion}&`;
            query = query + `IdCuentaAtencion=${tempIdCuentaAtencion}&`;
            query = query + `FechaInicio=${this.fechaInicio}&`;
            query = query + `FechaFin=${this.fechaFin}&`;
            query = query + `IdPerfil=${this.comboPerfilSelected}`;
            window.open(
                `/farmacia/reporte/consumo_paciente/${query}`,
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
