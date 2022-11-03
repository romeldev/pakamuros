<template>
    <v-card outlined>
        <canvas :id="id"></canvas>

        <v-card-actions>
            <v-btn @click="addDataDemo()" small text color="primary">Add</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
export default {
    props: {
        title: { type: String, default: 'Chart Title' },
        id: { type: String },
    },

    data() {
        return {
            chart: null,
        }
    },

    mounted() {
        this.chart = new Chart(
            document.getElementById(this.id),
            {
                type: 'line',
                options: {},
                data: {
                    labels: [],
                    datasets: [{
                        label: this.title,
                        // backgroundColor: 'rgb(255, 99, 132)',
                        borderColor: '#FF5555',
                        lineTension: 0,
                        data: [],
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
