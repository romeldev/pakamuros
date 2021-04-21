<template>
    <div class="container">
        <v-row>
            <v-col cols="12" class="pb-0">
                <h4>Atenciones médicas</h4>
                <hr>
            </v-col>
        </v-row>

        <!--        Inicio: Busqueda    -->
        <v-row>
            <v-col cols="4" class="align-items-end">
                <v-select
                    hide-details
                    single-line
                    dense
                    filled
                    label="Filtrar por"
                    v-model="opcionBusquedaSelect"
                    :items="opcionesBusqueda"
                    item-value="id"
                    item-text="nombre"
                    persistent-hint
                ></v-select>
            </v-col>

            <v-col cols="4" class="py-0" v-if="this.opcionBusquedaSelect === 'n_cuenta'">
                <v-text-field
                    type="number"
                    v-model="searchValue"
                    label="Ingrese N° Cuenta:"
                />
            </v-col>

            <v-col cols="4" class="py-0" v-if="this.opcionBusquedaSelect === 'hc_paciente'">
                <v-text-field
                    type="text"
                    v-model="searchValue"
                    label="Ingrese HC Paciente:"
                />
            </v-col>

            <v-col cols="2" class="">
                <v-btn :disabled="searchValue.length===0" color="primary" :loading="loading" @click="buscarAtenciones()" title="Buscar">
                    <i class="fa fa-search"></i>
                </v-btn>

                <v-btn :disabled="searchValue.length===0" color="primary" :loading="loading" @click="limpiar()"
                       title="Limpiar">
                    <v-icon>mdi-refresh</v-icon>
                </v-btn>
            </v-col>

            <v-col cols="2">
<!--                <v-btn depressed color="success" class="float-right text-xs" :loading="loading"-->
<!--                       @click="registrarMovimientoForm()">-->
<!--                    <i class="fa fa-plus"></i> &nbsp; Registrar-->
<!--                </v-btn>-->
            </v-col>
        </v-row>
        <!--        Fin: Busqueda    -->

        <!--    Inicio: Tabla de resultados -->
        <v-card>
            <v-card-text class="pb-0">
                <v-data-table
                    :headers="headers"
                    :items="items"
                    :loading="loading"
                    loading-text="Cargando..."
                    class="elevation-1"
                    disable-pagination
                    :hide-default-footer="true"
                >
                    <template v-slot:item.EstadoCita="{ item }">
                        <v-chip
                            class="ma-2 py-0 my-0"
                            :color="getColor(item)"
                            label
                            x-small
                            dark
                            text-color="black"
                        >
                            {{ item.EstadoCita }}
                        </v-chip>
                    </template>


                    <template v-slot:item.actions="{ item }">
                        <v-btn
                            :loading="loading"
                            title="Ver"
                            color="primary" fab x-small dark @click="generarAtencionPdf(item)"
                            v-if="item.IdEstadoCita == 2"
                        >
                            <v-icon>mdi-file-pdf-outline</v-icon>
                        </v-btn>
                    </template>


                </v-data-table
                >
                <v-row>
                    <v-col cols="4" sm="3">
                        <v-select
                            v-model="pageSize"
                            :items="pageSizes"
                            label="Elementos por página"
                            @change="handlePageSizeChange"
                        ></v-select>
                    </v-col>

                    <v-col cols="12" sm="9">
                        <v-pagination
                            v-model="page"
                            :length="totalPages"
                            total-visible="7"
                            next-icon="mdi-menu-right"
                            prev-icon="mdi-menu-left"
                            @input="handlePageChange"
                            class="align-content-end"
                        ></v-pagination>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
        <!--    Fin: Tabla de resultados -->
    </div>
</template>

<script>
export default {
    name: "AtencionMedica",
    data: () => ({
        // Tabla & busqueda
        page: 1,
        totalPages: 0,
        pageSize: 9,
        pageSizes: [3, 6, 9],
        searchValue: '',
        opcionesBusqueda: [],
        opcionBusquedaSelect: null,
        headers: [],
        items: [],
        loading: false,
        primeraBusqueda: false,
    }),
    mounted() {
        this.inicializar();
    },
    methods: {
        handlePageChange(value) {
            this.page = value;
            this.buscarAtenciones();
        },
        handlePageSizeChange(size) {
            this.pageSize = size;
            this.page = 1;
            this.buscarAtenciones();
        },

        inicializar(){
            this.configurarVentanaBusqueda();
        },
        configurarVentanaBusqueda() {
            this.headers = [
                {
                    text: "NC#",
                    align: "start",
                    sortable: false,
                    value: "NroCuenta",
                },
                {text: "Paciente", value: "NombreCompleto"},
                {text: "Servicio", value: "ServicioIngreso"},
                {text: "Médico", value: "NombreMedico"},
                {text: "N° HC", value: "NroHistoriaClinica"},
                {text: "Fecha (Cita)", value: "FechaIngreso"},
                {text: "Hora (Cita)", value: "HoraIngreso"},
                {text: "Hora (Ate)", value: "HoraEgreso"},
                {text: "Plan", value: "TipoFinanciamiento"},
                {text: "Estado", value: "EstadoCita"},
                {text: "", value: "actions", sortable: false},
            ];
            this.opcionesBusqueda = [
                {id: "n_cuenta", nombre: "N° Cuenta"},
                {id: "hc_paciente", nombre: "HC. Paciente"},
            ];

            this.opcionBusquedaSelect = "n_cuenta";

            this.page = 1;
            this.totalPages = 0;
            this.items = [];
        },
        buscarAtenciones() {
            this.loading = true;
            axios
                .post('/api/consulta_externa/atencion_medica/search', {
                    tipo: this.opcionBusquedaSelect,
                    parametro: this.searchValue,
                    page: this.page,
                    pagesize: this.pageSize,
                })
                .then(({data}) => {
                    console.log(data);
                    if (data.message === "OK") {
                        this.items = data.respuesta.data;
                        this.totalPages = data.respuesta.last_page;
                    } else {
                        if (this.primeraBusqueda) {
                            this.items = [];
                            Toast.fire({icon: "error", title: data.message});
                        }
                    }
                    this.primeraBusqueda = true;
                    this.loading = false;
                })
                .catch((error) => {
                    Toast.fire({
                        icon: "error",
                        title: error.response.data.message,
                    });

                    if (error.response.status == 422) {
                        this.errors = error.response.data.errors;
                    }
                })
                .finally(() => (this.loading = false));
        },
        generarAtencionPdf(item) {
            window.open(
                `/consulta_externa/atencion_medica/pdf/${item.IdAtencionMain}`,
                "_blank"
            );
        },
        getColor({ EstadoCita }) {
            switch (EstadoCita) {
                case "Separada":
                    return "purple lighten-4";
                    break;
                case "Atendido":
                    return "green accent-3";
                    break;
                case "Pagada":
                    return "blue lighten-4";
                    break;
                default:
                    return "amber";
                    break;
            }
        },
        limpiar() {
            this.searchValue = null;
            this.items = [];
        }
    }
};
</script>
