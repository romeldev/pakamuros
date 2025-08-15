<template>
    <div>
        <DevolucionPacienteList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef" />
    </div>
</template>

<script>
import DevolucionPacienteList from "@moduleFarm/components/devolucionPaciente/DevolucionPacienteList.vue"
export default {
    components: {
        DevolucionPacienteList,
    },
}
</script>

<style></style>
