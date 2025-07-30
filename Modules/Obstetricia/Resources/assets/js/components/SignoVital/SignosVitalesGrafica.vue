<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" sm="6">
                        <Chart :chartOptions="config.options.pa" :chartData="config.data.pa" />
                    </v-col>
                    <v-col cols="12" sm="6">
                        <Chart :chartOptions="config.options.temp" :chartData="config.data.temp" />
                    </v-col>
                    <v-col cols="12" sm="6">
                        <Chart :chartOptions="config.options.fc" :chartData="config.data.fc" />
                    </v-col>
                    <v-col cols="12" sm="6">
                        <Chart :chartOptions="config.options.fr" :chartData="config.data.fr" />
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: {
        IdAtencion: { type: Number },
    },
    data() {
        return {
            icon: 'mdi-chart-bar',
            title: 'GRAFICA SIGNOS VITALES',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/obstetricia/signos-vitales',
            items: [],

            config:  new Form({
                data: {
                    pa: {},
                    temp: {},
                    fc: {},
                    fr: {}, 
                },
                options: {
                    pa: {
                        scales: {
                            yAxes: [{
                                ticks: {
                                    min: 0,
                                    max: 300,
                                }
                            }],

                            // xAxes: [
                            //     {
                            //         ticks: {
                            //             autoSkip: false,
                            //             maxRotation: 90,
                            //             minRotation: 90
                            //         }
                            //     }
                            // ],
                        },
                        animation: {
                            duration: 0,
                        },
                    },
                    temp: {
                         scales: {
                            yAxes: [{
                                ticks: {
                                    beginAtZero: true,
                                    min: 35,
                                    max: 41,
                                }
                            }]
                        },
                        animation: {
                            duration: 0,
                        },
                    },
                    fc: {
                        scales: {
                            yAxes: [{
                                ticks: {
                                    min: 40,
                                    max: 160,
                                }
                            }]
                        },
                        animation: {
                            duration: 0,
                        },
                    },
                    fr: {
                        scales: {
                            yAxes: [{
                                ticks: {
                                    min: 10,
                                    max: 70,
                                }
                            }]
                        },
                        animation: {
                            duration: 0,
                        },
                    },
                }
            })
        }
    },

    computed: {
        commonLabels() {
            return this.items.map(item => this.$moment(item.Fecha).format('DD-MMM HH:mm A') )
        },
    },

    methods: {
        async open(){
            this.dialog = true
            this.getData()
            // this.items = this.fakeItems()
        },

        close(){
            this.dialog = false
            this.items = []
            this.config.reset()
            this.config.clear()
        },

        async getData() {
            try {
                this.items = []
                this.loading = true
                const params = {
                    IdAtencion: this.IdAtencion
                }
                const {data} = await axios.get(this.apiResource, {params})
                this.items = data.data.sort( (a, b) => new Date(a.Fecha) - new Date(b.Fecha))


                this.config.data.pa = {
                    labels: this.commonLabels,
                    datasets: [
                        {
                            type: 'bar',
                            label: 'Presion Arterial',
                            backgroundColor: '#F5DAFC',
                            borderColor: '#F0C5FD',
                            borderWidth: 1,
                            data: this.items.map(x => [x.PresionSistolica, x.PresionDiastolica]),
                        },
                    ]
                }

                this.config.data.temp = {
                    labels: this.commonLabels,
                    datasets: [
                        {
                            type: 'line',
                            label: 'Temperatura',
                            borderColor: '#FD7872',
                            fill: false,
                            lineTension: 0,
                            data: this.items.map(x => x.Temp),
                        },
                    ]
                }

                this.config.data.fc = {
                    labels: this.commonLabels,
                    datasets: [
                        {
                            type: 'line',
                            label: 'Fre.Cardiaca',
                            borderColor: '#3CB847',
                            fill: false,
                            lineTension: 0,
                            data: this.items.map(x => x.Fc),
                        },
                    ]
                }

                this.config.data.fr = {
                    labels: this.commonLabels,
                    datasets: [
                        {
                            type: 'line',
                            label: 'Fre.Respiratoria',
                            borderColor: '#ECDF21',
                            fill: false,
                            lineTension: 0,
                            data: this.items.map(x => x.Fr),
                        },
                    ]
                }

            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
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

<style>

</style>
