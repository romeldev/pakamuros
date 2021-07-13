<template>
    <div class="container">
        <v-row>
            <v-col cols="12">
                <h4>Reporte: Consumo por paciente (farmacia)</h4>
                <hr class="mb-1 pb-1">

                <v-row>
                    <v-col cols="12">
                        <fieldset class="border pl-2 pr-2">
                            <legend class="w-auto">
                                Seleccione al paciente
                            </legend>

                            <v-row class="mt-0 pt-0">
                                <v-col cols="12" md="3">
                                    <v-text-field label="N° HC" v-model="paciente.NroHistoriaClinica" readonly></v-text-field>
                                </v-col>

                                <v-col cols="12" md="8">
                                    <v-text-field label="Apellidos y nombres del paciente" v-model="paciente.ApellidosNombres" readonly></v-text-field>
                                </v-col>

                                <v-col cols="12" md="1">
                                    <v-btn block color="dark" @click="dialogPaciente = true"> <v-icon>mdi-account-search</v-icon></v-btn>
                                </v-col>
                            </v-row>

                        </fieldset>
                    </v-col>
                </v-row>

                <v-row>
                    <v-col md="6" cols="12">
                        <fieldset class="border pl-2">
                            <legend class="w-auto">
                                <input type="radio" name="radio_opcion" id="radio_fecha" value="buscar_fecha" v-model="parametros.tipo_busqueda">&nbsp;<label for="radio_fecha">Filtrar por fechas</label>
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
                                                <v-col cols="12" lg="6">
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

                                                <v-col cols="12" lg = "6">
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
                        <fieldset class="border pl-2 pr-2">
                            <legend class="w-auto">
                                <input type="radio" name="radio_opcion" id="radio_cuenta" value="buscar_cuenta" v-model="parametros.tipo_busqueda">&nbsp;<label for="radio_cuenta">Filtrar por N° de cuenta</label>
                            </legend>
                            <v-row class="mt-0 pt-0">

                                <v-col cols="12" lg="5">
                                    <v-text-field label="N° Cuenta" v-model="atencion.IdAtencion" readonly></v-text-field>
                                </v-col>

                                <v-col cols="12" lg="5">
                                    <v-text-field label="Plan financiamiento" v-model="atencion.fuente_financiamiento.Descripcion" readonly></v-text-field>
                                </v-col>

                                <v-col cols="12" lg="2">
                                    <v-btn block color="dark" @click="seleccionarCuenta"> <v-icon dark>mdi-folder-search</v-icon></v-btn>
                                </v-col>
                            </v-row>
                        </fieldset>
                    </v-col>
                </v-row>
            </v-col>
        </v-row>

        <v-row class="mt-0 pt-0">
            <v-col cols="12" md="6">
                <fieldset class="border pl-2">
                    <legend class="w-auto">
                        <input type="checkbox" v-model="parametros.filtro_ginecologia" id="label_filtro_ginecologia">
                        <label for="label_filtro_ginecologia"> &nbsp; Buscar perfil</label>
                    </legend>

                    <v-select :disabled="!parametros.filtro_ginecologia"></v-select>
                </fieldset>
            </v-col>

            <v-col cols="12" md="6" class="align-self-center">
                <v-btn block color="primary">       <v-icon dark>
                    mdi-eye
                </v-icon>
                    &nbsp; Ver reporte</v-btn>

                <v-btn block color="deep-dark" class="mt-2">       <v-icon dark>
                    mdi-file-pdf
                </v-icon>
                    &nbsp; Generar PDF</v-btn>
            </v-col>
        </v-row>

        <v-row>
            <v-col cols="12" class="pb-0">
                <v-card>
                    <v-card-title>
                        <h6>Resultados de búsqueda</h6>
                    </v-card-title>

                    <v-data-table
                        dense
                        :headers="cabeceraConsumo"
                        :items="listadoConsumo"
                        :items-per-page="5"
                    ></v-data-table>
                </v-card>
            </v-col>
        </v-row>

        <modal-paciente
            :showModal.sync="dialogPaciente"
            :return.sync="paciente"
        ></modal-paciente>

        <modal-atencion
            :showModal.sync="dialogAtencion"
            :searchParam="paciente.IdPaciente"
            :return.sync="atencion"
        ></modal-atencion>

    </div>
</template>

<script>
import ModalPaciente from "./ModalPaciente";
import ModalAtencion from "./ModalAtencion";

export default {
    name: "ReporteConsumoPaciente",
    components: {
        ModalPaciente,
        ModalAtencion,

    },
    data: () => ({
        // Paciente
        paciente: {
            ApellidosNombres: null,
            DireccionDomicilio: null,
            FechaNacimiento: null,
            IdPaciente: null,
            IdTipoSexo: null,
            NroDocumento: null,
            NroHistoriaClinica: null,
        },
        dialogPaciente: false,

        // Atencion
        atencion: {
            Edad: null,
            FechaEgreso:null,
            FechaIngreso:null,
            HoraEgreso:null,
            HoraIngreso:null,
            IdAtencion:null,
            IdCuentaAtencion:null,
            IdFuenteFinanciamiento:null,
            IdMedicoIngreso:null,
            IdServicioIngreso:null,
            IdTipoServicio:null,
            fuente_financiamiento: {
                Descripcion: null,
                IdFuenteFinanciamiento: null
            }
        },
        dialogAtencion: false,

        // Tabla resultados

        loading: false,
        cajas: null,
        reportes: null,
        parametros: {
            tipo_busqueda: "buscar_fecha",
            filtro_ginecologia: false,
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

            cabeceraConsumo()
            {
                return [
                    {
                        text: "Código",
                        align: "start",
                        sortable: true,
                        value: "codigo",
                    },
                    {text: "Producto", value: "cantidad"},
                    {text: "Cantidad", value: "PrecPond"},
                    {text: "P.U", value: "Importe"},
                    {text: "Total", value: "Importe"},
                    {text: "Diagnóstico", value: "Codigo"},
                ]
            }
        },
    mounted() {
        this.inicializar();
    },
    methods: {
        inicializar()
        {
        },

        seleccionarCuenta()
        {
            if(this.paciente.IdPaciente == undefined)
            {
                alert("Por favor seleccione al paciente primero.");
                this.dialogPaciente = true;
                return;
            }
            this.parametros.tipo_busqueda = "buscar_cuenta";
            this.dialogAtencion = true;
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
