<template>
    <div>
        <canvas ref="vchart"></canvas>
    </div>
</template>

  <script>
import Chart from 'chart.js'


export default {
    name: 'VChart',

    props: {
        chartType: {
            type: String,
            default: "line",
        },
        chartData: {
            type: Object,
        },
        chartOptions: {
            type: Object,
        },
    },

    data() {
        return {
            chart: null,
        };
    },


    mounted() {
        this.$nextTick(() => {
            const ctx = this.$refs.vchart.getContext("2d");
            this.chart = new Chart(ctx, {
                type: this.chartType,
                options: this.chartOptions,
                data: this.chartData,
            });
        });
    },
};
</script>
