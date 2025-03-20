<template>
    <HistorialPacienteModal ref="model"></HistorialPacienteModal>
</template>

<script>
import HistorialPacienteModal from '@moduleImagenologia/components/ImagenesPaciente.vue'
export default {
    components: {
        HistorialPacienteModal
    },
    mounted() {
        console.log('Component mounted.')
        this.$refs.model.open("03220491")
    }
}
</script>

<style>

</style>
