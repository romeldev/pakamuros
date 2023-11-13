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
            title: 'ALTURA UTERINA',

            _chartData: {
                labels: Array.from({length: 28}, (v, i) => i + 13),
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
        }
    },

    methods: {
        auP10() {
            return {
                radius: 0,
                label: 'P10',
                data: [ '8.0', '9.1', '10.0', '11.1', '12.1', '13.1', '14.0', '14.9', '15.7', '16.6', '17.6', '18.4', '19.3', '20.1', '21.0', '21.9', '22.7', '23.6', '24.3', '25.2', '26.0', '26.9', '27.8', '28.7', '29.6', '30.3', '31.0' ],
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
                data: [ '13.0', '14.4', '15.6', '16.9', '18.0', '19.1', '20.1', '21.1', '22.0', '22.9', '23.8', '24.6', '25.5', '26.2', '27.0', '27.9', '28.7', '29.5', '30.3', '31.1', '31.8', '32.6', '33.2', '33.8', '34.4', '34.8', '35.0' ],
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