<template>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <v-row>
                    <v-col cols="12" class="pb-0">
                        <h4>Reporte: ICI DIARIO</h4>
                        <hr class="mb-1 pb-1">
                        <div class="alert alert-info pb-0">
                            <ul>
                                <li>
                                    El reporte se genera de manera automática a la 12:00 AM (00:00 hrs) con información del día anterior.
                                </li>
                                <li>
                                    ICI Diario opera de la misma forma que un ICI mensual. Eso quiere decir que en cuanto anulaciones, solamente podrá realizarse el mismo día de registro de la receta. Si se tuviera que realizar una anulación días posteriores, deberá usarse la opción devolución por paciente o ajuste de inventario respectivamente.
                                </li>
                                <li>
                                    Si hay anulaciones fuera de la fecha, el sistema corregirá y ajustará el saldo inicial con el saldo anterior y tomará las anulaciones como ingresos, marcando el registro como corregido (solo a nivel del reporte ICI Diario).
                                </li>
                                <li>
                                    Información ICI Diario generada desde 24/05/2021.
                                </li>
                            </ul>

                        </div>

                    </v-col>
                </v-row>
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
                        <span class="mdi mdi-file-excel"></span> Generar reporte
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
    computed:
    {
    },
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
