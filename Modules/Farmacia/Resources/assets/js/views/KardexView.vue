<template>
    <div>
        <KardexList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef" />
    </div>
</template>

<script>
import KardexList from "@moduleFarm/components/kardex/KardexList.vue"
export default {
    components: {
        KardexList,
    },
}
</script>

<style></style>
