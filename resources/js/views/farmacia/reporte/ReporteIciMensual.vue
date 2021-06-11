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
                    <v-col cols="4" class="pb-0">
                        <form @submit.prevent="generarReporte">
                            <v-date-picker
                                v-model="parametros.fecha"
                                full-width
                                color="blue"
                                type="month"
                                class="mt-4"
                                min="2021-05"
                                :max="maximaFecha"
                            ></v-date-picker>

                            <button type="submit" class="btn btn-block btn-primary text-white">
                                <span class="mdi mdi-file-excel"></span> Visualizar datos
                            </button>
                        </form>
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

    }),
    watch: {},
    computed:
        {
            maximaFecha()
            {
                let fecha = new Date();
                fecha.setMonth(fecha.getMonth() -1);
                return fecha.toISOString().substr(0, 7);
            }
        },
    mounted() {
        this.inicializar();
    },
    methods: {
        inicializar()
        {
            let fecha = new Date();
            fecha.setMonth(fecha.getMonth() -1);
            this.parametros.fecha = fecha.toISOString().substr(0, 10);
        },

        generarReporte() {
            let p = this.parametros;
            let query = "?";
            if (p.fecha === null) {
                this.toastError("Las fechas son obligatorias");
                return;
            }
            query = query+`fecha=${p.fecha}`
            window.open(
                `/farmacia/reporte/ici_mensual/${query}`,
                "_blank"
            );
        },
    },
};
</script>

<style></style>
