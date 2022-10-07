<template>
    <div>
        <PacienteList ref="pacienteList" @click:crud="$refs.pacienteForm.openForm($event)" />
        <PacienteForm ref="pacienteForm" @submited="$refs.pacienteList.updateItem($event)" />
    </div>
</template>

<script>
import PacienteList from './components/PacienteList.vue'
import PacienteForm from './components/PacienteForm.vue'

export default {
    components: {
        PacienteList,
        PacienteForm,
    }
}
</script>

<style>

</style>
