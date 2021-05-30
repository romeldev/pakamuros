<template>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h3>Reporte ICI Diario</h3>
                <hr />
                <form @submit.prevent="generarReporte">
                    <v-row>
                        <v-col cols="auto">
                            <div class="form-group">
                                <div class="input-group">
                  <span
                      class="input-group-text"
                      style="width: 150px !important"
                      id="input-date"
                  >Fecha consulta:
                  </span>
                                    <v-text-field
                                        class="form-control my-0 py-0"
                                        name="txtFecha"
                                        type="date"
                                        v-model="parametros.fecha"
                                    ></v-text-field>
                                </div>
                            </div>
                        </v-col>
                    </v-row>
                    <button type="submit" class="btn btn-block btn-primary text-white">
                        Generar reporte
                    </button>
                </form>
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
        parametros: {
            fecha: new Date().toISOString().substr(0, 10),
        },
        errors: null,
    }),
    watch: {},
    mounted() {},
    methods: {
        generarReporte() {
            let p = this.parametros;
            let query = "?";
            if (p.fecha === null) {
                this.toastError("Las fechas son obligatorias");
                return;
            }
            query = query+`fecha=${p.fecha}`
            window.open(
                `/farmacia/reporte/ici_diario/${query}`,
                "_blank"
            );
        },
        swalMessage(msg, title = "Advertencia!", icon = "warning") {
            Swal.fire({
                title: title,
                text: msg,
                icon: icon,
                confirmButtonText: "OK",
            });
        },
    },
};
</script>

<style></style>
