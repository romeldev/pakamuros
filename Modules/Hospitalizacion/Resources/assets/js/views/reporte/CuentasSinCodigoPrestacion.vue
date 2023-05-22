<template>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <v-row>
                    <v-col cols="12" class="pb-0">
                        <h4>Reporte: Cuentas de hospitalización sin código de prestación</h4>
                        <hr class="mb-1 pb-1">
                        <div class="alert alert-info">
                            El presente reporte permite visualizar las cuentas de hospitalización con fuente de financiamiento SIS que no han consignado código de prestación,
                            a efectos de que el personal encargado de realizar la admisión hospitalización pueda consignarlo.
                            <br>
                            Se debe indicar el código de prestación para que farmacia pueda hacer la descarga de medicamentos.
                        </div>
                        <v-btn color="primary" class="d-block" @click="generarReporte">Generar reporte <v-icon>mdi-file-document</v-icon></v-btn>
                    </v-col>
                </v-row>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    data: () => ({
        servicios: [],
        servicioSeleccionado: null,
        totalServiciosCheckBox: false,
    }),
    watch: {},
    computed:
        {},
    mounted() {
        this.inicializar();
    },
    methods: {
        inicializar() {

        },

        generarReporte()
        {
            window.open(
                `/hospitalizacion/reporte/cuentas_sin_codigo_prestacion/pdf`,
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
