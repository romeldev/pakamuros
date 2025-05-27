<template>
    <v-dialog v-model="dialog" width="960" scrollable persistent>
        <v-card outlined>
            <v-card-title>
                <v-icon left>mdi-timeline</v-icon>
                HISTORIAL SOLICITUDES
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="dialog = false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pt-0 ml-n8">
                <v-timeline align-top dense>
                    <v-timeline-item v-if="evolucion.RecetasServ.length > 0" v-for="(evolucion, key) in evoluciones"
                        :key="key"
                        :color="evolucion.IdEvolucion === IdEvolucion ? 'purple lighten-3' : 'teal lighten-3'" small>
                        <v-expansion-panels>
                            <v-expansion-panel class="ml-n4">
                                <v-expansion-panel-header>
                                    <v-row class="pt-1">
                                        <v-col cols="12" sm="3">
                                            <strong>{{ evolucion.Fecha | moment('DD/MM/YYYY HH:mm A') }}</strong>
                                        </v-col>
                                        <v-col cols="12" sm="9" class="d-flex justify-end">
                                            {{ evolucion.Medico }}&nbsp;
                                            <v-chip small dark color="purple lighten-3" class="mt-n1"
                                                v-if="evolucion.IdEvolucion === IdEvolucion">
                                                Actual
                                            </v-chip>
                                        </v-col>
                                    </v-row>
                                </v-expansion-panel-header>
                                <v-expansion-panel-content>
                                    <v-expansion-panels multiple>
                                        <v-expansion-panel class="mb-2" v-for="(receta, index) in evolucion.RecetasServ"
                                            :key="index">
                                            <v-expansion-panel-header>
                                                <strong>{{ receta.PuntoCarga }}</strong>
                                            </v-expansion-panel-header>
                                            <v-expansion-panel-content>
                                                <v-card class="elevation-2 rounded">
                                                <div style="max-height: 400px; overflow-y: auto;">
                                                <table class="table table-sm" style="font-size: .78rem">
                                                    <thead>
                                                        <tr class="text-center" style="background-color: #115884; color: white !important;">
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
                                                </div>
                                                </v-card>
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
