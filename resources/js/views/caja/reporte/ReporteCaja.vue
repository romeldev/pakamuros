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
                                <v-autocomplete v-model="cajaSelected" :items="cajas" label="Seleccione Caja" item-text="Descripcion" item-value="IdCaja" dense
                                    hidden-details outlined clearable></v-autocomplete>
                            </v-col>
                        </v-row>
                        <button type="submit" class="btn btn-block btn-primary text-white">
                            Generar reporte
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
                                    <th class="text-center" colspan="6">Sin resultados para búsqueda.</th>
                                </tr>
                                <tr v-else v-for="(reporte, i) in reportes" :key="i">
                                    <td class="text-center">{{ reporte.id }}</td>
                                    <td class="text-center">{{ reporte.caja }}</td>
                                    <td class="text-center">{{ reporte.usuario }}</td>
                                    <td class="text-center">{{ reporte.faper }}</td>
                                    <td class="text-center">{{ reporte.fcierre }}</td>
                                    <td class="text-center">
                                        <a class="btn btn-primary btn-sm text-white"
                                            :href="`/caja/reporte_diario_caja/${cajaSelected}/${txtFecha}`" target="_blank"><i
                                                class="fa fa-file-pdf error"></i></a>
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
