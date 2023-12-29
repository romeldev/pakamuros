<template>
    <div>
        <VentasList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef" />
        <VentasForm ref="formRef" @event:success="$refs.listRef?.getData(false)" />
    </div>
</template>

<script>
import VentasList from "@moduleFarm/components/ventas/VentasList.vue"
import VentasForm from "@moduleFarm/components/ventas/VentasForm.vue"
export default {
    components: {
        VentasList,
        VentasForm
    },
}
</script>

<style></style>
