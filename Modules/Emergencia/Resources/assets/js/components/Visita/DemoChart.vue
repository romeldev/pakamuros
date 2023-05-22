<template>
    <v-card outlined>
        <canvas :id="id"></canvas>
        <!-- <v-card-actions>
            <v-btn @click="addDataDemo()" small text color="primary">Add</v-btn>
        </v-card-actions> -->
    </v-card>
</template>

<script>
export default {
    props: {
        title: { type: String, default: 'Chart Title' },
        id: { type: Number },
        labels: { type: Array, default: () => [] },
        values: { type: Array, default: () => [] },
    },

    data() {
        return {
            chart: null,
        }
    },

    mounted() {
        console.log(this.labels, this.values)
        this.chart = new Chart(
            document.getElementById(this.id),
            {
                options: {
                    tooltips: {
                        enabled: false
                    },
                    scales: {
                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                                stepSize: 20
                            }
                        }]
                    }
                },

                type: 'line',
                data: {
                    labels: this.labels,
                    datasets: [{
                        label: this.title,
                        // backgroundColor: 'rgb(255, 99, 132)',
                        borderColor: '#FF5555',
                        lineTension: 0,
                        data: this.values,
                    }],
                },
            }
        );
    },

    methods: {
        addDataDemo() {
            this.addData("uno", Math.floor(Math.random() * 6))
        },

        addData(label, data) {
            this.chart.data.labels.push(label);
            this.chart.data.datasets.forEach((dataset) => {
                dataset.data.push(data);
            });
            this.chart.update();
        },

        removeData() {
            this.chart.data.labels.pop();
            this.chart.data.datasets.forEach((dataset) => {
                console.log(dataset)
                dataset.data.pop();
            });
            this.chart.update();
        }
    }
}
</script>

<style>

</style>
