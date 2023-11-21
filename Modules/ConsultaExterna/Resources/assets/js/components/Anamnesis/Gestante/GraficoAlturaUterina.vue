<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
        </v-card-subtitle>
        <v-card-text>
                <Chart
                    type="line"
                    :chartOptions="chartOptions"
                    :chartData="chartData"
                    style="position: relative; height:400px;"
                />
        </v-card-text>
    </v-card>
</template>

<script>
import { parse } from 'path';

export default {
    props: {
        dataset: {
            type: Object,
            default: {}
        }
    },
    data() {
        return {
            icon: 'mdi-chart-line',
            title: 'ALTURA UTERINA',

            _chartData: {
                labels: this.semanas,
                datasets: [
                    this.auP10(),
                    this.auP90(),
                    this.dataset,
                ],
            },

            chartOptions: {
                maintainAspectRatio: false,
                responsive: true,
                scales: {
                    yAxes: [{
                        // stacked: true, // Esto apila las áreas
                        ticks: {
                            beginAtZero: false,
                            stepSize: 2,
                            min: 7,
                            max: 37,
                        },

                        // scaleLabel: {
                        //     display: true,
                        //     labelString: 'cm.',
                        // },
                    }],

                    xAxes: [{
                        scaleLabel: {
                            display: true,
                            labelString: 'SEMANAS DE AMENORREA',
                        },
                    }],
                },
            }
        }
    },

    computed: {
        chartData() {
            return {
                labels: Array.from({length: 28}, (v, i) => i + 13),
                datasets: [
                    this.auP10(),
                    this.auP90(),
                    this.dataset,
                ],
            }
        },

        semanas() {
            return Array.from({length: 28}, (v, i) => i + 13);
        },

        dataP10() {
            let data = [];
            for (let i = 0; i < this.semanas.length-1; i++) {
                let semana = this.semanas[i];
                data.push(this.tendenciaP10(semana).toFixed(1).toString());
            }
            return data;
        },

        dataP90() {
            let data = [];
            for (let i = 0; i < this.semanas.length-1; i++) {
                let semana = this.semanas[i];
                data.push(this.tendenciaP90(semana).toFixed(1).toString());
            }
            return data;
        },
    },

    methods: {
        tendenciaP10(x) {
            // y = 0.0002x3 - 0.0172x2 + 1.3894x - 7.4951
            let y = 0.0002 * Math.pow(x, 3) - 0.0172 * Math.pow(x, 2) + 1.3894 * x - 7.4951;
            return y
        },

        tendenciaP90(x) {
            // y = 0.0001x3 - 0.0213x2 + 1.7135x - 5.7152
            let y = 0.0001 * Math.pow(x, 3) - 0.0213 * Math.pow(x, 2) + 1.7135 * x - 5.7152;
            return y
        },

        auP10() {
            // this.dataP10();
            return {
                radius: 0,
                label: 'P10',
                data: this.dataP10,
                // data: [ '8.0', '9.1', '10.0', '11.1', '12.1', '13.1', '14.0', '14.9', '15.7', '16.6', '17.6', '18.4', '19.3', '20.1', '21.0', '21.9', '22.7', '23.6', '24.3', '25.2', '26.0', '26.9', '27.8', '28.7', '29.6', '30.3', '31.0' ],
                fill: '+1',
                borderColor: '#2196f3',
                backgroundColor: 'rgba(51, 215, 255, 0.2)',
                borderWidth: 1,
            }
        },

        auP90() {
            return {
                radius: 0,
                label: 'P90',
                data: this.dataP90,
                // data: [ '13.0', '14.4', '15.6', '16.9', '18.0', '19.1', '20.1', '21.1', '22.0', '22.9', '23.8', '24.6', '25.5', '26.2', '27.0', '27.9', '28.7', '29.5', '30.3', '31.1', '31.8', '32.6', '33.2', '33.8', '34.4', '34.8', '35.0' ],
                fill: false,
                borderColor: '#4caf50',
                backgroundColor: 'rgba(51, 215, 255, 0.2)',
                borderWidth: 1,
            }
        }
    }
}
</script>

<style>

</style>