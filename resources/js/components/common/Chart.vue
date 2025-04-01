<template>
    <div>
        <canvas ref="myChart" ></canvas>
    </div>
</template>

<script>
import Chart from 'chart.js'

export default {
    name: 'MyChart',

    components: {
        Chart,
    },

    props: {
        chartData: {
            type: Object,
        },
        chartOptions: {
            type: Object,
        },

        type: {
            type: String,
            default: 'bar',
        },
    },

    data() {
        return {
            chart: null,
        }
    },

    mounted() {
        this.$nextTick(() => {
            const ctx = this.$refs.myChart.getContext('2d')
            this.chart = new Chart(ctx, {
                type: this.type,
                options: this.chartOptions,
                data: this.chartData,
            })
        })
    },

    watch: {
        chartData: {
            deep: true,
            inmediate: true,
            handler(value) {
                // console.log('chartData', value)
                if(this.chart) {
                    // Object.assign(this.chart.data, value)

                    if(Object.keys(value).length){
                        this.chart.data = value
                    }else{
                        this.chart.data.labels = []
                        this.chart.data.datasets = []
                    }
                    this.chart.update()
                }
            }
        },
        // chartOptions: {
        //     deep: true,
        //     inmediate: true,
        //     handler(items) {
        //         if(this.chart){
        //             Object.assign(this.chart.options, this.chartOptions)
        //             this.chart.update()
        //         }
        //     }
        // },
    },
}
</script>
