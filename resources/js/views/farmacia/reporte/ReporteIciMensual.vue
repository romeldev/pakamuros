<template>
    <div class="container">
        <v-row>
            <v-col cols="12" class="pb-0">
                <h4>Reporte: ICI/IDI Mensual</h4>
                <hr class="mb-1 pb-1">

                <v-row>
                    <v-col md="10" cols="12" class="mb-0">
                        <v-select
                            dense
                            outlined
                            v-model="comboPeriodoSeleccion"
                            :items="comboPeriodoOpciones"
                            label="Seleccione período de análisis"
                        ></v-select>
                    </v-col>

                    <v-col md="2" cols="12">
                        <v-btn color="primary" block :loading="loading" @click="buscarPorPeriodo">BUSCAR</v-btn>
                    </v-col>
                </v-row>

                <v-row class="mt-0 pt-0">
                    <v-col cols="12">
                        <v-btn color="primary" v-if="this.listado.length > 0" @click="excel_all(comboPeriodoSeleccion)">Descargar todo en Excel</v-btn>
                    </v-col>
                </v-row>



                <v-row v-if="mostrarTabla">
                    <v-col cols="12">
                        <v-data-table
                            dense
                            :headers="cabecera"
                            :items="listado"
                            :items-per-page="10"
                        >
                            <template v-slot:item.estado="{ item }">
                                <v-chip small :color="item.estado=='POR REVISIÓN'?'warning':'success'">{{
                                        item.estado
                                    }}
                                </v-chip>
                            </template>

                            <template v-slot:item.actions="{ item }">
                                <v-menu bottom offset-y>
                                    <template v-slot:activator="{ on, attrs }">
                                        <v-btn class="ma-2" v-bind="attrs" v-on="on" color="primary" small>
                                            Acciones
                                            <v-icon right dark> mdi-arrow-down-drop-circle-outline</v-icon>
                                        </v-btn
                                        >
                                    </template>
                                    <v-list>
                                        <v-list-item
                                            @click="excel(comboPeriodoSeleccion, item.codigo_pre, item.tipsum)">
                                            <v-list-item-title class="blue--text">
                                                <v-icon color="blue" left dark> mdi-file-excel</v-icon>
                                                Excel
                                            </v-list-item-title>
                                        </v-list-item>

                                        <v-list-item @click="pdf(comboPeriodoSeleccion, item.codigo_pre, item.tipsum)"
                                                     color="red">
                                            <v-list-item-title class="red--text">
                                                <v-icon color="red" left dark>mdi-file-pdf</v-icon>
                                                Valorizado PDF (A4)
                                            </v-list-item-title>
                                        </v-list-item>

                                        <v-list-item
                                            @click="aprobacion(comboPeriodoSeleccion, item.codigo_pre, item.tipsum)"
                                            v-if="item.estado==='POR REVISIÓN' && responsableFarmacia"
                                        >
                                            <v-list-item-title class="blue-grey--text">
                                                <v-icon color="blue-grey" left dark> mdi-check</v-icon>
                                                Visto bueno (Jefe de farmacia)
                                            </v-list-item-title
                                            >
                                        </v-list-item>
                                    </v-list>
                                </v-menu>
                            </template>
                        </v-data-table>

                    </v-col>
                </v-row>
            </v-col>
        </v-row>

        <v-row>
            <v-col cols="12" class="pb-0">
                <div class="alert alert-info pb-0">
                    <ul>
                        <li>
                            Valorizado PDF en estado experimental, aún se está trabajando en formatos de donaciones e
                            IDI mensual.
                        </li>
                        <li>
                            El reporte se genera de manera automática el primer día de cada mes a las 12:00 AM
                            (00:00 hrs).
                        </li>
                        <li><strong>PROCESO DESDE GENERACIÓN HASTA ENVÍO A DISA JAÉN</strong></li>
                        <ol>
                            <li>Área de farmacia descarga archivo mensual en formato Excel, verifica información
                                y revisa inconsistencias.
                            </li>
                            <li>A través de un documento el área de farmacia informa a UEI sobre las
                                correcciones a nivel reporte a realizar si es que las hubiera, o el visto bueno
                                sobre la información generada.
                            </li>
                            <li>UEI realiza las correcciones en base al documento, migra la información a
                                SISMED, ejecuta el control de calidad e informa a farmacia.
                            </li>
                            <li>Farmacia autoriza al responsable para enviar la información a DISA Jaén, y este
                                realiza el envío.
                            </li>
                        </ol>
                        <li>
                            La información una vez migrada puede ser consultada en SISMED.
                        </li>
                        <li>
                            Información generada desde esta opción desde mayo - 2021.
                        </li>
                    </ul>

                </div>
            </v-col>
        </v-row>
        <modal-autorizar-ixi-mensual
            :showModal.sync="mostrarModalAutorizar"
            :periodo="comboPeriodoSeleccion"
            :codigo="codigoSeleccion"
            :tipsum="tipsumSeleccion"
        ></modal-autorizar-ixi-mensual>
    </div>
