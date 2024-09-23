<template>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <v-row>
                    <v-col cols="12" class="pb-0">
                        <h4>Reporte: Información de Hospitalización y Emergencia</h4>
                        <hr class="mb-1 pb-1">
                        <div class="alert alert-info">
                            El presente reporte muestra la información de Hospitalización y Emergencia de los Pacientes.
                        </div>
                    </v-col>

                    <v-col cols="4" class="pb-0">
                        <v-text-field dense outlined type="month" label="Periodo" :value="formattedMonth" clearable
                            hide-details="auto" @input="updateMonthYear"></v-text-field>
                    </v-col>

                    <v-col cols="4" class="pb-0">
                        <v-btn color="primary" class="d-block" @click="generarReporte">Generar reporte Emergencia
                            <v-icon>mdi-file-document</v-icon>
                        </v-btn>
                    </v-col>
                    <v-col cols="4" class="pb-0">
                        <v-btn color="primary" class="d-block" @click="generarReporteHospi">Generar reporte
                            Hospitalización
                            <v-icon>mdi-file-document</v-icon>
                        </v-btn>
                    </v-col>
 
                </v-row>
            </div>
        </div>
    </div>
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
