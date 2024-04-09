<template>
    <div>
        <NotaSalidaList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef" />
        <NotaSalidaForm ref="formRef" @event:success="$refs.listRef?.getData(false)" />
    </div>
</template>

<script>
import NotaSalidaList from "@moduleFarm/components/notaSalida/NotaSalidaList.vue"
import NotaSalidaForm from "@moduleFarm/components/notaSalida/NotaSalidaForm.vue"
export default {
    components: {
        NotaSalidaList,
        NotaSalidaForm
    },
}
</script>

<style></style>
