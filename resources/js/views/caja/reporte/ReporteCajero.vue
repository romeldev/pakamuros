<template>
    <v-card>
        <v-card-text >
            <v-row>
                <v-col cols="12">
                    <form @submit.prevent="buscarReportes">
                    <v-row class="mt-2" dense>
                        <v-col cols="12" sm="6">
                            <v-text-field v-model="txtFecha" type="date" label="Fecha de Apertura de Caja" dense clearable
                                hidden-details outlined></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-autocomplete v-model="cajeroSelected" :items="cajeros" label="Seleccione Cajero" dense clearable
                                hidden-details outlined></v-autocomplete>
                        </v-col>
                    </v-row>
                    <button type="submit" class="btn btn-block btn-primary text-white">
                       <v-icon color="white">mdi-magnify</v-icon> Buscar cajas aperturadas
                    </button>
                </form>
                </v-col>
                <v-col cols="12">
                    <h5>Resultados de búsqueda</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped table-sm">
                            <thead style="background-color: #0c3d5b; color: white;">
                                <tr>
                                    <th class="text-center">ID</th>
                                    <th class="text-center">Caja</th>
                                    <th class="text-center">Usuario</th>
                                    <th class="text-center">F. Apertura</th>
                                    <th class="text-center">F. Cierre</th>
                                    <th class="text-center">-</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr v-if="reportes === null">
                                    <th colspan="7" class="text-center">Sin resultados para búsqueda.</th>
                                </tr>
                                <tr v-else v-for="(reporte, i) in reportes" :key="i">
                                    <td class="text-center">{{ reporte.id }}</td>
                                    <td class="text-center">{{ reporte.caja }}</td>
                                    <td class="text-center">{{ reporte.usuario }}</td>
                                    <td class="text-center">{{ reporte.faper }}</td>
                                    <td class="text-center">{{ reporte.fcierre }}</td>
                                    <td class="text-center">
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
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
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
