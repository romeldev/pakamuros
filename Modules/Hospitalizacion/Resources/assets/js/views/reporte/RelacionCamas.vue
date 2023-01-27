<template>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <v-row>
                    <v-col cols="12" class="pb-0">
                        <h4>Reporte: Relación de camas en hospitalización</h4>
                        <hr class="mb-1 pb-1">
                        <fieldset class="border pl-2 pb-2">
                            <legend class="w-auto">
                                <label>Parámetros de búsqueda</label>
                            </legend>


                            <input type="checkbox" v-model="totalServiciosCheckBox" id="labelTotalServicios">
                            <label for="labelTotalServicios">Mostrar camas de todos los servicios</label>

                            <v-autocomplete
                                dense
                                outlined
                                v-model="servicioSeleccionado"
                                :items="servicios"
                                label="Seleccione servicio de análisis"
                                item-value="IdServicio"
                                item-text="DescripcionLarga"
                                :disabled="totalServiciosCheckBox"
                            ></v-autocomplete>

                            <v-btn color="primary" class="d-block" @click="generarReporte">Generar reporte <v-icon>mdi-file-document</v-icon></v-btn>

                        </fieldset>
                    </v-col>
                </v-row>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    data: () => ({
        servicios: [],
        servicioSeleccionado: null,
        totalServiciosCheckBox: false,
    }),
    watch: {},
    computed:
        {},
    mounted() {
        this.inicializar();
    },
    methods: {
        inicializar() {
            this.index();
        },

        index()
        {
            axios.post("/api/hospitalizacion/relacion_camas/index", { servicioSeleccionado: this.servicioSeleccionado})
                .then(({data}) => {
                    this.servicios = data.servicios;
                });
        },

        generarReporte()
        {
            // Validar que se haya seleccionado servicio, o la opcion de checkbox
            if(this.totalServiciosCheckBox === false && this.servicioSeleccionado == null)
            {
                alert("Debe seleccionar el servicio de análisis");
                return;
            }

            let query = `?total_servicios=${this.totalServiciosCheckBox}&servicio_seleccionado=${this.servicioSeleccionado}`;

            window.open(
                `/hospitalizacion/reporte/relacion_camas${query}`,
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

<style scoped>

legend {
    font-size: 1em;
}

</style>
