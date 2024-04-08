<template>
    <div>
        <List @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef" />
    </div>
</template>

<script>
import List from "@moduleFarm/components/dependencias/DependenciaList.vue"
export default {
    components: {
        List,
    },
}
</script>

<style></style>
