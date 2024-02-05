<template>
    <div>
        <NotaIngresoList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef" />
        <NotaIngresoForm ref="formRef" @event:success="$refs.listRef?.getData(false)" />
    </div>
</template>

<script>
import NotaIngresoList from "@moduleFarm/components/notaIngreso/NotaIngresoList.vue"
import NotaIngresoForm from "@moduleFarm/components/notaIngreso/NotaIngresoForm.vue"
export default {
    components: {
        NotaIngresoList,
        NotaIngresoForm
    },
}
</script>

<style></style>
