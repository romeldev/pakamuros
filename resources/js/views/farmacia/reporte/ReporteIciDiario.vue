<template>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <v-row>
                    <v-col cols="8" class="pb-0">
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
                    <v-col cols="4" class="pb-0">
                        <form @submit.prevent="generarReporte">
                            <v-date-picker
                                v-model="parametros.fecha"
                                full-width
                                color="blue"
                                class="mt-4"
                                min="2021-05-24"
                                :max="maximaFecha"
                            ></v-date-picker>

                            <button type="submit" class="btn btn-block btn-primary text-white">
                                <span class="mdi mdi-file-excel"></span> Generar reporte
                            </button>
                        </form>
                    </v-col>
                </v-row>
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
        maximaFecha() {
            let fecha = new Date();
            fecha.setDate(fecha.getDate() - 1);
            return fecha.toISOString().substr(0, 10);
        }
    },
    mounted() {
        this.inicializar();
    },
    methods: {
        inicializar()
        {
            let fecha = new Date();
            fecha.setDate(fecha.getDate() -1);
            this.parametros.fecha = fecha.toISOString().substr(0, 10);
        },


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
