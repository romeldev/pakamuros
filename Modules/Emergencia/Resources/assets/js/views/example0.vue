<template>
    <v-row>
        <v-col cols="12">
            <Chart :chartOptions="chartOptions" :chartData="chartData" />
        </v-col>
    </v-row>
</template>

<script>
import Chart from './Chart.vue'

export default {
    components: {
        Chart,
    },

    data() {
        return {
            items: this.fakeItems().sort( (a, b) => new Date(a.Fecha) - new Date(b.Fecha)),
            chart: null,
        }
    },

    mounted() {

    },

    computed: {

        chartData() {
            return {
                labels: this.items.map(item => this.$moment(item.Fecha).format('DD-MMM HH:mm A')),

                datasets: [
                    {
                        type: 'line',
                        label: 'Temperatura',
                        borderColor: '#FD7872',
                        fill: false,
                        lineTension: 0,
                        data: this.items.map(x => x.Temp),
                    }
                ]
            }
        },

        chartOptions() {

            

            return {
                scales: {
                    yAxes: [
                        {
                            type: 'linear',
                            position: 'left',
                            id: 'y-axis-1',
                            ticks: {
                                beginAtZero: true,
                                max: 300
                            },
                            scaleLabel: {
                                display: true,
                                labelString: 'PA'
                            }
                        },
                        {
                            type: 'linear',
                            position: 'left',
                            id: 'y-axis-2',
                            ticks: {
                                beginAtZero: true,
                                min: 35,
                                max: 41,
                            },
                            scaleLabel: {
                                display: true,
                                labelString: 'Temperatura',
                            }
                        },
                        {
                            type: 'linear',
                            position: 'left',
                            id: 'y-axis-3',
                            ticks: {
                                beginAtZero: true,
                                min: 40,
                                max: 160,
                            },
                            scaleLabel: {
                                display: true,
                                labelString: 'FC',
                            }
                        },

                         {
                            type: 'linear',
                            position: 'left',
                            id: 'y-axis-4',
                            ticks: {
                                beginAtZero: true,
                                min: 10,
                                max: 70,
                            },
                            scaleLabel: {
                                display: true,
                                labelString: 'FR',
                            }
                        },
                    ]
                }
            }
        }
    },

    methods: {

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
