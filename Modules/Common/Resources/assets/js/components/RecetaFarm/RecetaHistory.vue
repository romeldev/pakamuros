<template>
    <v-dialog v-model="dialog" width="700" scrollable persistent>
        <v-card outlined>
            <v-card-subtitle class="d-flex py-2">
                <v-icon left>mdi-timeline</v-icon>
                HISTORIAL RECETAS
                <v-spacer></v-spacer>
                <v-btn icon x-small @click="dialog = false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-subtitle>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pl-0">
                <v-timeline align-top dense>
                    <v-timeline-item v-if="evolucion.RecetasFarm.length > 0" v-for="(evolucion, key) in evoluciones"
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
                                    <table class="table table-sm" style="font-size: .78rem">

                                        <tbody v-for="receta in evolucion.RecetasFarm">
                                            <tr><td colspan="7" class="text-center" style="border: none;"><em>RECETA N° {{ receta.IdReceta }}</em></td></tr>
                                            <tr class="text-center" style="background-color: #f1f1f1" v-if="receta.Detalles.some(x => x.TipoProducto==0)">
                                                <th>MEDICAMENTOS</th>
                                                <th>VIA</th>
                                                <th>DOSIS</th>
                                                <th>UM</th>
                                                <th>FREC.</th>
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
                                            <tr class="text-center" style="background-color: #f1f1f1" v-if="receta.Detalles.some(x => x.TipoProducto==1)">
                                                <th colspan="6">INSUMOS</th>
                                                <th>CANT</th>
                                            </tr>
                                            <tr v-for="det in receta.Detalles.filter(x => x.TipoProducto==1)" style="font-size: .83rem">
                                                <td colspan="6">{{ det.Nombre }}</td>
                                                <td class="text-center">{{ det.Cantidad }}</td>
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
