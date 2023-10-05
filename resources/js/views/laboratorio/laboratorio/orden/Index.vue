<template>
    <v-card>
        <v-card-title class="justify-end">
            <v-row>
                <v-col cols="auto">
                    <div class="input-group">
                        <div style="width: 200px !important">
                            <v-select outlined dense hide-details label="Tipo Búsqueda Paciente" v-model="search.tipo"
                                :items="tiposBusquedasOrd" item-value="id" item-text="value" persistent-hint></v-select>
                        </div>
                        <v-text-field class="my-0 py-0" style="width: 25rem !important" v-model="search.parametro"
                            label="Parámetro búsqueda de paciente" outlined dense hide-details
                            v-on:keyup.enter="searchOrdenes"></v-text-field>
                        <div style="width: 130px !important">
                            <v-select outlined dense hide-details :dark="search.estado === 'Incompleto'"
                                :class="search.estado === 'Incompleto' ? 'error' : ''" label="Estado Orden"
                                v-model="search.estado" :items="estadosBusquedasOrd" item-value="id" item-text="value"
                                persistent-hint></v-select>
                        </div>
                        <div style="width: 10rem !important">
                            <v-select outlined dense hide-details clearable label="AREA" v-model="search.area_id"
                                :items="entriesAreas" item-value="IdAreaLaboratorio" item-text="Nombre"
                                persistent-hint></v-select>
                        </div>
                        <v-btn depressed class="btn btn-outline-secondary" color="primary" :loading="loading"
                            @click="searchOrdenes">
                            Buscar
                        </v-btn>
                        <v-btn depressed class="btn btn-outline-secondary mb-2" color="secondary" :loading="loading"
                            @click="limpiar()">
                            Limpiar
                        </v-btn>
                    </div>
                </v-col>
                <v-spacer></v-spacer>
                <v-btn depressed color="success" :loading="loading" v-if="can('OrdenesPatologia', 'Agregar')"
                    class="float-right text-xs mr-2" @click="$refs.LabFormRef.openDialog()">
                    <i class="fa fa-plus"></i> &nbsp; REGISTRAR
                </v-btn>
            </v-row>
        </v-card-title>
        <v-card-text class="pb-0">
            <v-data-table :headers="headers" :items="ordenes" :loading="loading" item-key="IdOrdenLaboratorio"
                loading-text="Consultando Ordenes de laboratorio..." class="elevation-1" disable-pagination
                :item-class="isEmergencia" :hide-default-footer="true">
                <template v-slot:item.IdOrdenLaboratorio="{ item }">
                    <v-chip class="ma-2 py-0 my-0 font-weight-bold" outlined label x-small v-text="item.IdOrdenLaboratorio">
                    </v-chip><br />
                    <template v-if="item.empleado_abrev">
                        <v-chip class="ma-2 py-0 my-0 font-weight-bold" color="warning" label outlined x-small
                            v-text="item.empleado_abrev">
                        </v-chip>
                    </template>
                </template>
                <template v-slot:item.Estado="{ item }">
                    <!-- <v-chip class="ma-2" color="amber" small  text-color="black">Proceso</v-chip>-->
                    <v-chip class="ma-2 py-0 my-0" :color="getColor(item)" label x-small text-color="white"
                        v-text="item.Estado">
                    </v-chip>
                    <v-chip class="ma-2 py-0 my-0 font-weight-bold" :color="getColorImpresion(item)" label outlined x-small
                        :text-color="getColorImpresion(item)">
                        {{
                            `${item.NumeroImpresion === 0 ? "" : item.NumeroImpresion} ${item.EstadoImpresion
                                }`
                        }}
                    </v-chip>
                </template>
                <template v-slot:item.Sexo="{ item }">
                    <ul>
                        <li>
                            <span>{{ item.Sexo }}</span>
                        </li>
                        <li>
                            <span>{{ item.Edad }}</span>
                        </li>
                    </ul>
                </template>
                <template v-slot:item.DescripcionServicio="{ item }">
                    <v-chip class="ma-2 py-0 my-0 font-weight-bold" label outlined x-small
                        v-text="item.DescripcionServicio">
                    </v-chip><br />
                    <v-chip class="ma-2 py-0 my-0" v-if="item.tipo_servicio != null" label x-small
                        :color="item.tipo_servicio.Color">
                        <b>{{ item.tipo_servicio.Descripcion }}</b>
                    </v-chip>
                </template>
                <template v-slot:item.areas="{ item }">
                    <div v-for="(area, i) in depurarAreas(item.areas)" :key="i" class="py-0 my-0 font-weight-bold">
                        <span style="font-size: 0.6rem" class="py-0 my-0">{{
                            area.Nombre
                        }}</span>
                    </div>
                </template>
                <template v-slot:item.FechaCreacion="{ item }">
                    <span style="font-size: 0.7rem" class="py-0 my-0 font-weight-bold">{{
                        item.FechaCreacion
                    }}</span>
                </template>
                <template v-slot:item.actions="{ item }">
                    <v-menu bottom offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn class="ma-2" v-bind="attrs" v-on="on" color="primary" small>
                                Acciones
                                <v-icon right>
                                    mdi-arrow-down-drop-circle-outline
                                </v-icon></v-btn>
                        </template>
                        <v-list>
                            <v-list-item @click="ingresarResultados(item)" v-if="puedeEditar">
                                <v-list-item-title class="blue-grey--text">
                                    <v-icon color="blue-grey" left>
                                        mdi-beaker-plus-outline
                                    </v-icon>
                                    Ingresar Resultados</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="verReporte(item)">
                                <v-list-item-title class="success--text">
                                    <v-icon color="success" left> mdi-file-document </v-icon>
                                    Visualizar Reporte</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="downloadInformePaciente(item)" v-if="puedeImprimir">
                                <v-list-item-title class="red--text">
                                    <v-icon color="red" left> mdi-file-document </v-icon>
                                    Reporte Imprimible</v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="item.customviews_count > 0" @click="displayReportByCustomViews(item)">
                                <v-list-item-title class="indigo--text">
                                    <v-icon color="indigo" left> mdi-file-document </v-icon>
                                    Reporte por plantillas</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="displayReportByArea(item)">
                                <v-list-item-title class="teal--text">
                                    <v-icon color="teal" left> mdi-file-document </v-icon>
                                    Reporte por area</v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="puedeEditar" @click="editarExamenes(item)">
                                <v-list-item-title class="blue--text">
                                    <v-icon color="blue" left> mdi-pencil-outline </v-icon>
                                    Editar exámenes</v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="false" @click="cambiarEstadoImpresion(item)">
                                <v-list-item-title class="black--text">
                                    <v-icon color="black" left> mdi-printer-check </v-icon>
                                    Marcar como Impreso</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="eliminar(item)" color="red" v-if="verificarPermiso(item) && puedeEliminar
                                ">
                                <v-list-item-title class="red--text">
                                    <v-icon color="red" left>mdi-trash-can-outline</v-icon>
                                    Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
                <template slot="no-data">
                    <v-btn @click="searchOrdenes()" color="primary">Volver a cargar</v-btn>
                </template> </v-data-table><v-row>
                <v-col cols="auto">
                    <v-select v-model="pageSize" :items="pageSizes" style="width: 8rem !important" label="Items por pagina"
                        @change="handlePageSizeChange"></v-select>
                </v-col>
                <v-col cols="12" sm="9">
                    <v-pagination v-model="page" :length="totalPages" total-visible="7" next-icon="mdi-menu-right"
                        prev-icon="mdi-menu-left" @input="handlePageChange"></v-pagination>
                </v-col>
            </v-row>
        </v-card-text>
        <v-card-actions> </v-card-actions>
        <modal-editar-examenes :return.sync="realizoCambios" :searchParam="searchParam"
            :showModal.sync="showModalEditarExamenes" />
        <dialog-tipo-reporte :parametro="idOrdenSelected" :lista="areas" :showDialog.sync="reportByArea" />
        <dialog-custom-reports :parametro="idOrdenSelected" :lista="customViews" :showDialog.sync="reportByCustomView" />
        <form-persona-recogio :showModal.sync="showFormPersonaRecoge" :ordenId="idOrdenSelected" />
        <LabForm ref="LabFormRef"></LabForm>
        <PDFDialog ref="pdfDialog"></PDFDialog>
    </v-card>
