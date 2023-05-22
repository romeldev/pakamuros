<template>
    <v-dialog v-model="dialog"
        scrollable persistent
        width="700"
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>

            <v-card-text class="pa-0">
                    <v-row no-gutters>
                        <v-col cols="12" sm="6"
                            v-for ="(item, key) in form.parametros"
                            :key="key"
                            class="p-3"
                        >
                            <DemoChart
                                :ref="item.Ref"
                                :id="item.IdVariable"
                                :title="item.Texto"
                                :labels="item.visitas"
                                :values="item.valores"
                            />
                            <!-- <v-btn @click="addData(item.ref)">Add</v-btn> -->
                        </v-col>
                    </v-row>
            </v-card-text>
            <v-card-actions>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

import DemoChart from './DemoChart.vue'

export default {
    components: {
        DemoChart,
    },

    data() {

        return {
            icon: 'mdi-heart-pulse',
            title: 'Signos Vitales',
            IdAtencion: null,
            loading: false,
            dialog: false,


            form: new Form({
                parametros: []
            }),

            charts: [
                { IdVariable: null, title: 'Fecuencia Cardiaca', ref: 'chartFC' },
                { IdVariable: null, title: 'Fecuencia Respiratoria', ref: 'chartFR' },
                { IdVariable: null, title: 'Temperatura', ref: 'chartTemp' },
                { IdVariable: null, title: 'Peso', ref: 'chartPeso' },
                { IdVariable: null, title: 'STO2', ref: 'chartSto2' },
                { IdVariable: null, title: 'Glucosa', ref: 'chartGlucosa' },
            ],

            datasets: [{
                label: 'My First dataset',
                backgroundColor: 'rgb(255, 99, 132)',
                borderColor: 'rgb(255, 99, 132)',
                data: [],
            }],
        }
    },

    computed: {
        config() {
            return {
                type: 'line',
                options: {},
                data: {
                    labels: [],
                    datasets: this.datasets
                },
            };
        }
    },

    mounted() {

    },

    methods: {

        openForm(IdAtencion) {
            this.IdAtencion = IdAtencion
            this.dialog = true
            this.getData()
        },

        closeForm() {
            this.dialog = false,
            this.form.reset()
            this.form.clear()
        },

        async getData() {
            try {
                this.loading = true
                const {data} = await this.form.get(`/emergencia/atenciones/${this.IdAtencion}/visitas-enfermeria/data/sv`)
                this.form.fill(data)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        genRandData() {
            return Array.from({length: 6}, () => Math.floor(Math.random() * 100));
        },

        addData(ref) {
            this.$refs[`${ref}`][0].addData("uno", Math.floor(Math.random() * 100))
        },
    }
}
</script>

<style>

</style>
