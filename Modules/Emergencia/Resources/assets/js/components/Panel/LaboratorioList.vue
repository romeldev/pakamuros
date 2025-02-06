
<template>
    <div>
        <v-btn icon small @click="open()" title="LABORATORIO">
            <v-icon color="#f0f8ff" left>mdi-flask</v-icon>
            <!--v-icon left>mdi-history</v-icon-->
        </v-btn>
        <v-dialog v-model="dialog" width="700" scrollable persistent>
        <v-card outlined>
            <v-card-subtitle class="d-flex py-2">
                <v-icon left>mdi-timeline</v-icon>
                HISTORIAL LABORATORIO
                <v-spacer></v-spacer>
                <v-btn icon x-small @click="dialog = false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-subtitle>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pl-0">
                <v-timeline align-top dense>
                    <v-timeline-item 
                    v-for="(item, index) in items" 
                    :key="item.Id || index" 
                        small
                        >
                        <v-expansion-panels>
                            <v-expansion-panel>
                                <v-expansion-panel-header>
                                    <v-row class="pt-1">
                                        <v-col cols="12" sm="3">
                                            <strong>{{ item.FechaCreacion | moment("DD/MM/YYYY HH:mm") }}</strong>
                                        </v-col>
                                        <v-col cols="12" sm="9">
                                            <span></span>
                                            <!-- <v-chip small dark color="purple lighten-3"
                                               >
                                              
                                                actual
                                            </v-chip> -->
                                        </v-col>
                                    </v-row>
                                </v-expansion-panel-header>
                            <v-expansion-panel-content>
                                <table class="table table-sm" style="font-size: .78rem">
                                    <tbody>
                                        <tr><td colspan="7" class="text-center" style="border: none;"></td></tr>
                                        <tr class="text-center" style="background-color: #f1f1f1">
                                            <th>MEDICO</th>
                                            <th>FECHA</th>
                                        </tr>
                                        <tr style="font-size: .83rem">
                                            <!-- <td class="text-center">{{ item.MedicoIngreso || 'No disponible' }}</td> -->
                                        </tr>
                                        <tr class="text-center" style="background-color: #f1f1f1">
                                            <th>SERVICIO</th>
                                        </tr>
                                        <tr style="font-size: .83rem">
                                            <!-- <td class="text-center">{{ item.ServicioIngreso || 'No disponible' }}</td> -->
                                        </tr>
                                    </tbody>
                                </table>
                            </v-expansion-panel-content>
                            </v-expansion-panel>
                        </v-expansion-panels>
                    </v-timeline-item>
                </v-timeline>
            </v-card-text>
        </v-card>
    </v-dialog>
    </div>
</template>

<script>

export default {
    props: {
        IdAtencion: { type: Number },
    },
    data() {
        return {
            icon: 'mdi-history',
            title: 'HISTORIAL DE ATENCIONES',
            apiResource: '/externa/atenciones',
           //apiResource: "/lab/orden",

            loading: false,
            dialog: false,
            FechaIngreso: '', // Declarar la propiedad como reactiva
            key: null, // Declarar "key" como reactiva

            headers: [
            { text: "N°Orden/ Codigo", value: "IdOrdenLaboratorio", width: "4rem" },
            { text: "N°Orden Med.", value: "IdReceta", width: "4rem" },
            { text: "Estados", value: "Estado", width: "5rem", sortable: false },
            { text: "N°Cuenta", value: "IdCuenta", width: "4rem" },
            { text: "N°HC", value: "NroDocumento", sortable: false },
            { text: "N°Archivo", value: "NroHistoriaClinica", sortable: false },
            { text: "Paciente", value: "ApellidosNombres", sortable: false },
            { text: "Sexo/Edad", value: "Sexo", sortable: false },
            { text: "Servicio", value: "DescripcionServicio", sortable: false },
            { text: "Areas", value: "Areas", sortable: false },
            //{ text: "Medic. Tratan.", value: "DescripcionMedicoTratante", sortable: false },
            { text: "Fecha", value: "FechaCreacion", sortable: false },
            { text: "Acciones", value: "actions", sortable: false },

                /*{ text: 'EDAD', value: 'Edad' }, 
                { text: 'PRESION', value: 'Triaje.Presion' },
                { text: 'TALLA', value: 'Triaje.Talla' },
                { text: 'TEMP', value: 'Triaje.Temp' },
                { text: 'PESO', value: 'Triaje.Peso' },
                { text: 'PULSO', value: 'Triaje.Pulso' },
                { text: 'FR', value: 'Triaje.Fr' },
                { text: 'FC', value: 'Triaje.Fc' },
                { text: 'OBS', value: 'Observacion' },*/
            ],

            emerHospi: [2,3],
            ce: 1,
            items: [],
            loadedData: false,


        }
    },

    methods: {

        open() {
            this.dialog = true
            if(!this.loadedData)this.getData()
        },

        close() {
            this.dialog = false
        },
        
        async getData() {
    try {
        this.loading = true;

        // Asegúrate de que `this.id_paciente` tenga el valor correcto
        //const { data } = await axios.get(
          //  `${this.apiResource}/atenciones/${this.id_paciente}/historiall`

            const {data} = await axios.get(`${this,this.apiResource}/${this.id_paciente}/historiall`)

      //  );

        this.items = data.data;
        this.loadedData = true;
    } catch (error) {
        this.$toast('error', 'Ocurrió un error al consultar el historial de atenciones');
    } finally {
        this.loading = false;
    }
},

        printHistoria(IdAtencion) {
            // window.open(`/externa/atenciones/${IdAtencion}/hoja-atencion`, '_blank')
            window.open(`/externa/reportes/${IdAtencion}/formato`, '_blank')
        },

        printEpicrisis(IdAtencion) {
            const url = `/emergencia/atenciones/${IdAtencion}/epicrisis`
            window.open(url,'_blank');
        },
    }
}
</script>

<style scoped>
.data-table >>> thead th {
    background: #124A71 !important;
}
</style>