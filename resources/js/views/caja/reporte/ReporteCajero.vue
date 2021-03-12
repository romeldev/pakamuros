<template>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h3>Reporte diario de por cajero</h3>
                <hr/>
                <form @submit.prevent="buscarReportes">
                    <div class="form-group">
                        <label for="txtFecha">Seleccione fecha de apertura de caja</label>
                        <input type="date" class="form-control" name="txtFecha" v-model="txtFecha"/>
                    </div>

                    <div class="form-group">
                        <label for="txtIdCajero">Seleccione cajero</label>
                        <select class="form-control" name="txtIdCajero" v-model="cajeroSelected">
                            <option v-for="(cajero, i) in cajeros" :key="i" :value="cajero.id">
                                {{ cajero.value }}
                            </option>
                        </select>
                    </div>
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
                                <a
                                    class="btn btn-primary btn-sm text-white"
                                    :href="`/caja/reporte_diario_cajero/${reporte.id}/a4`"
                                    target="_blank"
                                ><i class="fa fa-file-pdf error"></i
                                ></a>
                                <a
                                    class="btn btn-primary btn-sm text-white"
                                    :href="`/caja/reporte_diario_cajero/${reporte.id}/ticket`"
                                    target="_blank"
                                ><i class="fas fa-receipt"></i
                                ></a>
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
        cajeros: null,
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
        //this.$store.dispatch("can", "GestionCaja");
        this.initialize();
    },
    methods: {
        initialize() {
            this.loading = true;
            axios.post("/api/caja/cajeros").then(({data}) => {
                if (data.message === "OK") {
                    this.cajeros = data.cajeros;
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
                .then(({data}) => {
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
