<template>
    <div>
        <PacienteList ref="pacienteList" @click:crud="$refs.pacienteForm.open($event)" />
        <PacienteForm ref="pacienteForm" @submited="$refs.pacienteList.updateItem($event)" />
    </div>
</template>

<script>
import PacienteList from './PacienteList.vue'
import PacienteForm from './PacienteForm.vue'

export default {
    components: {
        PacienteList,
        PacienteForm,
    }
}
</script>

<style>

</style>
