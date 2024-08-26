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
                    <!-- <div class="form-group">
                        <input type="number" id="year" name="year" required min="2000" max="2050" step="1" v-model="anio">
                    </div> -->
               
                    <!-- <div class="form-group">
                        <v-select id="month" v-model="mes" :items="months" label="Mes" item-value="value" item-text="text" required>
                        </v-select>
                    </div> -->
        
                        <!-- <div class="form-group">
                            <v-select id="month" v-model="mes" label="Mes"
                                :items="['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre']"
                                required>
                            </v-select>
                        </div> -->
              
                        <!-- <v-col cols="4" class="pb-0">
                            <v-text-field 
                                dense outlined
                                type="month"
                                label="Periodo"
                                v-model="mes"
                                clearable
                                hide-details="auto"
                            ></v-text-field>
                        </v-col> -->
                        <v-col cols="4" class="pb-0">
                            <v-text-field 
                              dense
                              outlined
                              type="month"
                              label="Periodo"
                              :value="formattedMonth"
                              clearable
                              hide-details="auto"
                              @input="updateMonthYear"
                            ></v-text-field>
                          </v-col>
                               
                        <v-col cols="4" class="pb-0">
                            <v-btn color="primary" class="d-block" @click="generarReporte">Generar reporte Emergencia
                                <v-icon>mdi-file-document</v-icon>
                            </v-btn>
                        </v-col>
                        <v-col cols="4" class="pb-0">
                            <v-btn color="primary" class="d-block" @click="generarReporteHospi">Generar reporte Hospitalización
                                <v-icon>mdi-file-document</v-icon>
                            </v-btn>
                        </v-col>
                    <!-- </v-row> -->
                    <!-- </div> -->

                    <!-- <body>
                        <div class="form-group">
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
                        </div>
                    </body> -->

                    <!-- <v-col cols="4" class="pb-0">
                        <v-btn color="primary" class="d-block" @click="generarReporte">Generar reporte Emergencia
                            <v-icon>mdi-file-document</v-icon>
                        </v-btn>
                    </v-col> -->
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
        fecha: '',
        periodo: '',
        fechaIni: Moment().format("YYYY-MM-DD"),
        fechaEnd: Moment().format("YYYY-MM-DD"),
        // months: [
        //     { value: 1, text: 'Enero' },
        //     { value: 2, text: 'Febrero' },
        //     { value: 3, text: 'Marzo' },
        //     { value: 4, text: 'Abril' },
        //     { value: 5, text: 'Mayo' },
        //     { value: 6, text: 'Junio' },
        //     { value: 7, text: 'Julio' },
        //     { value: 8, text: 'Agosto' },
        //     { value: 9, text: 'Septiembre' },
        //     { value: 10, text: 'Octubre' },
        //     { value: 11, text: 'Noviembre' },
        //     { value: 12, text: 'Diciembre' }
        // ]
    }),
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
        // generarReporte() {
            
        //     window.open(
        //         `/hospitalizacion/reporte/exportarexcel?periodo=${this.periodo}`,
        //         "_blank"
        //     );
        // },

    },
};
</script>

<style scoped>

legend {
    font-size: 1em;
}

</style>
