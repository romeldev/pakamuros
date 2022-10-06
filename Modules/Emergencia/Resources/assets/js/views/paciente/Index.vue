<template>
    <div>
        index.ue
        <PacienteForm ref="pacienteForm" />

        <v-btn @click="$refs.pacienteForm.openForm({action: 'create'})">OPen</v-btn>
    </div>
</template>

<script>
import PacienteForm from './components/PacienteForm.vue'

export default {
    components: {
        PacienteForm,
    }
}
</script>

<style>

</style>