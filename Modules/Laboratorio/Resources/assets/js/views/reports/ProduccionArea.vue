<template>
    <v-card class="elevation-0">
        <!-- <v-card-title>
            <v-icon left>mdi-file-chart-check-outline</v-icon>
            REPORTE DE PRODUCCIÓN POR ÁREA
        </v-card-title>
        <v-divider class="ma-0"></v-divider> -->
        <v-card-subtitle>
                <fieldset>
                    <legend class="full-width">
                        <v-row dense no-gutters justify="space-between">
                            <v-col cols="auto">
                                <v-chip small label outlined>
                                    <v-icon left small>mdi-file-chart-check</v-icon>
                                    REPORTE DE PRODUCCIÓN POR ÁREA
                                </v-chip>
                                <!-- <v-btn text small class="font-weight-bold font-custom control-label"
                                    :color="isVisible ? 'error' : 'primary'"
                                    @click="toggleVisibility"
                                    dark>

                                    <strong>{{ isVisible ? '- ' : '+ ' }}</strong>Filtros
                                </v-btn> -->
                            </v-col>
                        </v-row>
                    </legend>
                    <v-row dense>
                        <v-col cols="12" class="mt-2">
                            <v-select dense hide-details auto-select-first label="Seleccione el área" outlined
                                v-model="form.idArea" :items="meta['areas']">
                            </v-select>
                        </v-col>
                    </v-row>
                </fieldset>
            </v-card-subtitle>
        <v-card-text>
            <v-row dense>
                <v-col cols="12">
                    <v-date-picker v-model="form.fecha" full-width color="green lighten-1" type="month" outlined
                        class="mt-4 elevation-2" min="2021-04" :max="new Date().toISOString().substr(0, 7)"></v-date-picker>
                </v-col>
                <v-col cols="12" class="text-right mt-2">
                    <v-btn depressed :block="$vuetify.breakpoint.xsOnly" color="primary" type="submit"
                        :loading="form.busy" @click="generarReporte()"><v-icon>mdi-file</v-icon>
                        GENERAR REPORTE
                    </v-btn>
                </v-col>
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
            let params = QueryString.stringify(this.form.data());
            window.open(
                `/lab/reporte/produccion_area?${params}`,
                "_blank"
            );
        },
    },
};
</script>
