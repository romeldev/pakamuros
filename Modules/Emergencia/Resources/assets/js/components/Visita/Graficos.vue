<template>
    <v-card outlined>
        <BarChart />
    </v-card>
</template>

<script>
import BarChart from './BarChart.vue'

export default {
    components: {
        BarChart
    },
    
    props: {
        IdAtencion: { type: Number, default: 5 },
    },
}
</script>

<style>

</style>