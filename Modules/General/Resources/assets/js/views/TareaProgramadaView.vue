<template>
    <div>
        <TareaProgramadaList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef" />
        <TareaProgramadaForm ref="formRef" @event:success="$refs.listRef?.getData(false)" />
    </div>
</template>

<script>
import TareaProgramadaList from "@moduleGeneral/components/TareaProgramada/TareaProgramadaList.vue"
import TareaProgramadaForm from "@moduleGeneral/components/TareaProgramada/TareaProgramadaForm.vue"
export default {
    components: {
        TareaProgramadaList,
        TareaProgramadaForm
    },
}
</script>

<style></style>
