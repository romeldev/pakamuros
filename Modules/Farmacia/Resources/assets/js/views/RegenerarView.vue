<template>
    <div class="ma-3">
        <List @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef" />
        <Form ref="formRef" @event:success="$refs.listRef?.getItems(false)" />
    </div>
</template>

<script>
import List from "@moduleFarm/components/regenerar/RegenerarList.vue"
import Form from "@moduleFarm/components/regenerar/RegenerarForm.vue"
export default {
    components: {
        List,
        Form
    },
}
</script>
