<template>
    <div class="ma-3">
        <List @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef" />
    </div>
</template>

<script>
import List from "@moduleFarm/components/regenerar/RegenerarList.vue"
export default {
    components: {
        List,
    },
}
</script>
