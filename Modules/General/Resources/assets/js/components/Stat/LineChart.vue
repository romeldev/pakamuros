<template>
    <div class="chart-wrapper">
        <canvas ref="myChart"></canvas>
    </div>
</template>

<script>
import { sortedUniq } from 'lodash';

export default {
    props: {
        chartData: {
            type: Object,
        },
        chartOptions: {
            type: Object,
        },
        height: {
            type: String,
            default: "300",
        },
    },

    data() {
        return {
            chart: null,
        };
    },

    watch: {
        chartData: {
            deep: true,
            immediate: true,
            handler(value) {
                // if (this.chart) {
                //     console.log("repaint chart");
                //     this.chart.data = value;
                //     this.chart.update();
                // }


                if(this.chart) {

                    value.datasets.forEach((dataset, i) => {
                        if (this.chart.data.datasets[i]) {
                            this.chart.data.datasets[i].label = dataset.label;
                            this.chart.data.datasets[i].data = dataset.data;
                        }else {
                            this.chart.data.datasets.push(dataset);
                        }
                    });

                    // Si las etiquetas cambiaron
                    this.chart.data.labels = value.labels;
                    this.chart.update();
                }

            },
        },

        chartOptions: {
            deep: true,
            immediate: true,
            handler(value) {
                this.$nextTick(() => {
                    if (this.chart) {
                        this.chart.options = value;
                    }
                });
            },
        },
    },

    mounted() {
        var ctx = this.$refs.myChart.getContext("2d");

        this.chart = new Chart(ctx, {
            type: "line",
            data: [],
            options: [],
        });
    },
};
</script>


<style scoped>
.chart-wrapper {
    height: 100%;
    width: 100%;
    position: relative;
}

canvas {
    display: block;
    width: 100% !important;
    height: 100% !important;
}
</style>
