<template>
    <div class="row">
        <div class="col-12 col-md-6">
            <h5>Hola</h5>
            <canvas id="ingresoChart" width="200px" height="100%"></canvas>
        </div>
    </div>
</template>

<script>
export default {
    props: ['fechaInicio', 'fechaFin', 'horaInicio', 'horaFin', 'buscar'],
    data: () => ({
        planetChartData: {
            type: 'line',
            data: {
                labels: ['Mercury', 'Venus', 'Earth', 'Mars', 'Jupiter', 'Saturn', 'Uranus', 'Neptune'],
                datasets: [
                    { // one line graph
                        label: 'Number of Moons',
                        data: [0, 0, 1, 2, 67, 62, 27, 14],
                        backgroundColor: [
                            'rgba(54,73,93,.5)', // Blue
                            'rgba(54,73,93,.5)',
                            'rgba(54,73,93,.5)',
                            'rgba(54,73,93,.5)',
                            'rgba(54,73,93,.5)',
                            'rgba(54,73,93,.5)',
                            'rgba(54,73,93,.5)',
                            'rgba(54,73,93,.5)'
                        ],
                        borderColor: [
                            '#36495d',
                            '#36495d',
                            '#36495d',
                            '#36495d',
                            '#36495d',
                            '#36495d',
                            '#36495d',
                            '#36495d',
                        ],
                        borderWidth: 3
                    },
                    { // another line graph
                        label: 'Planet Mass (x1,000 km)',
                        data: [4.8, 12.1, 12.7, 6.7, 139.8, 116.4, 50.7, 49.2],
                        backgroundColor: [
                            'rgba(71, 183,132,.5)', // Green
                        ],
                        borderColor: [
                            '#47b784',
                        ],
                        borderWidth: 3
                    }
                ]
            },
            options: {
                responsive: true,
                lineTension: 1,
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            padding: 25,
                        }
                    }]
                }
            }
        }
    }),

    mounted() {
        this.crearGraficoIngreso('ingresoChart', this.planetChartData);
    },

    watch: {
        buscar(val) {
            if (val) { this.buscarAxios(); }
        }
    },

    methods: {
        crearGraficoIngreso(chartId, chartData) {
            const ctx = document.getElementById(chartId);
            const myChart = new Chart(ctx, {
                type: chartData.type,
                data: chartData.data,
                options: chartData.options,
            });
        },
        buscarAxios()
        {
            let url = "/oxigeno/reporte/";
            url = url + 'grafico_general';

            axios.get(url, {
                params: {
                    fecha_inicio: this.fechaInicio,
                    hora_inicio: this.horaInicio,
                    fecha_fin: this.fechaFin,
                    hora_fin: this.horaFin,
                }
            })
            .then(response => {
                console.log(response);
            })
            .catch(e => {
                console.warn(e);
            })

            this.$emit("update:buscar", false);
        }
    },
}
</script>
