<template>
    <v-card class="elevation-0">
        <v-card-subtitle>
            <fieldset>
                <legend class="full-width">
                    <v-row dense no-gutters justify="space-between">
                        <v-col cols="auto">
                            <v-chip small label outlined>
                                <v-icon left small>mdi-file-chart-check</v-icon>
                                REPORTE DE SEM
                            </v-chip>
                    
                        </v-col>
                    </v-row>
                </legend>
        
            </fieldset>
        </v-card-subtitle>
        <v-card-text>
            <v-row dense>
                <v-col cols="12">
                    <v-date-picker full-width color="green lighten-1" type="month" outlined class="mt-4 elevation-2"
                        min="2021-04" :max="new Date().toISOString().substr(0, 7)" :value="formattedMonth"
                        @input="updateMonthYear"></v-date-picker>
                </v-col>
        
                <v-row dense justify="end">
                    <v-col cols="3" class="text-right mt-2">
                        <v-btn color="primary" block @click="generarReporte">
                            <v-icon>mdi-file-document</v-icon>Reporte Sem Emergencia
                        </v-btn>
                    </v-col>
                    <v-col cols="3" class="text-right mt-2">
                        <v-btn color="primary" block @click="generarReporteHospi">
                            <v-icon>mdi-file-document</v-icon>Reporte Sem Hospitalización
                        </v-btn>
                    </v-col>
                </v-row>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    name: "ReportAreaProduction",
    data: () => ({
        meta: [],
        form: new Form({
            idArea: 3,
            fecha: new Date().toISOString().substr(0, 7),
        }),
    }),
    watch: {},
    mounted() {
        this.fetchCommon();
    },
    computed:
    {
        formattedMonth() {
            if (this.mes && this.anio) {
                return `${this.anio}-${this.mes.padStart(2, '0')}`;
            }
            return '';
        }

    },
    methods: {
        async fetchCommon() {
            try {
                this.loading = true;
                let { data } = await this.$fetchCommon("/lab/common", "crudProduccionArea");
                this.meta = data;
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.loading = false;
            }
        },
        generarReporte() {

            window.open(
                `/general/exportarexcelemergencia?anio=${this.anio}&mes=${this.mes}`,
                "_blank"
            );
        },
        generarReporteHospi() {

            window.open(
                `/general/reporte/exportarexcelhospitalizacion?anio=${this.anio}&mes=${this.mes}`,
                "_blank"
            );
        },
        updateMonthYear(value) {
            const [year, month] = value.split('-');
            this.anio = year;
            this.mes = month;
        },

    },
};
</script>
