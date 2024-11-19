<template>
    <v-card>
        <v-card-title>
            <v-icon left>mdi-file-chart-check-outline</v-icon>
            REPORTE DE PRODUCCIÓN POR ÁREA
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <v-col cols="12">
                    <v-select dense hide-details auto-select-first label="Seleccione el área" outlined
                        v-model="form.idArea" :items="meta['areas']">
                    </v-select>
                </v-col>
                <v-col cols="12">
                    <v-date-picker v-model="form.fecha" full-width color="green lighten-1" type="month"
                        class="mt-4" min="2021-04" :max="new Date().toISOString().substr(0, 7)"></v-date-picker>
                </v-col>
                <v-col cols="12">
                    <v-btn depressed class="btn btn-outline-secondary mb-2" block color="primary" type="submit"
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
