<template>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <v-row>
                    <v-col cols="12" class="pb-0">
                        <h4>Reporte: Ingresos por emergencia / hospitalización diarios</h4>
                        <hr class="mb-1 pb-1">
                        <div class="alert alert-info">
                            El presente reporte muestra la relación de pacientes ingresados por emergencia u
                            hospitalización que se encuentren sin alta médica.
                        </div>
                    </v-col>
                    <v-col cols="6" class="pb-0">
                        <v-text-field
                            dense
                            v-model="fecha"
                            type="date"
                            label="Fecha de ingreso"
                            clearable
                            clear-icon="mdi-close-circle"
                        ></v-text-field>
                    </v-col>

                    <v-col cols="6" class="pb-0">
                        <v-btn color="primary" class="d-block" @click="generarReporte">Generar reporte
                            <v-icon>mdi-file-pdf</v-icon>
                        </v-btn>
                    </v-col>
                </v-row>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    data: () => ({
        fecha: null,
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

        generarReporte() {
            window.open(
                `/hospitalizacion/reporte/emergencia_hospitalizacion_diaria/pdf?fecha=${this.fecha}`,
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
