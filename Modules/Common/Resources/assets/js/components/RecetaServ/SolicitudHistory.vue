<template>
    <v-dialog v-model="dialog" width="700" scrollable persistent>
        <v-card outlined>
            <v-card-subtitle class="d-flex py-2">
                <v-icon left>mdi-timeline</v-icon>
                HISTORIAL SOLICITUDES
                <v-spacer></v-spacer>
                <v-btn icon x-small @click="dialog = false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-subtitle>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pl-0">
                <v-timeline align-top dense>
                    <v-timeline-item v-if="evolucion.RecetasServ.length > 0" v-for="(evolucion, key) in evoluciones_"
                        :key="key"
                        :color="evolucion.IdEvolucion === IdEvolucion ? 'purple lighten-3' : 'teal lighten-3'" small>
                        <v-expansion-panels>
                            <v-expansion-panel>
                                <v-expansion-panel-header>
                                    <v-row class="pt-1">
                                        <v-col cols="12" sm="3">
                                            <strong>{{ evolucion.Fecha | moment('DD/MM/YYYY HH:mm A') }}</strong>
                                        </v-col>
                                        <v-col cols="12" sm="9">
                                            {{ evolucion.Medico }}
                                            <v-chip small dark color="purple lighten-3"
                                                v-if="evolucion.IdEvolucion === IdEvolucion">
                                                actual
                                            </v-chip>
                                        </v-col>
                                    </v-row>
                                </v-expansion-panel-header>
                                <v-expansion-panel-content>
                                    <v-expansion-panels multiple>
                                        <v-expansion-panel v-for="(receta, index) in evolucion.RecetasServ"
                                            :key="index">
                                            <v-expansion-panel-header>
                                                <strong>{{ receta.PuntoCarga }}</strong>
                                            </v-expansion-panel-header>
                                            <v-expansion-panel-content>
                                                <table class="table table-sm" style="font-size: .78rem">
                                                    <thead>
                                                        <tr class="text-center" style="background-color: #f1f1f1">
                                                            <th>NOMBRE</th>
                                                            <th>DX</th>
                                                            <th>CANT</th>
                                                            <th>OBSERVACIONES</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="det in receta.Detalles" style="font-size: .83rem">
                                                            <td>{{ det.Nombre }}</td>
                                                            <td class="text-center">{{ det.DxCIE10 }}</td>
                                                            <td class="text-center">{{ det.Cantidad }}</td>
                                                            <td class="text-center">{{ det.Observaciones }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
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
</template>

<script>
export default {
    props: {
        evoluciones: { type: Array, default: () => [] },
        IdEvolucion: { type: Number },
    },

    data() {

        return {
            dialog: false,
        }

    },

    computed: {

        evoluciones_() {
            return this.evoluciones;
            //return this.evoluciones.sort((a, b) => new Date(a.Fecha) - new Date(b.Fecha));
        },

    },

    methods: {

        open() {
            this.dialog = true
        }

    }
}
</script>

<style scoped>
    .theme--light.v-expansion-panels .v-expansion-panel {
        background-color: transparent !important;
    }

    .v-expansion-panel-content__wrap {
        padding: 0 !important;
    }
</style>
