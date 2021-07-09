<template>
    <div class="container">
        <v-row>
            <v-col cols="12">
                <h4>Reporte: Consumo por paciente (farmacia)</h4>
                <hr class="mb-1 pb-1">

                <v-row>
                    <v-col md="6" cols="12">
                        <fieldset class="border pl-2">
                            <legend class="w-auto">
                                <input type="radio" name="radio_opcion" id="radio_fecha">&nbsp;<label for="radio_fecha">Filtrar por fechas</label>
                            </legend>
                                    <v-dialog
                                        ref="dialog"
                                        v-model="modal"
                                        :return-value.sync="date"
                                        persistent
                                        width="290px"
                                    >
                                        <template v-slot:activator="{ on, attrs }">
                                            <div class="row">
                                                <v-col cols="12" md="6">
                                                    <v-text-field
                                                        v-model="fechaInicio"
                                                        type="date"
                                                        label="Fecha de inicio"
                                                        prepend-icon="mdi-calendar"
                                                        readonly
                                                        v-bind="attrs"
                                                        v-on="on"
                                                    ></v-text-field>
                                                </v-col>

                                                <v-col cols="12" md = "6">
                                                    <v-text-field
                                                        v-model="fechaFin"
                                                        type="date"
                                                        label="Fecha de fin"
                                                        prepend-icon="mdi-calendar"
                                                        readonly
                                                        v-bind="attrs"
                                                        v-on="on"
                                                    ></v-text-field>
                                                </v-col>
                                            </div>
                                        </template>
                                        <v-date-picker
                                            v-model="dates"
                                            range
                                        >
                                            <v-spacer></v-spacer>
                                            <v-btn
                                                text
                                                color="primary"
                                                @click="modal = false"
                                            >
                                                Cancelar
                                            </v-btn>
                                            <v-btn
                                                text
                                                color="primary"
                                                @click="$refs.dialog.save(dates)"
                                            >
                                                OK
                                            </v-btn>
                                        </v-date-picker>
                                    </v-dialog>
                        </fieldset>
                    </v-col>

                    <v-col md="6" cols="12">
                        <fieldset class="border pl-2">
                            <legend class="w-auto">
                                <input type="radio" name="radio_opcion" id="radio_cuenta">&nbsp;<label for="radio_cuenta">Filtrar por N° de cuenta</label>
                            </legend>
                        </fieldset>
                    </v-col>
                </v-row>

            </v-col>
        </v-row>
    </div>
</template>

<script>
export default {
    name: "ReporteConsumoPaciente",
    data: () => ({
        loading: false,
        cajas: null,
        reportes: null,
        parametros: {
            IdAreaLaboratorio: "3",
            filtrarServicio: true,
            servicioId: 249,
            filtrarPaciente: false,
            tipBusSelecOrd: "ApellidosNombres",
            estadoBusSelecOrd: "Todos",
            searchValue: "",
            filtrarFechas: true,
            fechaMenor: new Date().toISOString().substr(0, 10),
            fechaMayor: new Date().toISOString().substr(0, 10),
        },
        menu2: false,
        date: null,
        errors: null,
        modal: false,
        dates: [new Date().toISOString().substr(0, 10), new Date().toISOString().substr(0, 10)],

    }),
    watch: {},
    computed:
        {
            maximaFecha()
            {
                let fecha = new Date();
                fecha.setMonth(fecha.getMonth() -1);
                return fecha.toISOString().substr(0, 7);
            },

            fechaInicio()
            {
                return (this.dates.length >0)?this.dates[0]:null;
            },

            fechaFin()
            {
                return (this.dates.length >1)?this.dates[1]:null;
            },
        },
    mounted() {
        this.inicializar();
    },
    methods: {
        inicializar()
        {
            let fecha = new Date();
            fecha.setMonth(fecha.getMonth() -1);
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
                `/farmacia/reporte/ici_mensual/${query}`,
                "_blank"
            );
        },
    },
};
</script>

<style scoped>

legend {
    font-size: 1em;
}

</style>
