<template>
    <div>
        <!-- <Alta ref="Alta" /> -->
        <!-- <EvolucionPrescripcion ref="EvolucionPrescripcion" :IdEvolucion="1" :IdAtencion="400063" /> -->
        <!-- <EvolucionDietas ref="EvolucionDietas" :IdEvolucion="1" :IdAtencion="400063" /> -->
        <!-- <Speaker /> -->

        <br>
        <BuscadorDiagnostico @selected="handleSelectDiagnostico" />

        <br>
        <BuscadorPaciente @selected="handleBuscadorPaciente" />
    </div>
</template>

<script>


// import Alta from './../components/Alta/Index.vue'
// import EvolucionPrescripcion from './../components/Evolucion/EvolucionPrescripcion.vue'
// import EvolucionDietas from './../components/EvolucionDieta/Index.vue'
// import Speaker from './Speaker.vue'


export default {
    components: {
        // AtencionDashboard,
        // EvolucionPrescripcion,
        // EvolucionDietas,
        // Speaker,
    },

    data(){
        return {

        }
    },

    mounted() {

        
        // this.$nextTick(() => {
        //     this.$refs.Alta.openForm(373403)
        // })

        this.$nextTick(() => {
            // this.$refs.EvolucionPrescripcion.getHistorialEvoluciones()
            // this.$refs.EvolucionDietas.getData()
        })
    },

    methods: {
        handleSelectDiagnostico({item}){
            console.log('handleSelectDiagnostico', item)
        },

        handleBuscadorPaciente(paciente)
        {
            console.log('handleBuscadorPaciente', paciente)
        }
    }

}
</script>

<style>

</style>
