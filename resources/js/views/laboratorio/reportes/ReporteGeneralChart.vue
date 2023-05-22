<template>
    <div class="row">
        <div class="col-12 col-md-8">
            <h5>Reporte diario de las ultimas 8 semanas</h5>
            <canvas id="ingresoChart" width="400px" height="200%"></canvas>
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
                        label: 'Ordenes registradas',
                        data: [0, 0, 1, 2, 67, 62, 27, 14],
                        backgroundColor: [
                            'rgba(54,73,93,.5)', // Blue
                        ],
                        borderColor: [
                            '#36495d',
                        ],
                        borderWidth: 3
                    },
                    { // another line graph
                        label: 'Ordenes completadas',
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
            let url = "/api/laboratorio";
            url = url + '/reporte/last-eight-week';

            axios.get(url)
            .then(({data}) => {
                console.log(data)
                if (data.msg === "OK") {
                    let labRegis = [];
                    let dataRegis = [];
                    let labComp = [];
                    let dataComp = [];
                    data.data.registradas.forEach(element => {
                        labRegis.push(element.Fecha);
                        dataRegis.push(element.Total);
                        this.planetChartData.data.labels = labRegis;
                        this.planetChartData.data.datasets[0].data = dataRegis;
                    });
                    data.data.completadas.forEach(element => {
                        labComp.push(element.Fecha);
                        dataComp.push(element.Total);
                        this.planetChartData.data.datasets[1].data = dataComp;
                    });
                    this.crearGraficoIngreso('ingresoChart', this.planetChartData);

                }
            })
            .catch(e => {
                console.warn(e);
            })

            this.$emit("update:buscar", false);
        }
    },
}
</script>
