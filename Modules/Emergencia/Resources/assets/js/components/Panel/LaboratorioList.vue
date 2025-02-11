
<template>
    <div>
        <v-btn icon small @click="open()" title="LABORATORIO">
            <v-icon color="#f0f8ff" left>mdi-flask</v-icon>
            <!--v-icon left>mdi-history</v-icon-->
        </v-btn>
        <v-dialog v-model="dialog" width="800" scrollable persistent>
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
                        <v-timeline-item v-for="(item, index) in items" :key="item.Id || index" small>
                            <v-expansion-panels>
                                <v-expansion-panel>
                                    <!-- <v-expansion-panel-header>
                                        <v-row class="pt-1">
                                            <v-col cols="12" sm="3">
                                                <strong>{{ item.FechaCreacion | moment("DD/MM/YYYY HH:mm") }}</strong>
                                            </v-col>
                                            <v-col cols="12" sm="9">
                                                {{ item.DescripcionMedicoTratante }}
                                            </v-col>
                                          
                                            <v-chip class="ma-2 py-0 my-0" v-if="item.TipoServicio != null" label
                                                x-small :color="item.TipoServicio.Color">
                                                <b>{{ item.TipoServicio?.Descripcion }}</b>
                                            </v-chip>
                                        </v-row>
                                    </v-expansion-panel-header> -->
                                    <v-expansion-panel-header>
                                        <v-row class="pt-1">
                                            <v-col cols="12" sm="2">
                                                <strong>{{ item.FechaCreacion | moment('DD/MM/YYYY HH:mm') }}</strong>
                                            </v-col>
                                            <v-col cols="12" sm="10">
                                                {{ item.DescripcionMedicoTratante }}
                                                <v-chip class="ma-2 py-0 my-0" v-if="item.TipoServicio != null" label
                                                    x-small :color="item.TipoServicio.Color">
                                                    <b>{{ item.TipoServicio?.Descripcion }}</b>
                                                </v-chip>
                                            </v-col>
                                        </v-row>
                                    </v-expansion-panel-header>
                                    <v-expansion-panel-content>
                                        <v-expansion-panels multiple>
                                            <v-expansion-panel v-for="(area, aIndex) in item.Areas || []" :key="aIndex">
                                                <v-expansion-panel-header>
                                                    <strong>{{ area.Nombre || 'Área Desconocida' }}</strong>
                                                </v-expansion-panel-header>
                                                <v-expansion-panel-content>
                                                    <!-- ITERAR SOBRE LOS EXÁMENES DENTRO DE CADA ÁREA -->
                                                    <div v-for="(examen, eIndex) in area.Examenes || []" :key="eIndex">
                                                        <!-- TÍTULO DEL EXAMEN -->
                                                        <!-- <strong>{{ examen.Descripcion }}</strong> -->
                                                        <em>{{ examen.Descripcion }}</em>
                                                        <table class="table table-sm mt-2" style="font-size: .78rem">
                                                            <thead>
                                                                <tr style="background-color: #f1f1f1">
                                                                    <th>DESCRIPCIÓN</th>
                                                                    <th>RESULTADO</th>
                                                                    <th>MEDIDA</th>
                                                                    <th>VALOR REF.</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr v-for="(prueba, pIndex) in examen.Pruebas || []"
                                                                    :key="pIndex">
                                                                    <td :class="prueba.ColorResultado">{{
                                                                        prueba.Descripcion }}</td>
                                                                    <td :class="prueba.ColorResultado">{{
                                                                        prueba.Resultado }}</td>
                                                                    <td :class="prueba.ColorResultado">{{ prueba.Medida
                                                                        }}</td>
                                                                    <td :class="prueba.ColorResultado">{{
                                                                        prueba.ValorReferencia }}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </v-expansion-panel-content>
                                            </v-expansion-panel>
                                        </v-expansion-panels>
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
            // apiResource: '/lab/orden',
            apiResource: '/externa/atencioness',


            loading: false,
            dialog: false,
            key: null, // Declarar "key" como reactiva

            headers: [
            { text: '', value: 'actions', width: 60, align: 'center' },
                { text: 'FechaCreacion', value: 'FechaCreacion' },
                { text: 'DescripcionMedicoTratante', value: 'DescripcionMedicoTratante' },
                { text: 'NombreAreas', value: 'NombreAreas' },
                { text: 'Descripcion', value: 'Descripcion' },
                { text: 'Resultado', value: 'Resultado' },
                { text: 'DescripcionExamenes', value: 'DescripcionExamenes' },
                
          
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
                this.loading = true
                const {data} = await axios.get(`${this,this.apiResource}/${this.IdAtencion}/historiall`)
                this.items = data.data
                this.loadedData = true
                
                //await this.$store.dispatch('externa/atencion/getHistorial')
            } catch (error) {
                this.$toast('error', 'Ocurrio un error al consultar el historial de atenciones')
            } finally {
                this.loading = false
            }
        },
 
    }
}
</script>

<style scoped>
.data-table >>> thead th {
    background: #124A71 !important;
}
.red--text {
    color: red !important;
}
.indigo--text {
    color: blue !important;
}
.black--text {
    color: black !important;
}
</style>