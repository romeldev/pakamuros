<template>
    <div>
        <OrdenList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef" />
        <OrdenForm ref="formRef" @event:success="$refs.listRef?.getData(false)" />
    </div>
</template>

<script>
import OrdenList from "@moduleLab/components/orden/OrdenList.vue"
import OrdenForm from "@moduleLab/components/orden/OrdenForm.vue"
export default {
    components: {
        OrdenList,
        OrdenForm
    },
}
</script>

<style></style>
