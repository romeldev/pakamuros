<template>
    <div>
        <InventarioList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef" />
        <InventarioForm ref="formRef" @event:success="$refs.listRef?.getData(false)" />
    </div>

</template>

<script>
import InventarioList from "@moduleFarm/components/inventario/InventarioList.vue"
import InventarioForm from "@moduleFarm/components/inventario/InventarioForm.vue"
export default {
    components: {
        InventarioList,
        InventarioForm
    },
}
</script>

<style></style>



 
