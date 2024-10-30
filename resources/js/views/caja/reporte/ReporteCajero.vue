<template>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h3>Reporte diario de por cajero</h3>
                <hr />
                <form @submit.prevent="buscarReportes">
                    <v-row class="mt-2" dense>
                        <v-col cols="12">
                            <v-text-field v-model="txtFecha" type="date" label="SELECCIONES FECHA DE APERTURA DE CAJA" dense
                                hidden-details outlined></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-autocomplete v-model="cajeroSelected" :items="cajeros" label="SELECCIONE CAJERO" dense
                                hidden-details outlined></v-autocomplete>
                        </v-col>
                    </v-row>
                    <button type="submit" class="btn btn-block btn-primary text-white">
                        Buscar cajas aperturadas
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
                                <th colspan="7">Sin resultados para búsqueda.</th>
                            </tr>
                            <tr v-else v-for="(reporte, i) in reportes" :key="i">
                                <td>{{ reporte.id }}</td>
                                <td>{{ reporte.caja }}</td>
                                <td>{{ reporte.usuario }}</td>
                                <td>{{ reporte.faper }}</td>
                                <td>{{ reporte.fcierre }}</td>
                                <td>
                                    <a class="btn btn-primary btn-sm text-white"
                                        :href="`/caja/reporte_diario_cajero/${reporte.id}/a4`" target="_blank"><i
                                            class="fa fa-file-pdf error"></i></a>
                                    <a class="btn btn-primary btn-sm text-white"
                                        :href="`/caja/reporte_diario_cajero/${reporte.id}/ticket`" target="_blank"><i
                                            class="fas fa-receipt"></i></a>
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
        cajeros: [],
        reportes: null,
        txtFecha: new Date().toISOString().substr(0, 10),
        cajeroSelected: null,
    }),
    watch: {
        cajeros(val) {
            if (this.cajeros.length > 0) {
                this.cajeroSelected = this.cajeroSelected = this.cajeros[0].id;
            }
        },
    },
    created() {
        this.initialize();
    },
    methods: {
        initialize() {
            this.loading = true;
            axios.post("/api/caja/cajeros").then(({ data }) => {
                if (data.message === "OK") {
                    //convert object in array
                    this.cajeros = Object.keys(data.cajeros).map((key) => {
                        return {
                            value: data.cajeros[key].id,
                            text: data.cajeros[key].value,
                        };
                    });
                    //short by text
                    this.cajeros.sort((a, b) => {
                        if (a.text > b.text) {
                            return 1;
                        }
                        if (a.text < b.text) {
                            return -1;
                        }
                        return 0;
                    });

                }
                this.loading = false;
            });
        },
        buscarReportes() {
            this.reportes = null;
            axios
                .post("/api/caja/reportes/cajero", {
                    idCajero: this.cajeroSelected,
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
