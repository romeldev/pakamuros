<template>
    <v-card>
            <v-card-title class="d-flex pl-4 mb-n2">
                <!-- <v-icon left>mdi-file</v-icon> -->
                <b class="mt-1">Ingresos por emergencia / hospitalización diarios</b>
                <v-spacer></v-spacer>
            </v-card-title>
            <v-divider class="pa-0 mb-2"></v-divider>
            <v-card-text>
                    <v-row class="pa-1">
                    <v-col cols="12" class="pb-0">
                        <div class="alert alert-info">
                            El presente reporte muestra la relación de pacientes ingresados por emergencia u
                            hospitalización que se encuentren sin alta médica.
                        </div>
                    </v-col>
                    <v-col cols="6" sm="4" class="pb-0">
                        <v-text-field
                            dense outlined
                            v-model="fechaIni"
                            type="date"
                            label="Fecha Inicial"
                            clearable
                            clear-icon="mdi-close-circle"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="6" sm="4" class="pb-0">
                        <v-text-field
                            dense outlined
                            v-model="fechaEnd"
                            type="date"
                            label="Fecha Final"
                            clearable
                            clear-icon="mdi-close-circle"
                        ></v-text-field>
                    </v-col>

                    <v-col cols="12" sm="2" class="pb-0">
                        <v-btn color="primary" block @click="generarReporte">
                            <v-icon>mdi-file-document</v-icon>Reporte
                        </v-btn>
                    </v-col>
                </v-row>
            </v-card-text>
    </v-card>
</template>

<script>
export default {
    data: () => ({
        fechaIni: Moment().format("YYYY-MM-DD"),
        fechaEnd: Moment().format("YYYY-MM-DD"),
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
                `/hospitalizacion/reporte/emergencia_hospitalizacion_diaria/pdf?fechaIni=${this.fechaIni}&fechaEnd=${this.fechaEnd}`,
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
