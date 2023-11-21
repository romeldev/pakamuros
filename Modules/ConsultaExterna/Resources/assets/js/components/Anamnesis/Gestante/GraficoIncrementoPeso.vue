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
            title: 'INGREMENTO DE PESO MATERNO (ACUMULADO)',

            _chartData: {
                labels: this.semanas,
                datasets: [
                    this.auP10(),
                    this.auP25(),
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
                            min: 0,
                            max: 18,
                        },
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
                    this.auP25(),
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

        dataP25() {
            let data = [];
            for (let i = 0; i < this.semanas.length-1; i++) {
                let semana = this.semanas[i];
                data.push(this.tendenciaP25(semana).toFixed(1).toString());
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
            // y = -2E-05x3 - 0.003x2 + 0.4389x - 5.0025
            return -2E-05 * Math.pow(x, 3) - 0.003 * Math.pow(x, 2) + 0.4389 * x - 5.0025;
        },

        tendenciaP25(x) {
            // y = -0.0003x3 + 0.0154x2 + 0.1566x - 3.11
            return -0.0003 * Math.pow(x, 3) + 0.0154 * Math.pow(x, 2) + 0.1566 * x - 3.11;
        },

        tendenciaP90(x) {
            // y = -0.0111x2 + 1.0455x - 8.0469
            return -0.0111 * Math.pow(x, 2) + 1.0455 * x - 8.0469;
        },

        auP10() {
            return {
                radius: 0,
                label: 'P10',
                data: this.dataP10,
                // data: [ '0.1', '0.5', '0.9', '1.3', '1.6', '1.9', '2.2', '2.5', '2.8', '3.0', '3.3', '3.5', '3.8', '4.0', '4.3', '4.5', '4.7', '4.9', '5.2', '5.4', '5.6', '5.8', '6.0', '6.2', '6.3', '6.4', '6.5' ],
                fill: false,
                borderColor: '#2196f3',
                backgroundColor: 'rgba(51, 215, 255, 0.2)',
                borderWidth: 1,
            }
        },

        auP25() {
            return {
                radius: 0,
                label: 'P25',
                data: this.dataP25,
                // data: [ '0.8', '1.3', '1.7', '2.2', '2.5', '3.0', '3.4', '3.8', '4.1', '4.6', '4.9', '5.3', '5.7', '6.0', '6.4', '6.7', '6.9', '7.3', '7.5', '7.8', '8.0', '8.1', '8.2', '8.3', '8.4', '8.4', '8.4' ],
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
                // data: [ '4.0', '4.6', '5.3', '6.0', '6.5', '7.1', '7.7', '8.3', '8.8', '9.4', '10.0', '10.5', '11.0', '11.5', '12.1', '12.6', '13.0', '13.5', '13.9', '14.3', '14.7', '15.0', '15.2', '15.4', '15.5', '15.5', '15.6' ],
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