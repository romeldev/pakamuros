
<template>
    <div>
        <v-btn icon class="hover-underline" @click="open()" title="HISTORIAL DE LABORATORIO">
            <v-icon size="26" color="#f0f8ff">mdi-flask</v-icon>
            <!--v-icon left>mdi-history</v-icon-->
        </v-btn>
        <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
            <v-card outlined :loading="loading">
                <v-card-title>
                    <v-icon left>mdi-timeline</v-icon>
                    HISTORIAL DE LABORATORIO
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="dialog = false">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0"></v-divider>
                <v-card-text>
                    <v-timeline class="ml-n10" align-top dense v-if="items && items.length > 0">
                        <v-timeline-item v-for="(item, index) in items" :key="item.Id || index" small>
                            <v-expansion-panels>
                                <v-expansion-panel :value="index" @click="togglePanel(index)">
                                    <v-expansion-panel-header>
                                        <v-row class="pt-1">

                                            <v-col cols="12" sm="6" md="2">
                                                <strong>{{ item.FechaCreacion | moment('DD/MM/YYYY HH:mm') }}</strong>
                                            </v-col>
                                            <v-col cols="12" sm="6" md="4">
                                                {{ item.DescripcionMedicoTratante }}
                                            </v-col>
                                            <v-col cols="12" sm="6" md="3" class="text-right align-self-center">
                                                <v-chip
                                                    class="d-flex justify-center align-center"
                                                    label outlined x-small style="font-size: 9px;">
                                                    <b>{{ item.DescripcionServicio }}</b>
                                                </v-chip>
                                            </v-col>
                                            <v-col cols="12" sm="6" md="3" class="text-right align-self-center">
                                                <v-chip class="d-flex justify-center align-center"
                                                    v-if="item.TipoServicio != null" label x-small
                                                    :color="item.TipoServicio.Color" style="font-size: 11px !important;">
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
                                                <v-expansion-panel-content style="max-height: 300px; overflow-y: auto;">
                                                    <!-- ITERAR SOBRE LOS EXÁMENES DENTRO DE CADA ÁREA -->
                                                    <div v-for="(examen, eIndex) in area.Examenes || []" :key="eIndex">
                                                        <!-- TÍTULO DEL EXAMEN -->
                                                        <!-- <strong>{{ examen.Descripcion }}</strong> -->
                                                        <em>{{ examen.Descripcion }}</em>
                                                        <div style="overflow-x: auto;">
                                                        <table width="100%" class="table table-sm mt-2 elevation-2" style="font-size: .78rem; min-width: 200px;">
                                                            <thead>
                                                                <tr style="background-color: #358bc6; color: white;">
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
                                                    </div>
                                                </v-expansion-panel-content>
                                            </v-expansion-panel>
                                        </v-expansion-panels>
                                    </v-expansion-panel-content>
                                </v-expansion-panel>
                            </v-expansion-panels>
                        </v-timeline-item>
                    </v-timeline>

                    <v-alert v-else type="error" class="mt-6">
                        No hay datos de historial disponibles.
                    </v-alert>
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
            openPanels: [], // Inicialmente ningún panel expandido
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
        togglePanel(index) {
            if (this.openPanels.includes(index)) {
            this.openPanels = this.openPanels.filter(i => i !== index);  // Cierra
            } else {
            this.openPanels = [...this.openPanels, index];  // Abre
            }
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
.hover-underline:hover {
    text-decoration: underline;
    text-decoration-color: #f0f8ff;
     text-decoration-thickness: 2px;
     text-underline-offset: 4px;
}
/* Contenedor con altura fija y scroll */
.v-expansion-panel-content {
  max-height: 500px;
  overflow-y: auto;
}

/* Encabezado fijo */
.v-expansion-panel-header {
  position: sticky;
  top: 0;
  background: white;
  z-index: 2;
}
</style>
