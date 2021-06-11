<template>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <v-row>
                    <v-col cols="8" class="pb-0">
                        <h4>Reporte: ICI/IDI Mensual</h4>
                        <hr class="mb-1 pb-1">
                        <div class="alert alert-info pb-0">
                            <ul>
                                <li>
                                    El reporte se genera de manera automática el primer día de cada mes a las 12:00 AM (00:00 hrs).
                                </li>
                                <li><strong>PROCESO DESDE GENERACIÓN HASTA ENVÍO A DISA JAÉN</strong></li>
                                <ol>
                                    <li>Área de farmacia descarga archivo mensual en formato Excel, verifica información y revisa inconsistencias.</li>
                                    <li>A través de un documento el área de farmacia informa a UEI sobre las correcciones a nivel reporte a realizar si es que las hubiera, o el visto bueno sobre la información generada.</li>
                                    <li>UEI realiza las correcciones en base al documento, migra la información a SISMED, ejecuta el control de calidad e informa a farmacia.</li>
                                    <li>Farmacia autoriza al responsable para enviar la información a DISA Jaén, y este realiza el envío.</li>
                                </ol>
                                <li>
                                    La información una vez migrada puede ser consultada a SISMED.
                                </li>
                                <li>
                                    Información generada desde esta opción desde mayo - 2021.
                                </li>
                            </ul>

                        </div>
                    </v-col>
                    <v-col cols="4" class="pb-0">
                        <v-date-picker
                            v-model="parametros.fecha"
                            full-width
                            color="blue"
                            type="month"
                            class="mt-4"
                            min="2021-05"
                            :max="new Date().toISOString().substr(0, 7)"
                        ></v-date-picker>

                        <button class="btn btn-primary btn-block">
                            <span class="mdi mdi-card-search-outline"></span> Consultar
                        </button>
                    </v-col>
                </v-row>
                <hr />

                <v-row>
                    <v-col cols="12">
                        <v-data-table
                            :headers="headers"
                            :items="items"
                            :loading="loading"
                            loading-text="Cargando..."
                            class="elevation-1"
                            disable-pagination
                            :hide-default-footer="true"
                        >
                            <template v-slot:item.actions="{ item }">
                                <v-btn v-bind="attrs" v-on="on" color="primary" small>
                                    <v-icon dark>mdi-arrow-down-bold </v-icon>
                                </v-btn>
                            </template>


                        </v-data-table>
                    </v-col>
                </v-row>

            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "ReporteICIMensual",
    data: () => ({
        loading: false,
        cajas: null,
        reportes: null,
        parametros: {
            fecha: new Date().toISOString().substr(0, 10),
        },
        errors: null,
        headers: [],
        items: [
            {"id": 1, "periodo":"202105", "nombre":"ICI/IDI Excel 202105"}
        ],

    }),
    watch: {},
    computed:
    {
    },
    mounted() {
        this.inicializar();
    },
    methods: {
        inicializar() {
            this.datosIniciales();
        },
        datosIniciales() {
            this.headers = [
                {
                    text: "#ID",
                    align: "start",
                    sortable: false,
                    value: "id",
                },
                {text: "Período", value: "periodo"},
                {text: "Nombre", value: "nombre"},
                {text: "Opciones", value: "actions", "width":"7rem", sortable: false},
            ];

        },

        swalMessage(msg, title = "Advertencia!", icon = "warning") {
            Swal.fire({
                title: title,
                text: msg,
                icon: icon,
                confirmButtonText: "OK",
            });
        },
    },
};
</script>

<style></style>
