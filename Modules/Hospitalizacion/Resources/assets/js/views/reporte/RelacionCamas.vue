<template>
    <v-card class="elevation-0">
        <v-card-subtitle>
                <fieldset>
                    <legend class="full-width">
                        <v-row dense no-gutters justify="space-between">
                            <v-col cols="auto">
                                <v-chip small label outlined>
                                    <v-icon left small>mdi-bed</v-icon>
                                    RELACIÓN DE CAMAS EN HOSPITALIZACIÓN
                                </v-chip>
                            </v-col>
                        </v-row>
                    </legend>
                </fieldset>
        </v-card-subtitle>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" sm="6" md="4">
                    <v-autocomplete
                        dense outlined clearable hide-details
                        v-model="servicioSeleccionado"
                        :items="servicios"
                        label="Servicio de análisis"
                        item-value="IdServicio"
                        item-text="DescripcionLarga"
                        :disabled="totalServiciosCheckBox"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="12" sm="6" md="4" class="mt-3">
                                    <input type="checkbox" v-model="totalServiciosCheckBox" id="labelTotalServicios">
                                    <label for="labelTotalServicios">Mostrar camas de todos los servicios</label>
                                </v-col>

                <v-col cols="12" sm="12" md="2">
                    <v-btn color="primary" :block="$vuetify.breakpoint.smAndDown" @click="generarReporte">
                        <v-icon>mdi-file-document</v-icon>Generar reporte
                    </v-btn>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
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
