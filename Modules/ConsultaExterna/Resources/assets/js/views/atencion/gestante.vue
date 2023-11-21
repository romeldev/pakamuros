<template>
    <v-card tile flat>
        <v-tabs v-model="tab"
            centered
            dark
            background-color="cyan"
        >
            <v-tabs-slider color="yellow"></v-tabs-slider>

            <v-tab href="#tab-general">
                General
            </v-tab>

            <v-tab href="#tab-control" v-if="consulta.EsControlGestante">
                Control
            </v-tab>
        </v-tabs>

        <v-tabs-items v-model="tab">
            <v-tab-item value="tab-general">
                <v-row class="mt-1">
                    <v-col cols="12" md="6">
                        <GestantePeriodo />
                    </v-col>
                    <v-col cols="12" md="6">
                        <v-row>
                            <v-col cols="12" md="6">
                                <GraficoAlturaUterina :dataset="auDataset" />
                            </v-col>
                            <v-col cols="12" md="6">
                                <GraficoIncrementoPeso :dataset="ipDataset" />
                            </v-col>
                        </v-row>
                    </v-col>
                    
                </v-row>
            </v-tab-item>
            <v-tab-item value="tab-control" v-if="consulta.EsControlGestante">
                <GestanteControl :menuTab="tab" />
            </v-tab-item>
        </v-tabs-items>
    </v-card>

</template>

<script>
import GestanteControl from '../../components/Anamnesis/Gestante/GestanteControl.vue'
import GestantePeriodo from '../../components/Anamnesis/Gestante/GestantePeriodo.vue'
import GraficoAlturaUterina from '../../components/Anamnesis/Gestante/GraficoAlturaUterina.vue'
import GraficoIncrementoPeso from '../../components/Anamnesis/Gestante/GraficoIncrementoPeso.vue'

import { mapState } from 'vuex';

export default {
    components: {
        GestanteControl,
        GestantePeriodo,
        GraficoAlturaUterina,
        GraficoIncrementoPeso,
    },

    data() {
        return {
            tab: 'tab-general',
            semanas: Array.from({length: 27}, (v, i) => i + 13),
        }
    },

    async mounted() {
        await this.$store.dispatch('externa/atencion/getGestantePeriodo')
    },

    computed: {
        auDataset() {
            let data = [];

            for (let i = 0; i < this.semanas.length; i++) {
                let semana = this.semanas[i];
                let control = this.controles.find(c => c.EgSem === semana);
                let altura = control ? control.AlturaUterina : null;
                data.push(altura);
            }

            return {
                lineTension: 0,
                radius: 3,
                label: 'ALTURA',
                data: data,
                fill: false,
                borderColor: '#E35968',
                backgroundColor: 'rgba(51, 215, 255, 0.2)',
                pointBackgroundColor: '#E35968',
                borderWidth: 1,
                spanGaps: true,
            }
        },

        ipDataset() {
            let data = [];
            let pesos = [];
            let primerPeso = null;

            for (let i = 0; i < this.semanas.length; i++) {
                let semana = this.semanas[i];
                let control = this.controles.find(c => c.EgSem === semana);
                let peso = control ? (control.PesoMadre ||null) : null;
                pesos.push(peso);
            }

            for (let i = 0; i < pesos.length; i++) {
                let peso = pesos[i];
                if(peso!=null) {
                    primerPeso = peso;
                    break;
                }
            }

            for(let i = 0; i < pesos.length; i++) {
                let peso = pesos[i];
                if(peso!=null && primerPeso!=null) {
                    data.push(peso - primerPeso);
                } else {
                    data.push(null);
                }
            }
            // console.log('primer peso', primerPeso, pesos, data)
            return {
                lineTension: 0,
                radius: 3,
                label: 'PESO',
                data: data,
                fill: false,
                borderColor: '#E35968',
                backgroundColor: 'rgba(51, 215, 255, 0.2)',
                pointBackgroundColor: '#E35968',
                borderWidth: 1,
                spanGaps: true,
            }
        },

        ...mapState({
            periodo: state => state.externa.atencion.gestantePeriodo,
            controles: state => state.externa.atencion.gestanteControles || [],
            consulta: state => state.externa.atencion.consulta,
        }),
    },
}
</script>

<style>

</style>