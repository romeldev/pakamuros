<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter v-model="form.seeMore" :iconTag="icon" :textTag="title" @click:search="getData()"
                @click:clean="clearForm()" filter clearable :crud="$can('OrdenesPatologia', 'A')"
                @click:create="$emit('click:crud')">
                <template #body.append>
                    <v-col cols="12" md="2">
                        <PacienteField v-model="form.hc" @keydown:enter="getData()" @change="getData()" clearable>
                        </PacienteField>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Apellidos y Nombres" v-model="form.ApellidosNombres" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-select label="Área" :items="meta['areas']" v-model="form.IdArea" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-select>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-select label="Estados" :items="estados" v-model="form.Estado" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-select>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Inicio" type="date" v-model="form.fechaInicio" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Final" type="date" v-model="form.fechaFin" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="N°Orden Med." v-model="form.IdReceta" hide-details dense outlined clearable
                            v-mask="'################'" @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="N°Cuenta" v-model="form.Cuenta" hide-details dense outlined clearable
                            v-mask="'################'" @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Referencia" v-model="form.CodigoReferencia" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch queryActions
                :filters="form">
                <template slot="IdOrdenLaboratorio" slot-scope="{ item }">
                    <v-chip label x-small outlined>{{ item.IdOrdenLaboratorio }}</v-chip>
                    <v-chip label x-small outlined
                        :color="item.GeneraPago && isNull(item.CodigoReferencia) ? 'error' : ''">
                        <v-icon left v-if="item.GeneraPago && isNull(item.CodigoReferencia)"
                            title="NO TIENE PAGO EN CAJA">mdi-alert</v-icon>
                        {{ item.CodigoReferencia }}
                    </v-chip>
                </template>
                <template slot="ApellidosNombres" slot-scope="{ item }">
                    {{ item.ApellidosNombres | capitalize }}
                </template>
                <template #FechaCreacion="{ item }">
                    {{ $moment(item.FechaCreacion, "YYYY-MM-DD HH:mm").format("DD-MM-YYYY HH:mm") }}
                </template>
                <template #Estado="{ item }">
                    <v-chip :color="item.EstadoColor" label x-small>{{ item.Estado }}</v-chip>
                    <v-chip v-if='item.NumeroImpresion' :color="item.EstadoColorImpresion" label x-small outlined>
                        {{ item.NumeroImpresion }}
                    </v-chip>
                </template>
                <template #Areas="{ item }">
                    <ul class="p-0 m-0">
                        <li v-for="(area, i) in item.Areas" :key="i" class="p-0 m-0 font-weight-bold">
                            <span style="font-size: 0.6rem" class="py-0 my-0">{{ area.Nombre }}</span>
                        </li>
                    </ul>
                </template>
                <template #DescripcionServicio="{ item }">
                    <v-chip class="ma-2 py-0 my-0 font-weight-bold" label outlined x-small
                        v-text="item.DescripcionServicio">
                    </v-chip><br />
                    <v-chip class="ma-2 py-0 my-0" v-if="item.TipoServicio != null" label x-small
                        :color="item.TipoServicio.Color">
                        <b>{{ item.TipoServicio?.Descripcion }}</b>
                    </v-chip>
                </template>
                <template #Sexo="{ item }">
                    <v-chip class="ma-2 py-0 my-0" label small outlined :set="isMen = (item.Sexo != 'Femenino')"
                        :color="isMen ? 'primary' : 'error'">
                        <v-icon left>
                            {{ isMen ? 'mdi-face-man' : 'mdi-face-woman' }}
                        </v-icon>
                        <b>{{ item.Edad }}</b>
                    </v-chip>
                </template>
                <template #actions="{ item }">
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
                            <v-list-item v-if="item.TipoReferencia == 'N° Boleta' && isNull(item.CodigoReferencia)"
                                @click="addPay(item)">
                                <v-list-item-title class="warning--text">
                                    <v-icon color="warning" left> mdi-currency-usd </v-icon>
                                    Asociar Pago</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="downloadInformePaciente(item)" v-if="puedeImprimir">
                                <v-list-item-title class="red--text">
                                    <v-icon color="red" left> mdi-file-document </v-icon>
                                    Reporte Imprimible</v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="item.CustomViews?.length > 0" @click="displayReportByCustomViews(item)">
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
                            <v-list-item @click="eliminar(item)" color="red" v-if="verificarPermiso(item) && puedeEliminar
                ">
                                <v-list-item-title class="red--text">
                                    <v-icon color="red" left>mdi-trash-can-outline</v-icon>
                                    Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
            </CDataTable>
        </v-card-text>
        <ModalEditarExamenes :return.sync="realizoCambios" :searchParam="searchParam"
            :showModal.sync="showModalEditarExamenes" />
        <DialogTipoReporte :parametro="idOrdenSelected" :lista="areas" :showDialog.sync="reportByArea" />
        <DialogCustomReports :parametro="idOrdenSelected" :lista="customViews" :showDialog.sync="reportByCustomView" />
        <FormPersonaRecogio :showModal.sync="showFormPersonaRecoge" :ordenId="idOrdenSelected" />
        <PDFDialog ref="pdfDialog"></PDFDialog>
        <ModalAsociarPago ref="asociarPago" />
    </v-card>