</template>

<script>
import ModalEditarExamenes from "./ModalEditarExamenes.vue";
import DialogTipoReporte from "./DialogTipoReporte.vue";
import DialogCustomReports from "./DialogCustomReports";
import FormPersonaRecogio from "./FormPersonaRecogio";
import LabForm from "./components/Form";
export default {
    components: {
        ModalEditarExamenes,
        DialogTipoReporte,
        DialogCustomReports,
        FormPersonaRecogio,
        LabForm,
    },
    data: () => ({
        showModalEditarExamenes: false,
        showFormPersonaRecoge: false,
        realizoCambios: false,
        reportByArea: false,
        reportByCustomView: false,
        isSearch: false,
        areas: [],
        entriesAreas: new Array(),
        customViews: [],
        searchParam: null,
        idOrdenSelected: null,
        loading: false,
        pageSizes: [3, 6, 9, 12, 15],
        items: [],
        diagnosticSelected: "",
        headers: [],
        tiposBusquedasOrd: [
            { id: "ApellidosNombres", value: "Apell. y Nomb." },
            { id: "NroHistoriaClinica", value: "N° Historia Clinica" },
            { id: "NroDocumento", value: "Doc. Identidad" },
            { id: "IdOrdenLaboratorio", value: "N° Orden Laboratorio" },
        ],
        estadosBusquedasOrd: [
            { id: "Todos", value: "Todos" },
            { id: "Ingresado", value: "Ingresados" },
            { id: "Procesando", value: "Procesando" },
            { id: "Completado", value: "Completados" },
            { id: "Incompleto", value: "Incompletos" },
        ],
        search: {
            page: 1,
            totalPages: 0,
            pageSize: 9,
            tipo: "ApellidosNombres",
            parametro: "",
            estado: "Todos",
            area_id: null,
        },
    }),
    watch: {
        realizoCambios(val) {
            if (val === true) {
                this.searchOrdenes();
            }
        },
        displayEvent(val) {
            if (val != null) {
                if (val.key === "OrdenesPendientes") {
                    this.estadoBusSelecOrd = "Incompleto";
                    this.searchOrdenes();
                }
            }
        },
    },
    computed: {
        puedeImprimir() {
            return this.$canPermissions("LAB-ORDEN-IMPRIMIBLE");
        },
        puedeEditar() {
            return this.can('OrdenesPatologia', 'Modificar');
        },
        puedeEliminar() {
            return this.can('OrdenesPatologia', 'Eliminar');
        },
        ordenes: {
            get() {
                return this.items;
            },
            set(val) {
                this.items = val;
            },
        },
        displayEvent: {
            get() {
                return this.$store.getters.GET_DISPATCH_EVENT;
            },
            set(val) {
                this.$store.commit("SET_DISPATCH_EVENT", val);
            },
        },
        page: {
            get() {
                return this.search.page;
            },
            set(val) {
                this.search.page = val;
            },
        },
        totalPages: {
            get() {
                return this.search.totalPages;
            },
            set(val) {
                this.search.totalPages = val;
            },
        },
        pageSize: {
            get() {
                return this.search.pageSize;
            },
            set(val) {
                this.search.pageSize = val;
            },
        },
    },
    created() {
        this.$store.dispatch("is", "LA");
        Echo.private("laboratorio").listen(".ordenEvents", (e) => {
            if (this.search.parametro.length < 5) {
                this.echoAction(e);
            }
        });
        this.getAreas();
    },
    mounted() {
        this.headers = [
            { text: "N° Orden", width: "4rem", value: "IdOrdenLaboratorio" },
            { text: "Estados", value: "Estado", width: "5rem", sortable: false },
            { text: "N° Doc.", value: "NroDocumento", sortable: false },
            { text: "N° H.C.", value: "NroHistoriaClinica", sortable: false },
            { text: "Apell. y Nomb.", value: "ApellidosNombres", sortable: false },
            { text: "Sexo/Edad", value: "Sexo", sortable: false },
            { text: "Servicio", value: "DescripcionServicio", sortable: false },
            { text: "Areas", value: "areas", sortable: false },
            //{ text: "Medic. Tratan.", value: "DescripcionMedicoTratante", sortable: false },
            { text: "Fecha", value: "FechaCreacion", sortable: false },
            { text: "Acciones", value: "actions", sortable: false },
        ];
        this.loadParameters();
        this.searchOrdenes();
        this.loadImcompleteItems();
    },
    beforeDestroy() {
        // using "removeListener" here, but this should be whatever $socket provides
        // for removing listeners
        //Echo.disconnect();
        Echo.leave("laboratorio");
    },
    methods: {
        initialForm() {
            this.page = 1;
            this.totalPages = 0;
            this.items = [];
        },
        async getAreas() {
            await axios
                .post(`/api/laboratorio/areas/listar-select`)
                .then(({ data }) => {
                    if (data.status == 200) {
                        this.entriesAreas = data.resultado;
                    }
                });
        },
        handlePageChange(value) {
            this.page = value;
            if (!this.isSearch) {
                this.searchOrdenes();
            } else {
                this.searchOrdenes();
            }
        },
        handlePageSizeChange(size) {
            this.pageSize = size;
            this.page = 1;
            if (!this.isSearch) {
                this.searchOrdenes();
            } else {
                this.searchOrdenes();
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
        isEmergencia({ tipo_servicio }) {
            if (tipo_servicio != null) {
                switch (tipo_servicio.IdTipoServicio) {
                    case 2:
                        return true;
                        break;
                    case 4:
                        return true;
                        break;
                    default:
                        return false;
                        break;
                }
            } else {
                return false;
            }
        },
        getColor({ Estado }) {
            switch (Estado) {
                case "Ingresado":
                    return "blue";
                    break;
                case "Procesando":
                    return "amber";
                    break;
                case "Completado":
                    return "green accent-3";
                    break;
                default:
                    return "amber";
                    break;
            }
        },
        getColorImpresion({ EstadoImpresion }) {
            switch (EstadoImpresion) {
                case "Impreso":
                    return "";
                    break;
                case "No Impreso":
                    return "red";
                    break;
                default:
                    return "red";
                    break;
            }
        },
        ingresarResultados(item) {
            this.$router.push({
                name: "laboratorio.orden.resultados",
                params: {
                    IdOrdenLaboratorio: item.IdOrdenLaboratorio,
                },
            });
        },
        loadImcompleteItems() {
            axios
                .post(`/api/laboratorio/orden/incomplete-list`)
                .then(({ data }) => {
                    if (data.message == "OK") {
                        let _cant = data.ordenes;
                        if (_cant > 0) {
                            this.$store.dispatch("ADD_NOTIFICATION", {
                                key: "OrdenesPendientes",
                                class: "ordenes-pendientes text--white",
                                message: `${_cant} ordenes sin completar en los últimos 7 días`,
                            });
                        }
                    }
                })
                .catch((error) => { });
        },
        searchOrdenes() {
            this.loading = true;
            this.isSearch = true;
            axios
                .post(`/api/laboratorio/orden/buscar`, this.search)
                .then(({ data }) => {
                    if (data.message == "OK") {
                        this.items = data.ordenes.data;
                        this.totalPages = Number(data.ordenes.last_page);
                        this.asignParameters(this.search);
                    } else {
                        this.swalMessage(data.message);
                    }
                    this.loading = false;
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
        eliminar(orden) {
            Swal.fire({
                title: "Estas seguro?",
                text: "Esta acción no se podrá revertir!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Si, borrar!",
                cancelButtonText: "Cancelar",
            }).then((result) => {
                if (result.isConfirmed) {
                    this.loading = true;
                    //Empleado
                    let id = this.$store.getters.GET_USER_ID;
                    this.$store.dispatch("STORE_LOG", {
                        accion: "click-eliminar-orden",
                        tabla: "OrdenesLaboratorio",
                        id_referencia: orden.IdOrdenLaboratorio,
                        detalle: {
                            FechaHoraEvento: Moment().format("Y-M-D HH:mm:ss"),
                            detalles: orden,
                        },
                        id_empleado: id,
                    });
                    axios
                        .post(`/api/laboratorio/orden/eliminar`, {
                            IdOrdenLaboratorio: orden.IdOrdenLaboratorio,
                            IdEmpleado: id,
                        })
                        .then(({ data }) => {
                            if (data.message == "OK") {
                                this.searchOrdenes();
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
                        })
                        .finally(() => {
                            this.loading = false;
                        });
                }
            });
        },
        cambiarEstadoImpresion({ IdOrdenLaboratorio, EstadoImpresion }) {
            this.loading = true;
            //Empleado
            let id = this.$store.getters.GET_USER_ID;
            axios
                .post(`/api/laboratorio/orden/estado/impreso`, {
                    IdOrdenLaboratorio: IdOrdenLaboratorio,
                    IdEmpleado: id,
                })
                .then(({ data }) => {
                    if (data.message == "OK") {
                        this.searchOrdenes();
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
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        limpiar() {
            this.isSearch = false;
            this.search.parametro = "";
            this.search.tipo = "ApellidosNombres";
            this.page = 1;
            this.search.estado = "Todos";
            this.search.area_id = null;
            this.searchOrdenes();
        },
        editarExamenes({ IdOrdenLaboratorio, EstadoImpresion }) {
            if (EstadoImpresion === "Impreso") {
                if (!this.cargos("Respons.Laboratorio")) {
                    Toast.fire({
                        icon: "warning",
                        title: "No tienes autorización para editar examenes impresos",
                    });
                    return true;
                }
            }
            this.searchParam = IdOrdenLaboratorio;
            this.showModalEditarExamenes = true;
            this.realizoCambios = false;
        },
        verReporte(item) {
            let url = `/laboratorio/orden/resultado/exportar/${item.IdOrdenLaboratorio}?onlyview=1`;
            this.$refs.pdfDialog.openForm(url);
        },
        downloadInformePaciente(item) {
            this.showFormPersonaRecoge = true;
            this.idOrdenSelected = item.IdOrdenLaboratorio;
            /*
            window.open(
              `/laboratorio/orden/resultado/exportar/${item.IdOrdenLaboratorio}`,
              "_blank"
            );if (item.Estado === "Completado") {
              this.cambiarEstadoImpresion(item);
            }*/
        },
        displayReportByArea({ areas, IdOrdenLaboratorio }) {
            this.areas = this.depurarAreas(areas);
            this.idOrdenSelected = IdOrdenLaboratorio;
            this.reportByArea = true;
        },
        displayReportByCustomViews({ customviews, IdOrdenLaboratorio }) {
            this.customViews = customviews;
            this.idOrdenSelected = IdOrdenLaboratorio;
            this.reportByCustomView = true;
        },
        depurarAreas(areas) {
            let set = new Set(areas.map(JSON.stringify));
            return Array.from(set).map(JSON.parse);
        },
        echoAction({ action, orden, message }) {
            let foundIndex = null;
            if (this.search.area_id != null) {
                foundIndex = orden.areas.findIndex(
                    (x) => x.IdAreaLaboratorio == this.search.area_id
                );
                if (foundIndex < 0) {
                    return false;
                }
            }
            message = message.toUpperCase();
            switch (action) {
                case "Registrar":
                    Toastr.info(message);
                    this.ordenes.unshift(orden);
                    this.ordenes.splice(-1, 1);
                    break;
                case "Resultado":
                    Toastr.warning(message);
                    this.ordenUpdate(orden);
                    break;
                case "ActualizoImpresion":
                    Toastr.warning(message);
                    this.ordenUpdate(orden);
                    break;
                case "Completo":
                    this.ordenUpdate(orden);
                    Toastr.success(message);
                    break;
                case "EditarExamenes":
                    Swal.fire({
                        title: "Mensaje informativo",
                        text: message + " ¿Desea revisar la orden?",
                        icon: "info",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Si",
                        cancelButtonText: "Ignorar",
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.$router.push({
                                name: "laboratorio.orden.resultados",
                                params: {
                                    IdOrdenLaboratorio: orden.IdOrdenLaboratorio,
                                    Paciente: orden.ApellidosNombres,
                                },
                            });
                        }
                    });
                    //Toastr.error(message);
                    break;
                case "Eliminar":
                    Toastr.error(message);
                    foundIndex = this.ordenes.findIndex(
                        (x) => x.IdOrdenLaboratorio === orden.IdOrdenLaboratorio
                    );
                    if (foundIndex >= 0) {
                        this.ordenes.splice(foundIndex, 1);
                    }
                    break;

                default:
                    break;
            }
        },
        ordenUpdate(orden) {
            let foundIndex = null;
            let _items = [];
            foundIndex = this.ordenes.findIndex(
                (x) => x.IdOrdenLaboratorio === orden.IdOrdenLaboratorio
            );
            if (foundIndex >= 0) {
                this.ordenes.forEach((element) => {
                    if (element.IdOrdenLaboratorio === orden.IdOrdenLaboratorio) {
                        _items.push(orden);
                    } else {
                        _items.push(element);
                    }
                });
                this.ordenes = _items;
            }
        },
        verificarPermiso(item) {
            let _estado = false;
            if (item.Estado != "Completado") {
                _estado = true;
            } else {
                _estado = false;
            }
            if (this.cargos("Respons.Laboratorio")) {
                _estado = true;
            }
            /*let id = this.$store.getters.GET_USER_ID;
            if (id === 738 || id === 4076) {
              _estado = true;
            }*/
            return _estado;
        },

        isInteger(value) {
            return /^\d+$/.test(value);
        },
        loadParameters() {
            let query = Object.assign({}, this.$route.query);
            //this.search.inner_assign(query)
            let tempKey = {};
            Object.keys(this.search).forEach((key, index) => {
                if (key in query) {
                    this.search[key] = this.isInteger(query[key])
                        ? Number(query[key])
                        : query[key];
                } else {
                    tempKey[key] = this.search[key];
                }
            });
            if (Object.keys(tempKey).length > 0) {
                Object.assign(query, tempKey);
                this.$router.replace({ query }).catch((error) => {
                    console.log("load");
                });
            }
        },
        asignParameters(item) {
            let query = Object.assign({}, this.$route.query);
            Object.assign(query, item);
            this.$router.replace({ query }).catch((error) => {
                console.log("asign");
            });
        },
    },
};
</script>

<style scoped>
/* This is for documentation purposes and will not be needed in your application */
.v-btn--example {
    bottom: 0;
    position: absolute;
    margin: 25px 25px 25px 25px;
}
</style>
