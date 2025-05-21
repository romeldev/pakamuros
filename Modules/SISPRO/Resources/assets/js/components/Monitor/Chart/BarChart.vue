

<script>
import { Bar } from "vue-chartjs";
import isEqual from "lodash/isEqual";
import cloneDeep from "lodash/cloneDeep";

export default {
    name: "BarChart",
    extends: Bar,
    props: ["chartData", "options"],
    mounted() {
        // const safeData = cloneDeep(this.chartData);
        // this.renderChart(safeData, this.chartOptions);

        // this.renderChart(this.chartData, this.options);
        this.renderOrUpdate( );
    },

    watch: {
        chartData: {
            deep: true,
            handler(newValue, oldValue) {
                // console.log("Updating chart data", this.$data);

                this.renderOrUpdate();

                // if (!isEqual(newValue, oldValue)) {
                //     console.log("✔ Datos del gráfico cambiaron");
                //     // this.renderOrUpdate();
                // } else {
                //     console.log(
                //         "⚠️ Datos no cambiaron, se evita render innecesario"
                //     );
                // }
            },
        },
    },

    methods: {
        renderOrUpdate() {
            if (this.$data._chart) {
                console.log("actualizando");
                this.$data._chart.data.datasets = this.chartData.datasets;
                this.$data._chart.data.datasets = this.chartData.datasets;


                        this.$data._chart.update(); // actualiza sin destruir

                // this.$data._chart.data.labels = this.chartData.labels;
                // this.$data._chart.update({ duration: 0 });
                this.$data._chart.update();
            } else {
                console.log('creardo inicial')
                this.renderChart(cloneDeep(this.chartData), this.chartOptions);
            }
        },
    },
};
</script>
