<template>
    <div>
        <DevolucionList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef" />
        <DevolucionForm ref="formRef" @event:success="$refs.listRef?.getData(false)" />
    </div>
</template>

<script>
import DevolucionList from "@moduleFarm/components/hojaDevolucion/HojaDevolucionList.vue"
import DevolucionForm from "@moduleFarm/components/hojaDevolucion/HojaDevolucionForm.vue"
export default {
    components: {
        DevolucionList,
        DevolucionForm
    },
}
</script>

<style></style>
