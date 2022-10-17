<template>
    <div class="mt-5">
        <!-- <Receta /> -->
        <!-- <Consulta /> -->
        <!-- <Dignostico /> -->
        <Estancias ref="Estancias" />
    </div>
</template>

<script>
// import Receta from '../../components/Receta/Index.vue'
// import Consulta from '../../components/Consulta/Index.vue'
// import Dignostico from '../../components/Diagnostico/Index.vue'
import Estancias from '../../components/Estancia/Index.vue'

export default {
    components: {
        // Receta,
        // Consulta,
        // Dignostico,
        Estancias,
    },

    mounted() {
        this.$refs.Estancias.getData(328586)
    }
}
</script>

<style scoped>
    
</style>