</template>

<script>
import ModalEditarExamenes from "./ModalEditarExamenes.vue";
import DialogTipoReporte from "./DialogTipoReporte.vue";
import DialogCustomReports from "./DialogCustomReports";
import FormPersonaRecogio from "./FormPersonaRecogio";
import ModalAsociarPago from "./ModalAsociarPago";
import moment from 'moment';
import { mapState, mapActions } from "vuex";
export default {
    components: {
        ModalEditarExamenes,
        DialogTipoReporte,
        DialogCustomReports,
        FormPersonaRecogio,
        ModalAsociarPago,
    },
    data: () => ({
        title: "ORDENES-LAB",
        icon: "gif-jeringuilla",
        apiUrl: "/lab/orden",
        showModalEditarExamenes: false,
        showFormPersonaRecoge: false,
        reportByCustomView: false,
        realizoCambios: false,
        searchParam: null,
        idOrdenSelected: null,
        reportByArea: false,
        customViews: [],
        areas: [],
        meta: [],
        estados: [
            { text: "Ingresado", value: "Ingresado" },
            { text: "Procesando", value: "Procesando" },
            { text: "Completado", value: "Completado" },
        ],
        form: new Form({
            hc: null,
            ApellidosNombres: null,
            Estado: null,
            fechaInicio: moment().startOf('month').format('YYYY-MM-DD'),
            fechaFin: moment().format('YYYY-MM-DD'),
            seeMore: false,
            IdReceta: null,
            Cuenta: null,
            CodigoReferencia: null,
        }),
        headers: [
            { text: "N°Orden/ Codigo", value: "IdOrdenLaboratorio", width: "4rem" },
            { text: "N°Orden Med.", value: "IdReceta", width: "4rem" },
            { text: "Estados", value: "Estado", width: "5rem", sortable: false },
            { text: "N°Cuenta", value: "IdCuenta", width: "4rem" },
            { text: "N°HC", value: "NroDocumento", sortable: false },
            { text: "N°Archivo", value: "NroHistoriaClinica", sortable: false },
            { text: "Paciente", value: "ApellidosNombres", sortable: false },
            { text: "Sexo/Edad", value: "Sexo", sortable: false },
            { text: "Servicio", value: "DescripcionServicio", sortable: false },
            { text: "Areas", value: "Areas", sortable: false },
            //{ text: "Medic. Tratan.", value: "DescripcionMedicoTratante", sortable: false },
            { text: "Fecha", value: "FechaCreacion", sortable: false },
            { text: "Acciones", value: "actions", sortable: false },
        ],
    }),
    computed: {
        ...mapState({
            almacenes: state => state.farmacia.maestras.meta.almacenes || [],
            financiamientos: state => state.farmacia.maestras.meta.financiamientos || [],
        }),
        puedeImprimir() {
            return this.$canPermissions("LAB-ORDEN-IMPRIMIBLE");
        },
        puedeEditar() {
            return this.can('OrdenesPatologia', 'Modificar');
        },
        puedeEliminar() {
            return this.can('OrdenesPatologia', 'Eliminar');
        },
    },
    created() {
        this.geMeta();
        this.connectSocket();
    },
    beforeDestroy() {
        Echo.leave("laboratorio");
    },
    methods: {
        connectSocket() {
            Echo.private("laboratorio").listen(".ordenEvents", (e) => {
                this.echoAction(e);
            });
        },
        clearPaciente() {
            this.form.hc = null;
        },
        clearForm() {
            this.form.reset();
            this.$refs.dataTable.clearFilters();
            this.getData();
        },
        async geMeta() {
            let { FETCH } = providers;
            let fallback = (error) => { this.toast2("error", error) }
            let { data } = await FETCH['COMMON_V2']('/laboratorio/common', 'getMetaOrden', fallback);
            this.meta = data;
        },
        handlePaciente(data) {
            this.form.hc = data.NroHistoriaClinica;
        },
        getData(reset = true) {
            this.$nextTick(() => {
                this.$refs.dataTable.getRecords(reset)
            });
        },
        ingresarResultados(item) {
            if (item.TipoReferencia == 'N° Boleta' && this.isNull(item.CodigoReferencia)) {
                this.$refs.asociarPago.openModal(item);
                return;
            }
            this.$router.push({
                name: "laboratorio.orden.resultados",
                params: { IdOrden: item.IdOrdenLaboratorio, },
            });
        },
        verReporte(item) {
            let url = `/laboratorio/orden/resultado/exportar/${item.IdOrdenLaboratorio}?onlyview=1`;
            this.$refs.pdfDialog.openForm(url);
        },
        downloadInformePaciente(item) {
            this.showFormPersonaRecoge = true;
            this.idOrdenSelected = item.IdOrdenLaboratorio;
        },
        displayReportByCustomViews({ CustomViews, IdOrdenLaboratorio }) {
            this.customViews = CustomViews;
            this.idOrdenSelected = IdOrdenLaboratorio;
            this.reportByCustomView = true;
        },
        displayReportByArea({ Areas, IdOrdenLaboratorio }) {
            this.areas = Areas;
            this.idOrdenSelected = IdOrdenLaboratorio;
            this.reportByArea = true;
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
            return _estado;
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
        echoAction({ action, orden, message }) {
            if (!this.matchFilter(orden)) return;
            let foundIndex = null;
            let customToast = Toastr;
            customToast.options = {
                closeButton: true,
                timeOut: 8000,
                preventDuplicates: false,
                preventOpenDuplicates: false,
                positionClass: "toast-top-right",
            };
            if (this.form.IdArea != null) {
                foundIndex = orden.Areas.findIndex(
                    (x) => x.IdAreaLaboratorio == this.form.IdArea
                );
                if (foundIndex < 0) {
                    return false;
                }
            }
            message = message.toUpperCase();
            switch (action) {
                case "Registrar":
                    customToast.info(message);
                    this.$refs.dataTable?.records.unshift(orden);
                    this.$refs.dataTable?.records.splice(-1, 1);
                    break;
                case "Resultado":
                    customToast.warning(message);
                    this.ordenUpdate(orden);
                    break;
                case "ActualizoImpresion":
                    customToast.warning(message);
                    this.ordenUpdate(orden);
                    break;
                case "Completo":
                    this.ordenUpdate(orden);
                    customToast.success(message);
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
                    break;
                case "Eliminar":
                    customToast.error(message);
                    foundIndex = this.$refs.dataTable?.records.findIndex(
                        (x) => x.IdOrdenLaboratorio === orden.IdOrdenLaboratorio
                    );
                    if (foundIndex >= 0) {
                        this.$refs.dataTable?.records.splice(foundIndex, 1);
                    }
                    break;

                default:
                    break;
            }
        },
        ordenUpdate(orden) {
            let foundIndex = null;
            let _items = [];
            foundIndex = this.$refs.dataTable?.records.findIndex(
                (x) => x.IdOrdenLaboratorio === orden.IdOrdenLaboratorio
            );
            if (foundIndex >= 0) {
                this.$refs.dataTable?.records.forEach((element) => {
                    if (element.IdOrdenLaboratorio === orden.IdOrdenLaboratorio) {
                        _items.push(orden);
                    } else {
                        _items.push(element);
                    }
                });
                this.$refs.dataTable?.replaceRecords(_items);
            }
        },
        matchFilter(item) {
            let filter = this.form.data();
            let match = true;
            if (!this.isNull(filter.hc, true)) {
                match = match && item.NroHistoriaClinica == filter.hc;
            }
            if (!this.isNull(filter.ApellidosNombres, true)) {
                match = match && item.ApellidosNombres == filter.ApellidosNombres;
            }
            if (!this.isNull(filter.IdArea, true)) {
                match = match && item.Areas.some(x => x.IdAreaLaboratorio == filter.IdArea);
            }
            if (!this.isNull(filter.Estado, true)) {
                match = match && item.Estado == filter.Estado;
            }
            if (!this.isNull(filter.IdReceta, true)) {
                match = match && item.IdReceta == filter.IdReceta;
            }
            return match;
        },
        addPay(item) {
            this.$refs.asociarPago.openModal(item);
        }
    },
};
</script>
<style scoped>
.fix-check-lbl>>>label {
    margin-bottom: 0px !important;
}
</style>
