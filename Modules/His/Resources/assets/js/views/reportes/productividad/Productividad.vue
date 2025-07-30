<template>
    <v-card :loading="loading">
        <v-card-text>
            <Bar ref="bar" :data="chartData" :options="chartOptions" />
        </v-card-text>
        <v-card-actions>
            <v-spacer></v-spacer>
            <span class="font-weight-bold mr-3">Total: {{ _total }}</span>
        </v-card-actions>
    </v-card>
</template>

<script>
import { Bar } from "vue-chartjs";
import Chart from 'chart.js';
import ChartDataLabels from 'chartjs-plugin-datalabels';

Chart.plugins.unregister(ChartDataLabels);
Chart.plugins.register(ChartDataLabels);

export default {
    components: {
        Bar,
    },
    props: {
        loading: {
            type: Boolean,
        },
    },
    data() {
        return {
            chartData: {
                labels: [],
                datasets: [
                    {
                        label: "ATENCIONES ENVIADAS - HISMINSA",
                        backgroundColor: "#00609A",
                        data: [],
                        minBarLength: 5,
                    },
                ],
            },
            chartOptions: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    datalabels: {
                        color: 'white',
                    }
                }
            },
        };
    },

    mounted() {
        this.updateChart();
    },

    computed: {
        _total() {
            const items = this.chartData.datasets[0].data || [];
            return items.reduce((a, b) => a + b, 0);
        },
    },


    methods: {

        setData(labels, dataset) {
            this.chartData.labels = labels;
            this.chartData.datasets[0].data = dataset;
            this.updateChart();
        },

        updateChart() {
            this.$nextTick(() => {
                if(this.$refs.bar) {
                    if(this.$refs.bar.$data._chart) {
                        this.$refs.bar.$data._chart.data = this.chartData;
                        this.$refs.bar.$data._chart.update();
                    }else {
                        this.$refs.bar.renderChart(this.chartData, this.chartOptions);
                    }
                }
            });
        },
    }
};
</script>
