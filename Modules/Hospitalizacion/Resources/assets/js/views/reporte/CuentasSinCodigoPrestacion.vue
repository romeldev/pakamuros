<template>
    <v-card class="elevation-0">
        <v-card-subtitle>
                <fieldset>
                    <legend class="full-width">
                        <v-row dense no-gutters justify="space-between">
                            <v-col cols="auto">
                                <v-chip small label outlined>
                                    <v-icon left small>mdi-file</v-icon>
                                    CUENTAS DE HOSPITALIZACIÓN SIN CÓDIGO DE PRESTACIÓN
                                </v-chip>
                            </v-col>
                        </v-row>
                    </legend>
                </fieldset>
            </v-card-subtitle>
        <v-card-text>
            <v-row dense>
                <v-col cols="12">
                    <div class="alert alert-info">
                            El presente reporte permite visualizar las cuentas de hospitalización con fuente de financiamiento SIS que no han consignado código de prestación,
                            a efectos de que el personal encargado de realizar la admisión hospitalización pueda consignarlo.
                            <br>
                            Se debe indicar el código de prestación para que farmacia pueda hacer la descarga de medicamentos.
                        </div>
                </v-col>
                <v-col cols="12" class="d-flex justify-end">
                        <v-btn color="primary" :block="$vuetify.breakpoint.smAndDown" @click="generarReporte">
                            <v-icon>mdi-file-document</v-icon>Generar reporte
                        </v-btn>
                    </v-col>
            </v-row>
        </v-card-text>

    </v-card>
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
