<template>
    <v-card class="mt-5" outlined>
        <canvas ref="myChart"></canvas>

        <v-card-actions>
            <v-btn @click="subirTemp()">subir temperatura</v-btn>

            <pre>{{ items.map(x => x.Temp) }}</pre>
        </v-card-actions>
    </v-card>
</template>

<script>
import Chart from 'chart.js'

export default {
    name: 'MyChart',


    data() {
        return {
            items: this.fakeItems().sort( (a, b) => new Date(a.Fecha) - new Date(b.Fecha)),

            chart: null,
        }
    },

    mounted() {
        const ctx = this.$refs.myChart.getContext('2d')
        this.chart = new Chart(ctx, {
            // type: 'bar',
            type: 'line',
            data: this.chartData(),
            options: this.chartOptions()
        })
    },

    watch: {
        items: {
            deep: true,
            inmediate: true,
            handler(items) {
                Object.assign(this.chart.data, this.chartData())
                // this.chart.data = this.chartData()
                this.chart.update()
            }
        }
    },

    methods: {

        subirTemp() {

            this.items.forEach(item => {
                item.Temp = parseFloat(item.Temp) + 1
            })


            // this.chart.data.datasets.find(x => x.label === "Temperatura").data.map(x => {
            //     x = parseFloat(x) + 1
            //     console.log(x)
            // })


            // this.chart.data.datasets.find(x => x.label === "Temperatura").data = this.chart.data.datasets.find(x => x.label === "Temperatura").data.map(x => {
            //     return parseFloat(x) + 1
            // })

            // this.chart.update()
        },

        chartData() {
            const labels = this.items.map(item => this.$moment(item.Fecha).format('DD-MMM HH:mm A') )

            let datasets = []

            datasets.push({
                label: 'Temperatura',
                borderColor: '#FF8410',
                fill: false,
                lineTension: 0,
                data: this.items.map(x => x.Temp),
            })

            datasets.push({
                label: 'Frec.Cardiaca',
                borderColor: '#3CB847',
                fill: false,
                lineTension: 0,
                data: this.items.map(x => x.Fc),
            })

            datasets.push({
                label: 'Frec.Respiratoria',
                borderColor: '#ECDF21',
                fill: false,
                lineTension: 0,
                data: this.items.map(x => x.Fr),
            })

            datasets.push({
                label: 'Sat O2',
                borderColor: '#21A5EC',
                fill: false,
                tension: 0,
                data: this.items.map(x => x.Sato2),
            })


            datasets.push({
                label: 'Presion Arterial',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 1,
                data: this.items.map(x => [x.PresionSistolica, x.PresionDiastolica]),
                type: 'bar',
            })

            return {
                labels,
                datasets
            }
        },

        chartOptions() {
            return {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }]
                },

                animation: {
                    duration: 0 // general animation time
                },
                // hover: {
                //     animationDuration: 0 // duration of animations when hovering an item
                // },
                // responsiveAnimationDuration: 0 // animation duration after a resize
            }
        },

        fakeItems() {
            return [
                {
                    "IdSignoVital": 9,
                    "IdAtencion": 460407,
                    "Presion": "130/85",
                    "Temp": "36",
                    "Peso": "67",
                    "Talla": "170",
                    "Pulso": "90",
                    "Sato2": "99",
                    "Fc": "90",
                    "Fr": "20",
                    "Fecha": "2023-04-10T15:14:00.000000Z",
                    "IdUsuario": 4792,
                    "PresionSistolica": "130",
                    "PresionDiastolica": "85",
                    "Usuario": "Diaz Ramos Romel"
                },
                {
                    "IdSignoVital": 8,
                    "IdAtencion": 460407,
                    "Presion": "100/60",
                    "Temp": "40",
                    "Peso": "62",
                    "Talla": "170",
                    "Pulso": "60",
                    "Sato2": "90",
                    "Fc": "65",
                    "Fr": "12",
                    "Fecha": "2023-04-10T15:13:00.000000Z",
                    "IdUsuario": 4792,
                    "PresionSistolica": "100",
                    "PresionDiastolica": "60",
                    "Usuario": "Diaz Ramos Romel"
                },
                {
                    "IdSignoVital": 6,
                    "IdAtencion": 460407,
                    "Presion": "110/70",
                    "Temp": "39",
                    "Peso": "60",
                    "Talla": "170",
                    "Pulso": "80",
                    "Sato2": "95",
                    "Fc": "70",
                    "Fr": "16",
                    "Fecha": "2023-04-10T15:12:00.000000Z",
                    "IdUsuario": 4792,
                    "PresionSistolica": "110",
                    "PresionDiastolica": "70",
                    "Usuario": "Diaz Ramos Romel"
                },
                {
                    "IdSignoVital": 4,
                    "IdAtencion": 460407,
                    "Presion": "120/80",
                    "Temp": "37",
                    "Peso": "66",
                    "Talla": "170",
                    "Pulso": "80",
                    "Sato2": "99",
                    "Fc": "80",
                    "Fr": "18",
                    "Fecha": "2023-04-10T15:04:00.000000Z",
                    "IdUsuario": 4792,
                    "PresionSistolica": "120",
                    "PresionDiastolica": "80",
                    "Usuario": "Diaz Ramos Romel"
                }
            ]
        },
    }
}
</script>
