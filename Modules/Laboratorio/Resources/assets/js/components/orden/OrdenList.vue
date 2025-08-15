<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
            <b>{{ title }}</b>
            <v-btn v-if="$can('OrdenesPatologia', 'A')" small icon color="primary" class="ml-1" @click="$emit('click:crud')">
                <v-icon>mdi-plus</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
        <v-card-text>
            <v-row dense>
                <!-- Campo combinado para búsqueda -->
                <v-col cols="12" sm="6" md="5" lg="4">
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Buscar"
                        v-model="form.BuscarTexto"
                        hide-details
                        @keyup.enter="getData"
                        class="input-prepend"
                    >
                        <template #prepend>
                            <div style="width: 150px;">
                                <v-select dense outlined
                                    :items="filtros"
                                    label="Filtro"
                                    v-model="form.BuscarPor"
                                    hide-details
                                ></v-select>
                            </div>
                        </template>
                    </v-text-field>
                </v-col>
                
                <!-- Área -->
                <v-col cols="12" sm="6" md="4" lg="2">
                    <v-select label="Área" 
                              :items="meta['areas']" 
                              v-model="form.IdArea" 
                              hide-details dense outlined clearable
                              @change="getData" 
                              @keydown.enter="getData" />
                </v-col>
                
                <!-- Fecha Inicio -->
                <v-col cols="12" sm="4" md="3">
                    <v-text-field label="Fecha Inicio" 
                                  type="date" 
                                  v-model="form.fechaInicio" 
                                  hide-details dense outlined clearable
                                  @change="getData" 
                                  @keydown.enter="getData" />
                </v-col>
                
                <!-- Fecha Final -->
                <v-col cols="12" sm="4" md="3">
                    <v-text-field label="Fecha Final" 
                                  type="date" 
                                  v-model="form.fechaFin" 
                                  hide-details dense outlined clearable
                                  @change="getData" 
                                  @keydown.enter="getData" />
                </v-col>
                <!-- Estados -->
                <v-col cols="12" sm="4" md="3" lg="2">
                    <v-select label="Estados" 
                              :items="estados" 
                              v-model="form.Estado" 
                              hide-details dense outlined clearable
                              @change="getData" 
                              @keydown.enter="getData" />
                </v-col>
                <!-- N° Orden Médica -->
                <v-col cols="10" sm="4" md="3" lg="2">
                    <v-text-field label="N° Orden Médica" 
                                  v-model="form.IdReceta" 
                                  hide-details dense outlined clearable
                                  v-mask="'################'"
                                  @change="getData" 
                                  @keydown.enter="getData" />
                </v-col>
                
                <!-- Referencia -->
                <!-- <v-col cols="12" sm="5" md="3">
                    <v-text-field label="Referencia" 
                                  v-model="form.CodigoReferencia" 
                                  hide-details dense outlined clearable
                                  @change="getData" 
                                  @keydown.enter="getData" />
                </v-col>
                 -->
                <!-- Botones de Acción -->
                <v-col cols="auto" class="d-flex align-center">
                    <v-btn class="primary" fab small @click="getData">
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn>
                    <!-- <v-btn class="error ml-1" fab small @click="clearForm">
                        <v-icon>mdi-close</v-icon>
                    </v-btn> -->
                </v-col>
                <v-col cols="12">
                    <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch queryActions
                :filters="form">
                <template slot="IdOrdenLaboratorio" slot-scope="{ item }">
                    <v-chip label x-small outlined>{{ item.IdOrdenLaboratorio }}</v-chip>
                    <v-chip label x-small outlined
                        :color="item.GeneraPago && isNull(item.CodigoReferencia) ? 'error' : ''">
                        <v-icon v-if="item.GeneraPago && isNull(item.CodigoReferencia)"
                            title="NO TIENE PAGO EN CAJA" small>mdi-alert</v-icon>
                            <span v-if="item.CodigoReferencia != null">{{ item.CodigoReferencia }}</span>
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
                        <v-icon size="20" left>
                            {{ isMen ? 'mdi-face-man' : 'mdi-face-woman' }}
                        </v-icon>
                        <b>{{ item.Edad }}</b>
                    </v-chip>
                </template>
                <template #actions="{ item }">
                    <v-btn @click="ingresarResultados(item)" v-if="puedeEditar" 
                            icon color="info" title="Ingresar resultados">
                        <v-icon>mdi-arrow-right-drop-circle</v-icon>
                    </v-btn>
                    <v-menu bottom offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small v-bind="attrs" v-on="on" :loading="form.busy">
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
                            <!-- <v-list-item @click="ingresarResultados(item)" v-if="puedeEditar">
                                <v-list-item-title class="blue-grey--text">
                                    <v-icon color="blue-grey" left>
                                        mdi-beaker-plus-outline
                                    </v-icon>
                                    Ingresar Resultados</v-list-item-title>
                            </v-list-item> -->
                            <v-list-item @click="verReporte(item)">
                                <v-list-item-title class="cyan--text">
                                    <v-icon color="cyan" small left> mdi-file-eye </v-icon>
                                    Ver Reporte</v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="item.TipoReferencia == 'N° Boleta' && isNull(item.CodigoReferencia)"
                                @click="addPay(item)">
                                <v-list-item-title class="warning--text">
                                    <v-icon color="warning" small left> mdi-currency-usd </v-icon>
                                    Asociar Pago</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="displayReportByArea(item)">
                                <v-list-item-title class="pink--text">
                                    <v-icon color="pink" small left> mdi-file-cabinet </v-icon>
                                    Reporte por área</v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="item.CustomViews?.length > 0" @click="displayReportByCustomViews(item)">
                                <v-list-item-title class="indigo--text">
                                    <v-icon color="indigo" small left> mdi-file-compare </v-icon>
                                    Reporte por plantillas</v-list-item-title>
                            </v-list-item>
                            <v-list-item v-if="puedeEditar" @click="editarExamenes(item)">
                                <v-list-item-title class="success--text">
                                    <v-icon color="success" small left> mdi-pencil </v-icon>
                                    Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="downloadInformePaciente(item)" v-if="puedeImprimir">
                                <v-list-item-title class="primary--text">
                                    <v-icon color="primary" small left> mdi-printer </v-icon>
                                    Imprimir</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="eliminar(item)" color="red" v-if="verificarPermiso(item) && puedeEliminar">
                                <v-list-item-title class="red--text">
                                    <v-icon color="red" small left>mdi-delete</v-icon>
                                    Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
            </CDataTable>
                </v-col>
            </v-row>
        </v-card-text>
            
        <ModalEditarExamenes ref="editExamns" />
        <DialogTipoReporte :parametro="idOrdenSelected" :lista="areas" :showDialog.sync="reportByArea" />
        <DialogCustomReports :parametro="idOrdenSelected" :lista="customViews" :showDialog.sync="reportByCustomView" />
        <FormPersonaRecogio ref="personaRecoge" />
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
        title: "ÓRDENES DE LABORATORIO",
        icon: "mdi-clipboard-edit-outline",
        apiUrl: "/lab/orden",
        showModalEditarExamenes: false,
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
            // hc: null,
            BuscarPor: 'Cuenta', // Valor por defecto
            BuscarTexto: null,
            Estado: null,
            fechaInicio: moment().startOf('month').format('YYYY-MM-DD'),
            fechaFin: moment().format('YYYY-MM-DD'),
            seeMore: false,
            IdReceta: null,
            Cuenta: null,
            CodigoReferencia: null,
        }),
        filtros: [
            { text: 'N° Cuenta', value: 'Cuenta' },
            { text: 'N° Historia Clínica', value: 'hc' },
            { text: 'Apellidos y Nombres', value: 'ApellidosNombres' },
            // { text: 'N° Orden Médica', value: 'IdReceta' },
            // { text: 'Referencia', value: 'CodigoReferencia' },
        ],
        headers: [
            { text: "N° Orden Lab/Código", value: "IdOrdenLaboratorio", width: "4rem", align: 'center' },
            { text: "N° Orden Médica", value: "IdReceta", width: "6rem", align: 'center' },
            { text: "Estado", value: "Estado", width: "5rem", sortable: false, align: 'center' },
            { text: "N° Cuenta", value: "IdCuenta", width: "4rem", align: 'center' },
            { text: "N° Historia Clínica", value: "NroDocumento", sortable: false, align: 'center' },
            // { text: "N° Archivo", value: "NroHistoriaClinica", sortable: false },
            { text: "Paciente", value: "ApellidosNombres", sortable: false },
            { text: "Sexo/Edad", value: "Sexo", sortable: false, align: 'center' },
            { text: "Consultorio", value: "DescripcionServicio", sortable: false, align: 'center' },
            { text: "Áreas", value: "Areas", sortable: false, align: 'center' },
            //{ text: "Medic. Tratan.", value: "DescripcionMedicoTratante", sortable: false },
            { text: "Fecha Registro", value: "FechaCreacion", sortable: false, align: 'center' },
            { text: "Acciones", value: "actions", sortable: false, align: 'center' },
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
            let url = `${this.apiUrl}/export/${item.IdOrdenLaboratorio}?onlyview=1`;
            this.$refs.pdfDialog.openForm(url);
        },
        downloadInformePaciente(item) {
            this.$refs.personaRecoge.openForm(item.IdOrdenLaboratorio);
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
            if (EstadoImpresion === "Impreso" && !this.cargos("Respons.Laboratorio")) {
                this.$toast2("warning", "No tienes autorización para editar examenes impresos");
                return true;
            }
            this.$refs.editExamns.openForm(IdOrdenLaboratorio);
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
        async eliminar(orden) {
            let result = await Swal.fire({
                title: "Estas seguro?",
                text: "Esta acción no se podrá revertir!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Si, borrar!",
                cancelButtonText: "Cancelar",
            });
            if (!result.isConfirmed) return;
            try {
                this.loading = true;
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
                let { data } = await this.form.delete(`${this.apiUrl}/${orden.IdOrdenLaboratorio}`);
            } catch (error) {
                this.$toast2("error", error);
            } finally {
                this.loading = false;
            }
        },
        echoAction({ action, orden, message, userId }) {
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
                    if (this.$refs.dataTable?.records.length > this.$refs.dataTable?.pagination.per_page) {
                        this.$refs.dataTable?.records.pop();
                    }
                    // this.$refs.dataTable?.records.splice(-1, 1);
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
                    let id = this.$store.getters.GET_USER_ID;
                    // if (userId == id) break;
                    Swal.fire({
                        title: "Mensaje informativo",
                        text: message + " ¿Desea revisar la orden?",
                        icon: "info",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Si",
                        cancelButtonText: "Ignorar",
                    }).then(({ isConfirmed }) => {
                        if (!isConfirmed) return;
                        let params = new Object();
                        params.name = "laboratorio.orden.resultados";
                        params.params = { IdOrden: orden.IdOrdenLaboratorio };
                        this.$router.push(params);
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
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>
