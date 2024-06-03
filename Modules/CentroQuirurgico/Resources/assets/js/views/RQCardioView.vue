<template>
    <div>
        <List @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef" />
        <Form ref="formRef" @event:success="$refs.listRef.getData(false)" />
    </div>
</template>

<script>
import List from "@moduleCQX/components/RQCardio/RQCardioList.vue"
import Form from "@moduleCQX/components/RQCardio/RQCardioForm.vue"
export default {
    components: {
        List,
        Form
    },
}
</script>

<style></style>
