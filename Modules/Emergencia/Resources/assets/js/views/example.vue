<template>
    <div>
        <!-- <Alta ref="Alta" /> -->
        <EvolucionPrescripcion ref="EvolucionPrescripcion" :IdEvolucion="1" :IdAtencion="400060" />
    </div>
</template>

<script>


// import Alta from './../components/Alta/Index.vue'
import EvolucionPrescripcion from './../components/Evolucion/EvolucionPrescripcion.vue'

export default {
    components: {
        // AtencionDashboard,
        EvolucionPrescripcion,
    },

    mounted() {
        // this.$nextTick(() => {
        //     this.$refs.Alta.openForm(373403)
        // })

        // this.$nextTick(() => {
            this.$refs.EvolucionPrescripcion.getHistorialEvoluciones()
        // })
    }

}
</script>

<style>

</style>