</template>

<script>
import ModalAutorizarIxiMensual from "./ModalAutorizarIxiMensual"
import store from "../../../config/store";

export default {
    name: "ReporteICIMensual",
    components: {
        ModalAutorizarIxiMensual
    },
    data: () => ({
        loading: false,
        cajas: null,
        reportes: null,
        parametros: {
            fecha: new Date().toISOString().substr(0, 10),
        },
        errors: null,

        // Combo (Periodo)
        comboPeriodoOpciones: [],
        comboPeriodoSeleccion: null,

        // Datatable
        listado: [],
        cabecera: [],

        // Modal autorizar
        mostrarModalAutorizar: false,
        periodoSeleccion: '',
        codigoSeleccion: '',
        tipsumSeleccion: ''


    }),
    watch: {
        mostrarModalAutorizar: function (val) {
            if (!val) {
                this.buscarPorPeriodo();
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

            responsableFarmacia() {
                const cargos = this.$store.getters.GET_CARGOS;
                cargos.indexOf("Responsable de Farmacia");
                return cargos.indexOf("Responsable de Farmacia")>=0;
            },

            mostrarTabla() {
                if(this.comboPeriodoSeleccion != undefined)
                {
                    let anio = this.comboPeriodoSeleccion.substr(0, 4);
                    let mes = this.comboPeriodoSeleccion.substr(this.comboPeriodoSeleccion.length - 2);
                    return !(anio == '2021' && (mes == '05' || mes == '06' || mes == '07'));
                }
            }
        },
    mounted() {
        this.inicializar();
    },
    methods: {
        inicializar() {
            let fecha = new Date();
            fecha.setMonth(fecha.getMonth() - 1);
            this.parametros.fecha = fecha.toISOString().substr(0, 10);

            this.getIndexData();
            this.setCabeceraDataTable();
        },

        setCabeceraDataTable() {
            this.cabecera = [
                {
                    text: "Código",
                    align: "start",
                    sortable: true,
                    value: "codigo_pre",
                },
                {text: "Tipo Suministro", value: "tipsum"},
                {text: "Tipo", value: "tipo_pre"},
                {text: "Denominación", value: "almacen_descripcion"},
                {text: "Estado", value: "estado"},
                {text: "", value: "actions", sortable: false},
            ]
        },

        getIndexData() {
            axios.get("/api/farmacia/reportes/ixi_mensual/componentes").then(({data}) => {
                this.comboPeriodoOpciones = data.periodos;
            });
        },

        buscarPorPeriodo() {
            this.loading = true;
            axios.get(`/api/farmacia/reportes/ixi_mensual/buscar_por_periodo/${this.comboPeriodoSeleccion}`).then(({data}) => {
                this.listado = data;
                this.loading = false;
            });
        },

        excel_all(periodo) {
            window.open(`/farmacia/reportes/ixi_mensual/excel_all/${periodo}`, "_blank");
        },

        excel(periodo, codigo, tipsum) {
            window.open(`/farmacia/reportes/ixi_mensual/excel/${periodo}/${codigo}/${tipsum}`, "_blank");
        },

        pdf(periodo, codigo, tipsum) {
            window.open(`/farmacia/reportes/ixi_mensual/pdf/${periodo}/${codigo}/${tipsum}`, "_blank");
        },

        aprobacion(periodo, codigo, tipsum) {
            this.periodoSeleccion = periodo;
            this.codigoSeleccion = codigo;
            this.tipsumSeleccion = tipsum;
            this.mostrarModalAutorizar = true;
        },
    },
};
</script>

<style></style>
