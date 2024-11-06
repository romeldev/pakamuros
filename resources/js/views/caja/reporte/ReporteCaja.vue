<template>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h3>Reporte diario por caja</h3>
                <hr />
                <form @submit.prevent="buscarReportes">
                    <v-row class="mt-2" dense>
                        <v-col cols="12">
                            <v-text-field v-model="txtFecha" type="date" label="SELECCIONES FECHA DE APERTURA DE CAJA" dense
                                hidden-details outlined></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-autocomplete v-model="cajaSelected" :items="cajas" label="SELECCIONE CAJA" item-text="Descripcion" item-value="IdCaja" dense
                                hidden-details outlined></v-autocomplete>
                        </v-col>
                    </v-row>
                    <button type="submit" class="btn btn-block btn-primary text-white">
                        Generar reporte
                    </button>
                </form>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <h5>Resultados de búsqueda</h5>
                <div class="table-responsive">
                    <table class="table table-hover table-striped table-sm">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>CAJA</th>
                                <th>USUARIO</th>
                                <th>F. APERTURA</th>
                                <th>F. CIERRE</th>
                                <th>-</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr v-if="reportes === null">
                                <th colspan="6">Sin resultados para búsqueda.</th>
                            </tr>
                            <tr v-else v-for="(reporte, i) in reportes" :key="i">
                                <td>{{ reporte.id }}</td>
                                <td>{{ reporte.caja }}</td>
                                <td>{{ reporte.usuario }}</td>
                                <td>{{ reporte.faper }}</td>
                                <td>{{ reporte.fcierre }}</td>
                                <td>
                                    <a class="btn btn-primary btn-sm text-white"
                                        :href="`/caja/reporte_diario_caja/${cajaSelected}/${txtFecha}`" target="_blank"><i
                                            class="fa fa-file-pdf error"></i></a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    data: () => ({
        loading: true,
        cajas: null,
        reportes: null,
        txtFecha: new Date().toISOString().substr(0, 10),
        cajaSelected: null,
    }),
    watch: {
        cajas(val) {
            if (this.cajas.length > 0) {
                this.cajaSelected = this.cajaSelected = this.cajas[0].IdCaja;
            }
        },
    },
    mounted() {
        this.$store.dispatch("can", "GestionCaja");
        this.initialize();
    },
    methods: {
        initialize() {
            this.loading = true;
            axios.post("/api/caja/cajas").then(({ data }) => {
                if (data.message === "OK") {
                    this.cajas = data.cajas;
                }
                this.loading = false;
            });
        },
        buscarReportes() {
            this.reportes = null;
            axios
                .post("/api/caja/reportes/caja", {
                    idCaja: this.cajaSelected,
                    txtFecha: this.txtFecha,
                })
                .then(({ data }) => {
                    if (data.message === "OK") {
                        this.reportes = data.reportes;
                    }
                    this.loading = false;
                });
        },
    },
};
</script>

<style></style>
