<template>
    <v-dialog v-model="dialog" width="960" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card outlined>
            <v-card-title>
                <v-icon left>mdi-timeline</v-icon>
                HISTORIAL RECETAS
                <v-spacer></v-spacer>
                <v-btn fab dark x-small color="error" @click="dialog = false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pt-0 ml-n8">
                <v-timeline align-top dense>
                    <v-timeline-item v-if="evolucion.RecetasFarm.length > 0" v-for="(evolucion, key) in evoluciones"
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
                                    <v-card class="elevation-2 rounded pt-2">
                                    <div style="max-height: 400px; overflow-y: auto;">
                                    <table class="table table-sm" style="font-size: .78rem">
                                        <tbody v-for="receta in evolucion.RecetasFarm">
                                            <tr><td colspan="7" class="text-center" style="font-weight: bold; border: none;"><em><h5>RECETA N° {{ receta.IdReceta }}</h5></em></td></tr>
                                            <tr class="text-center" style="background-color: #115884; color: white !important;" v-if="receta.Detalles.some(x => x.TipoProducto==0)">
                                                <th>MEDICAMENTOS</th>
                                                <th>VÍA</th>
                                                <th>DOSIS</th>
                                                <th>UM</th>
                                                <th>FREC</th>
                                                <th>DURACIÓN</th>
                                                <th>CANT</th>
                                            </tr>
                                            <tr v-for="det in receta.Detalles.filter(x => x.TipoProducto==0)" style="font-size: .83rem">
                                                <td>{{ det.Nombre }}</td>
                                                <td class="text-center">{{ det.Via }}</td>
                                                <td class="text-center">{{ det.DosisUnitaria }}</td>
                                                <td class="text-center">{{ det.UnidadMedida }}</td>
                                                <td class="text-center">{{ det.Frecuencia }}</td>
                                                <td class="text-center">{{ det.DuracionTratamiento }}</td>
                                                <td class="text-center">{{ det.Cantidad }}</td>
                                            </tr>
                                            <tr class="text-center" style="background-color: #115884; color: white !important;" v-if="receta.Detalles.some(x => x.TipoProducto==1)">
                                                <th colspan="6">INSUMOS</th>
                                                <th>CANT</th>
                                            </tr>
                                            <tr v-for="det in receta.Detalles.filter(x => x.TipoProducto==1)" style="font-size: .83rem">
                                                <td colspan="6">{{ det.Nombre }}</td>
                                                <td class="text-center">{{ det.Cantidad }}</td>
                                            </tr>
                                            
                                        </tbody>
                                    </table>
                                    </div>
                                    </v-card>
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

<style>
</style>
