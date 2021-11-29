<template>
    <div class="container">
        <v-row>
            <v-col cols="12" class="pb-0">
                <h4>Reporte: Consumo mensualizado por mes (consolidado de todas las farmacias)</h4>
                <hr class="mb-1 pb-1">
                <div class="alert alert-info pb-0">
                    <ul>
                        <li>El reporte mostrará el consumo consolidado por farmacias por mes y año.</li>
                        <li>Si no se cuentan con datos del periodo seleccionado el reporte aparecerá en blanco</li>
                    </ul>
                </div>
                <v-row>
                    <v-col cols="4" class="mb-0">
                        <v-select
                            dense
                            outlined
                            v-model="monthSelection"
                            :items="monthOptions"
                            item-value="id"
                            item-text="text"
                            label="Seleccione mes de análisis"
                            @change="buscarPorPeriodo"
                        ></v-select>
                    </v-col>
                    <v-col cols="4" class="mb-0">
                        <v-select
                            dense
                            outlined
                            v-model="yearSelection"
                            :items="yearOptions"
                            item-value="id"
                            item-text="text"
                            label="Seleccione año de análisis"
                            @change="buscarPorPeriodo"
                        ></v-select>
                    </v-col>
                    <v-col cols="4" class="mb-0">
                        <v-btn color="primary" @click="download()">Descargar (Excel)</v-btn>
                    </v-col>
                </v-row>
            </v-col>
        </v-row>
    </div>
</template>

<script>
import ModalAutorizarIxiMensual from "./ModalAutorizarIxiMensual"
import store from "../../../config/store";

export default {
    name: "ReporteConsumoTotalMes",
    data: () => ({
        loading: false,
        cajas: null,
        reportes: null,
        parametros: {
            fecha: new Date().toISOString().substr(0, 10),
        },
        errors: null,

        // Combo (Periodo)
        monthOptions: [],
        monthSelection: null,

        yearOptions: [],
        yearSelection: null,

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
            axios.get("/api/farmacia/reportes/consumo_total_mes_farmacia/components").then(({data}) => {
                this.monthOptions = data.months;
                this.yearOptions = data.years;
            });
        },

        download() {
            window.open(`/farmacia/reportes/consumo_total_mes_farmacia/download/${this.monthSelection}/${this.yearSelection}`, "_blank");
        },
    },
};
</script>

<style></style>
