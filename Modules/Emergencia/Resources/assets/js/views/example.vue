<template>
    <div>
        <Visitas ref="Visitas"/>
        <!-- <PacienteAntecedentes ref="PacienteAntecedentes" /> -->
    </div>
</template>

<script>
import Visitas from './../components/Visita/Index.vue'
import PacienteAntecedentes from './../components/Paciente/PacienteAntecedentes.vue'

export default {
    components: {
        Visitas,
        PacienteAntecedentes
    },

    mounted() {
        this.$refs.Visitas.openForm(362248)
        // this.$refs.PacienteAntecedentes.openForm(79155)
    }
}
</script>

<style>

</style>
