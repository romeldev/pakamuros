<template>
    <div class="container">
        <v-row>
            <v-col cols="12" class="pb-0">
                <h4>Reportes</h4>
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
                    label="Seleccione tipo de reporte:"
                    v-model="opcionBusquedaSelect"
                    :items="opcionesBusqueda"
                    item-value="id"
                    item-text="nombre"
                    persistent-hint
                ></v-select>
            </v-col>

        </v-row>

        <div class="row" v-if="mostrarBusquedaProduccion || mostrarBusquedaConsumo || mostrarBusquedaIngreso">
            <v-col cols="4" class="py-0">
                <v-text-field
                    type="date"
                    v-model="fechaInicio"
                    label="Fecha inicio:"
                />
            </v-col>

            <v-col cols="4" class="py-0">
                <v-text-field
                    type="date"
                    v-model="fechaFin"
                    label="Fecha fin:"
                />
            </v-col>

            <v-col cols="4" class="py-0">
                <v-btn block color="primary" :loading="loading" @click="searchValue = null; buscarReporte()">
                    <i class="fa fa-search"></i> BUSCAR
                </v-btn>
            </v-col>
        </div>

        <div class="row" v-if="mostrarBusquedaBienContenedor">
            <v-col cols="4" class="py-0">
                <v-btn block color="primary" :loading="loading" @click="searchValue = null; buscarReporte()">
                    <i class="fa fa-search"></i> BUSCAR
                </v-btn>
            </v-col>
        </div>

        <div class="row" v-if="mostrarBusquedaGraficoGeneral">

            <v-col cols="2" class="py-0">
                <v-text-field
                    type="date"
                    v-model="fechaInicio"
                    label="Fecha inicio:"
                />
            </v-col>

            <v-col cols="2" class="py-0">
                <v-text-field
                    type="time"
                    v-model="horaInicio"
                    label="Hora inicio:"
                />
            </v-col>

            <v-col cols="2" class="py-0">
                <v-text-field
                    type="date"
                    v-model="fechaFin"
                    label="Fecha fin:"
                />
            </v-col>

            <v-col cols="2" class="py-0">
                <v-text-field
                    type="time"
                    v-model="horaFin"
                    label="Hora fin:"
                />
            </v-col>

            <v-col cols="4" class="py-0">
                <v-btn block color="primary" :loading="loading" @click="searchValue = null; buscarReporte()">
                    <i class="fa fa-search"></i> BUSCAR
                </v-btn>
            </v-col>
        </div>

        <reporte-general-chart v-if="mostrarBusquedaGraficoGeneral"
                               :fecha-inicio.sync="fechaInicio"
                               :hora-inicio.sync="horaInicio"
                               :fecha-fin.sync="fechaFin"
                               :hora-fin.sync="horaFin"
                               :buscar.sync="loadingGraficoGeneral"
        ></reporte-general-chart>

        <!--        Fin: Busqueda    -->


    </div>
</template>

<script>
import ReporteGeneralChart from "./ReporteGeneralChart";

export default {
    components: {
        ReporteGeneralChart
    },
    data: () => ({
        operacion: '',
        loading: false,
        loadingGraficoGeneral: false,
        opcionBusquedaSelect: null,
        opcionesBusqueda: [],
        fechaInicio: null,
        fechaFin: null,

        horaInicio: '',
        horaFin: ''
    }),
    computed: {
        mostrarBusquedaProduccion() {
            return (this.opcionBusquedaSelect === 'reporte_produccion');
        },
        mostrarBusquedaIngreso() {
            return (this.opcionBusquedaSelect === 'reporte_ingreso');
        },
        mostrarBusquedaConsumo() {
            return (this.opcionBusquedaSelect === 'reporte_consumo');
        },
        mostrarBusquedaBienContenedor() {
            return (this.opcionBusquedaSelect === 'bien_contenedor');
        },
        mostrarBusquedaGraficoGeneral() {
            return (this.opcionBusquedaSelect === 'grafico_general');
        }
    },
    mounted() {
        this.inicializar()
    },
    watch: {},
    methods: {
        inicializar() {
            this.opcionesBusqueda = [
                {id: "reporte_produccion", nombre: "Producción de oxígeno"},
                {id: "reporte_consumo", nombre: "Consumo de oxígeno"},
                {id: "reporte_ingreso", nombre: "Ingresos de oxígeno"},
                {id: "bien_contenedor", nombre: "Bienes contenedores"},
                {id: "grafico_general", nombre: "Estadísticas generales"},
            ];

            this.opcionBusquedaSelect = "reporte_produccion";
        },
        swalMessage(message, title = "Advertencia!", icon = "warning") {
            Swal.fire({
                title: title,
                text: message,
                icon: icon,
                confirmButtonText: "Ok",
            });
        },

        buscarReporte() {
            if ((
                this.opcionBusquedaSelect !== 'bien_contenedor' &&
                this.opcionBusquedaSelect !== 'grafico_general'
            ) && (this.fechaInicio == null || this.fechaFin == null)) {
                this.swalMessage("Debe indicar fecha de inicio de reporte", "Error", "error");
                return;
            }

            let opcionesEjecutanInternamente = ['grafico_general'];

            if (opcionesEjecutanInternamente.includes(this.opcionBusquedaSelect)) {
                this.loadingGraficoGeneral = true;
            } else {
                let url = "/oxigeno/reporte/";
                url = url + this.opcionBusquedaSelect;
                url = url + "?fecha_inicio=" + this.fechaInicio;
                url = url + "&fecha_fin=" + this.fechaFin;
                window.open(url, "_blank");
            }
        },

        // *************************************************
        // TOAST
        toastError(message) {
            Toast.fire({
                icon: "error",
                title: message,
            });
        },
        toastSuccess(message) {
            Toast.fire({
                icon: "success",
                title: message,
            });
        }
    }
}
</script>
