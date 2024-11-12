<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent>
        <v-card outlined>
            <v-card-subtitle class="d-flex py-2">
                <v-icon left>mdi-timeline</v-icon>
                HISTORIAL ATENCIONES
                <v-spacer></v-spacer>
                <v-btn icon x-small @click="dialog = false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-subtitle>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pl-0">
                <v-timeline align-top dense>
                    <!-- <v-timeline-item v-if="evolucion.RecetasFarm.length > 0" v-for="(evolucion, key) in evoluciones" -->
                    <v-timeline-item color="#fcb32c">
                        <v-expansion-panels>
                            <v-expansion-panel>
                                <v-expansion-panel-header>
                                    <v-row class="pt-1">
                                        <v-col cols="12" sm="3">
                                            <!-- <strong>{{ evolucion.Fecha | moment('DD/MM/YYYY HH:mm A') }}</strong> -->
                                            <strong> Fecha</strong>
                                            <!-- <strong>Fecha: {{ apiData.fecha_hora }}</strong> -->

                                        </v-col>
                                        <v-col cols="12" sm="9">
                                            <!-- {{ evolucion.Medico }} -->
                                            Servicios
                                            <!-- <v-chip small dark color="purple lighten-3"
                                               >
                                                actual
                                            </v-chip> -->
                                        </v-col>
                                    </v-row>
                                </v-expansion-panel-header>
                                <v-expansion-panel-content>
                                    <table class="table table-sm" style="font-size: .68rem">

                                        <!-- <tbody v-for="receta in evolucion.RecetasFarm"> -->
                                        <tbody>
                                            <tr>
                                                <td colspan="7" class="text-center" style="border: none;">
                                                    <em>ANAMNESIS</em></td>
                                            </tr>
                                            <tr class="text-center" style="background-color: #f1f1f1">
                                                <th colspan="3">MOTIVO CONSULTA</th>
                                                <th colspan="2">RELATO</th>
                                                <th colspan="3">TIEMPO ENFERMEDAD</th>

                                            </tr>
                                            <tr style="font-size: .83rem">
                                                <td colspan="6"></td>
                                                <td class="text-center"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="7" class="text-center" style="border: none;">
                                                    <em>ANTECEDENTES</em></td>
                                            </tr>
                                            <tr class="text-center" style="background-color: #f1f1f1">
                                                <th>ALÉRGICOS</th>
                                                <th>FAMILIARES</th>
                                                <th>OBSTETRICOS</th>
                                                <th>OTROS</th>
                                                <th>PATOLÓGICOS</th>
                                                <th colspan="3">QUIRÚRGICOS</th>
                                            </tr>
                                            <tr style="font-size: .83rem">
                                                <td colspan="6"></td>
                                                <td class="text-center"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="7" class="text-center" style="border: none;"  ><em>SIGNOS
                                                        VITALES</em></td>
                                            </tr>
                                            <tr v-if="apiData && apiData.length > 0" class="text-center" style="background-color: #f1f1f1">
                                                <th>FC </th>
                                                <th>FR</th>
                                                <th>PESO</th>
                                                <th>PRESIÓN</th>
                                                <th>PULSO</th>
                                                <th>SATO2</th>
                                                <th>TALLA</th>
                                                <th>TEMP</th>
                                            </tr>
                             
                                            <!-- Recorrer cada objeto en apiData para mostrar los signos vitales -->
                                            <tr v-for="(entry, index) in apiData" :key="entry.id" style="font-size: .83rem">
                                                <td>{{ entry.signos_vitales.fc }}</td>
                                                <td>{{ entry.signos_vitales.fr }}</td>
                                                <td>{{ entry.signos_vitales.peso }}</td>
                                                <td>{{ entry.signos_vitales.presion }}</td>
                                                <td>{{ entry.signos_vitales.pulso }}</td>
                                                <td>{{ entry.signos_vitales.sato2 }}</td>
                                                <td>{{ entry.signos_vitales.talla }}</td>
                                                <td>{{ entry.signos_vitales.temp }}</td>
                                            </tr>

                                            <tr>
                                                <td colspan="7" class="text-center" style="border: none;"><em>EXAMEN
                                                        FISICO</em></td>
                                            </tr>
                                            <tr class="text-center" style="background-color: #f1f1f1">
                                                <th>ABDOMEN</th>
                                                <th>CARDIOVASCULAR</th>
                                                <th>GENERAL</th>
                                                <th>GENITOURINARIO</th>
                                                <th>LOCOMOTOR</th>
                                                <th>NEUROLÓGICO</th>
                                                <th>OTROS</th>
                                                <th>RESPIRATORIO</th>

                                            </tr>
                                            <tr style="font-size: .83rem">
                                                <td colspan="6"></td>
                                                <td class="text-center"></td>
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
            loading: false,
            apiData: [],
            token: localStorage.getItem('token'),
            idsolicitud: localStorage.getItem('idsolicitud'),
            // observaciones: null,
            // codigo_asegurado: null,
            // signos_vitales: null,
            // anamnesis: {},
            // antecedentes: {},
            signosVitales: {},
            // examenFisico: {},
        }

    },
    mounted() {
    },
    methods: {

        open() {
            this.dialog = true
            this.generarAtencion()
        },
 
        async generarAtencion() {
            try {
                this.loading = true;
                const response = await axios.post('/externa/datos-antencion', {
                    token: this.token,
                    idsolicitud: this.idsolicitud
                });
                const data = response.data;
                this.apiData = data.data;
                
                // console.log('apiData', this.apiData)
                console.log('data', data.data)
 
                // Aquí asigna los datos específicos a propiedades del componente si es necesario
                // this.anamnesis = this.apiData.anamnesis || {};
                // this.antecedentes = this.apiData.antecedentes || {};
                // this.signosVitales = this.apiData.signos_vitales || {};
                // this.observaciones =    this.apiData.observaciones
                // this.codigo_asegurado = this.apiData.codigo_asegurado
                // this.examenFisico = this.apiData.examen_fisico || {};

            } catch (error) {
                this.$toast('error', 'Ocurrió un error al consultar el historial de atenciones');
                console.error("Error:", error);
            } finally {
                this.loading = false;
            }
        },

    }
}
</script>

<style>
</style>
