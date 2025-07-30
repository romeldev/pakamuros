<template>
    <v-card>
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
            {{ title }}
            <!-- <v-btn @click="onTest">test</v-btn> -->
            <v-spacer></v-spacer>
            <v-btn color="orange lighten-2" class="" small :href="urlPowerBi" target="_blank" style="text-decoration: none;">
                            <img src="/img/powerbi_icon.svg" alt="Power BI" style="width: 24px; height: 24px;"/>
                            Power BI
                        </v-btn>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
        <v-card-text style="height: 400px;">
            <LineChart :chart-data="_chartData" :chart-options="chartOptions" />
        </v-card-text>
    </v-card>
</template>

<script>
import LineChart from "./LineChart.vue";
export default {
    components: {
        LineChart,
    },

    data() {
        return {
            icon: 'mdi-monitor',
            title: "MONITOR EXTERNAL API REQUESTS",
            urlPowerBi: "https://app.powerbi.com/view?r=eyJrIjoiM2M4MmNjM2ItYTY5MC00NDQ1LTgwNTYtNDI1ZGM4Y2Y0NzA2IiwidCI6ImQ1NjU3MDA4LTBlYzItNDA3MS04YjZmLTNjYjg0MDUzYjAwMiJ9",
            chartData: {
                labels: [],
                datasets: [
                    {
                        label: "MONITOR CONSULTA RENIEC",
                        backgroundColor: "#f87979",
                        data: [],
                        fill: false,
                        borderColor: "#f87979",
                        lineTension: 0,
                    },
                ],
            },
            chartOptions: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    yAxes: [
                        {
                            ticks: {
                                beginAtZero: true,
                            },
                        },
                    ],
                },
                tooltips: {
                    mode: "index",
                    intersect: false,
                },
                hover: {
                    mode: "nearest",
                    intersect: true,
                },
            },

            stats: {
                labels: [],
                services: [],
            },

            serviceColors : {
                reniec: "#7E0047",
                sis: "#00609A",
                refcon: "#339DBF",
            },

            type: 'hour', // hour, day, month
        };
    },

    mounted() {
        this.getData();
        // this.startSocket();
    },

    beforeDestroy() {
        Echo.leave("log");
    },

    computed: {
        _chartData() {
            var chartData = {
                labels: this.stats.labels.map(l => l.text),
                datasets: [],
            }

            this.stats.services.forEach((service) => {
                chartData.datasets.push({
                    label: 'CONSULTA '+service.name.toUpperCase() + ' (' + service.records.reduce((a, b) => a + b, 0) + ')',
                    backgroundColor: this.serviceColors[service.name],
                    data: service.records,
                    fill: false,
                    borderColor: this.serviceColors[service.name],
                    lineTension: 0,
                });
            });

            // console.log(chartData);
            return chartData;
        },
    },

    methods: {
        startSocket() {
            Echo.private("log").listen(
                ".new-external-request-api",
                ({ payload }) => {
                    this.updateData(payload);
                }
            );
        },

        onTest() {
            this.updateData({
                "service_name": "reniec",
                "query_type": "search_document",
                "document_number": "72918104",
                "search_params": {
                    "nrodoc": "72918104"
                },
                "was_successful": true,
                "response_code": "0000",
                "error_message": "",
                "requested_at": "2025-03-28T15:27:14.386000Z",
                "id": 283
            })
        },

        updateData(data) {
            console.log('updateData', data)
            var requestedAt = this.$moment(data.requested_at)
            var postData = this.stats.labels.findIndex(l => requestedAt.isSame(l.dt, 'hour'));
            var service = this.stats.services.find(s => s.name == data.service_name);
            if(service) {
                const updatedRecords = [...service.records];
                updatedRecords[postData]++;
                service.records = updatedRecords;
            }
        },

        async getData() {
            try {
                const { data } = await axios.get("/api/log/external-api-stats");
                this.stats = data;
            } catch (error) {
                console.error(error.message);
            }
        },
    },
};
</script>
