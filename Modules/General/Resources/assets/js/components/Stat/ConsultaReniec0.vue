<template>
    <div>
        <v-chart
            chart-type="line"
            :chart-data="chartData"
            :chart-options="chartOptions"
        />
    </div>
</template>

<script>
import VChart from "./VChart.vue";
export default {
    components: {
        VChart,
    },

    data() {
        return {
            chartData: {
                labels: ["Enero", "Febrero", "Marzo", "Abril", "Mayo"],
                datasets: [
                    {
                        label: "Transferencia de Datos (MB)",
                        data: [12, 19, 3, 5, 2],
                        borderColor: "rgba(75, 192, 192, 1)",
                        backgroundColor: "rgba(75, 192, 192, 0.2)",
                        fill: true,
                        tension: 0.3, // curva suave
                        pointBackgroundColor: "rgba(75, 192, 192, 1)",
                    },
                ],
            },
            chartOptions: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    yAxes: [
                        {
                            ticks: {
                                beginAtZero: true,
                            },
                        },
                    ],
                },
                tooltips: {
                    mode: "index",
                    intersect: false,
                },
                hover: {
                    mode: "nearest",
                    intersect: true,
                },
            },
        };
    },
};
</script>

<style>
</style>
