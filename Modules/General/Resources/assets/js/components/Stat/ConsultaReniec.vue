<template>
    <div>
      <line-chart :chart-data="chartData" :options="chartOptions" ref="lineChart" />
    </div>
  </template>

  <script>
  import { Line } from 'vue-chartjs'

  export default {
    name: 'RealTimeLineChart',
    components: {
      LineChart: {
        extends: Line,
        props: ['chartData', 'options'],
        mounted() {
          this.renderChart(this.chartData, this.options)
        },
        watch: {
          chartData(newData) {
            this.renderChart(newData, this.options)
          }
        }
      }
    },
    data() {
      return {
        chartData: {
          labels: [],
          datasets: [
            {
              label: 'Transferencia de Datos (KB)',
              borderColor: 'rgba(75,192,192,1)',
              backgroundColor: 'rgba(75,192,192,0.2)',
              data: [],
              fill: true
            }
          ]
        },
        chartOptions: {
          responsive: true,
          maintainAspectRatio: false,
          animation: false,
          scales: {
            yAxes: [{
              ticks: {
                beginAtZero: true
              }
            }]
          }
        },
        interval: null
      }
    },
    mounted() {
      this.interval = setInterval(() => {
        const now = new Date()
        const label = now.toLocaleTimeString()

        // Simular datos (entre 10 y 100 KB)
        const value = Math.floor(Math.random() * 90 + 10)

        // Agregar nuevo valor y mantener solo los últimos 10
        if (this.chartData.labels.length >= 10) {
          this.chartData.labels.shift()
          this.chartData.datasets[0].data.shift()
        }

        this.chartData.labels.push(label)
        this.chartData.datasets[0].data.push(value)
      }, 1000)
    },
    beforeDestroy() {
      clearInterval(this.interval)
    }
  }
  </script>

  <style scoped>
  div {
    height: 400px;
  }
  </style>
