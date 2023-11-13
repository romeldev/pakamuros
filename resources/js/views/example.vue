<template>
    <v-row>
        <v-col cols="12" sm="6">
            <GraficoAlturaUterina :dataset="auDataset"></GraficoAlturaUterina>
        </v-col>
        <v-col cols="12" sm="6">
            <GraficoIncrementoPeso :dataset="ipDataset"></GraficoIncrementoPeso>
        </v-col>
    </v-row>
</template>

<script>
import GraficoAlturaUterina from '../../../Modules/ConsultaExterna/Resources/assets/js/components/Anamnesis/Gestante/GraficoAlturaUterina.vue';
import GraficoIncrementoPeso from '../../../Modules/ConsultaExterna/Resources/assets/js/components/Anamnesis/Gestante/GraficoIncrementoPeso.vue';
export default {
    components: {
        GraficoAlturaUterina,
        GraficoIncrementoPeso,
    },

    data() {
        return {
            auDataset: {
                lineTension: 0,
                radius: 3,
                label: 'ALTURA',
                data: [
                    '9.5',
                    '10',
                    '14',
                    null,
                    null,
                    null,
                    '16',
                    '16',
                    '16.5',
                ],
                fill: false,
                borderColor: '#E35968',
                backgroundColor: 'rgba(51, 215, 255, 0.2)',
                pointBackgroundColor: '#E35968',
                borderWidth: 1,
                spanGaps: true,
            },

            ipDataset: {
                lineTension: 0,
                radius: 3,
                label: 'PESO',
                data: [
                    '3',
                    '2',
                    '2',
                    '2',
                    '1',
                    '1',
                    '1.5',
                    '2.5',
                    '3',
                    '3.5',
                    '4',
                ],
                fill: false,
                borderColor: '#E35968',
                backgroundColor: 'rgba(51, 215, 255, 0.2)',
                pointBackgroundColor: '#E35968',
                borderWidth: 1,
                spanGaps: true,
            },
        }
    },
}
</script>

<style>

</style>