<template>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <v-row>
                    <v-col cols="12" class="pb-0">
                        <h4>Reporte: Ingresos por emergencia / hospitalización hola</h4>
                        <hr class="mb-1 pb-1">
                        <div class="alert alert-info">
                            El presente reporte muestra la relación de pacientes ingresados por emergencia u
                            hospitalización que se encuentren sin alta médica.
                        </div>
                    </v-col>
                    <label for="year">Año:</label>
                    <input type="number" id="year" name="year" required min="2000" max="2050" step="1" v-model="anio">
        
        <label for="month">Mes:</label>
        <select id="month" v-model="mes" required>
            <option value="1">Enero</option>
            <option value="2">Febrero</option>
            <option value="3">Marzo</option>
            <option value="4">Abril</option>
            <option value="5">Mayo</option>
            <option value="6">Junio</option>
            <option value="7">Julio</option>
            <option value="8">Agosto</option>
            <option value="9">Septiembre</option>
            <option value="10">Octubre</option>
            <option value="11">Noviembre</option>
            <option value="12">Diciembre</option>
        </select>

                    <v-col cols="4" class="pb-0">
                        <v-btn color="primary" class="d-block" @click="generarReporte">Generar reporte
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
    data: () => ({
        anio:2024,
        mes:'',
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
                `/hospitalizacion/reporte/exportarexcel?anio=${this.anio}&mes=${this.mes}`,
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
