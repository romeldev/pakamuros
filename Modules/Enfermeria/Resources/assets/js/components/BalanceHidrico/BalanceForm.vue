<template>
    <v-dialog v-model="dialog" width="1100" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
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
                        <Ingreso />
                    </v-col>
                    <v-col cols="12" sm="6">
                        <Egreso />
                    </v-col>
                    <v-col class="text-center" cols="12" sm="6">
                        <strong>BALANCE =</strong> 
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import Ingreso from '../BalanceHidrico/Ingreso.vue'
import Egreso from '../BalanceHidrico/Egreso.vue'
export default {
    components: {
        Ingreso,
        Egreso
    },
    props: {
        IdAtencion: { type: Number },
    },
    data() {
        return {
            icon: 'mdi-scale-balance',
            title: 'Hoja de Balance',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/enfermeria/signos-vitales',
            items: [],

            form:  new Form({
                Transfusiones: null,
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

    }
}
</script>

<style>
    .vertical-text {
        writing-mode: vertical-rl;
        text-orientation: mixed;
        word-break: break-word;
        width: 25px;
        white-space: normal;
        transform: rotate(180deg);
    }
    .form-celda {
        width: 15%;
    }

    .input-cell {
        width: 100% !important;
        outline: 0 !important;
    }

    .input-cell-center {
        text-align-last:center !important;
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 1px !important;
        border-color: red !important
    }
</style>
