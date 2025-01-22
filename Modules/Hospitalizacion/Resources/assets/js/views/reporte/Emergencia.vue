<template>
    <v-card class="elevation-0">
        <v-card-subtitle>
                <fieldset>
                    <legend class="full-width">
                        <v-row dense no-gutters justify="space-between">
                            <v-col cols="auto">
                                <v-chip small label outlined>
                                    <v-icon left small>mdi-file</v-icon>
                                    REPORTE: INFORMACIÓN DE HOSPITALIZACIÓN Y EMERGENCIA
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
                        El presente reporte muestra la información de Hospitalización y Emergencia de los Pacientes.
                    </div>
                </v-col>
                <v-col cols="12" sm="12" md="4">
                        <v-text-field dense outlined type="month" label="Periodo" :value="formattedMonth" clearable
                            hide-details="auto" @input="updateMonthYear"></v-text-field>
                    </v-col>

                    <v-col cols="12" sm="6" md="4">
                        <v-btn color="error" block @click="generarReporte">
                            <v-icon>mdi-file-document</v-icon>Reporte Emergencia
                        </v-btn>
                    </v-col>
                    <v-col cols="12" sm="6" md="4">
                        <v-btn color="primary" block @click="generarReporteHospi">
                            <v-icon>mdi-file-document</v-icon>Reporte hospitalización
                        </v-btn>
                    </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    data: () => {
        const fechaActual = new Date();  // Obtén la fecha actual
        return {
            anio: fechaActual.getFullYear(),  // Año actual
            mes: (fechaActual.getMonth() + 1).toString().padStart(2, '0'),  // Mes actual en formato 'MM'
            fecha: '',
            periodo: '',
            fechaIni: Moment().format("YYYY-MM-DD"),
            fechaEnd: Moment().format("YYYY-MM-DD"),
            // Otros datos...
        };
    },
    watch: {},
    computed:
    {
        formattedMonth() {
            if (this.mes && this.anio) {
                return `${this.anio}-${this.mes.padStart(2, '0')}`;
            }
            return '';
        }

    },

    mounted() {
        this.inicializar();
    },
    methods: {
        inicializar() {

        },
        updateMonthYear(value) {
            const [year, month] = value.split('-');
            this.anio = year;
            this.mes = month;
        },

        generarReporte() {

            window.open(
                `/hospitalizacion/reporte/exportarexcel?anio=${this.anio}&mes=${this.mes}`,
                "_blank"
            );
        },
        generarReporteHospi() {

            window.open(
                `/hospitalizacion/reporte/exportarexcelhosp?anio=${this.anio}&mes=${this.mes}`,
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
