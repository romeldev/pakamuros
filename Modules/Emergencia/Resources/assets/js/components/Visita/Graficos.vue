<template>
    <v-card outlined>


        <v-card-text class="pa-0">


            <div style="height:30rem; overflow: auto;">
                <v-row no-gutters>
                    <v-col cols="12" v-for ="(item, key) in charts" :key="key" class="p-3">
                        <DemoChart
                            :ref="item.ref" :id="item.ref" :title="item.title"
                        />
                        <!-- <v-btn @click="addData(item.ref)">Add</v-btn> -->
                    </v-col>

                </v-row>
            </div>
        </v-card-text>




        <v-card-actions>
        </v-card-actions>
    </v-card>
</template>

<script>

import DemoChart from './DemoChart.vue'

export default {
    components: {
        DemoChart,
    },

    props: {
        IdAtencion: { type: Number, default: 5 },
    },

    data() {

        return {

            charts: [
                { title: 'Fecuencia Cardiaca', ref: 'chartFC'},
                { title: 'Fecuencia Respiratoria', ref: 'chartFR'},
                { title: 'Temperatura', ref: 'chartTemp'},
                { title: 'Peso', ref: 'chartPeso'},
                { title: 'STO2', ref: 'chartSto2'},
                { title: 'Glucosa', ref: 'chartGlucosa'},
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
        genRandData() {
            return Array.from({length: 6}, () => Math.floor(Math.random() * 6));
        },

        addData(ref) {
            this.$refs[`${ref}`][0].addData("uno", Math.floor(Math.random() * 6))
        },
    }
}
</script>

<style>

</style>
