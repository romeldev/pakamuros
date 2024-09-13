<template>
    <div>
        <List @click:crud="(act, data) => $refs.formRef?.open(act, data)" ref="listRef" />
        <Form ref="formRef" @event:success="$refs.listRef.getData(false)" />
    </div>
</template>

<script>
import List from "@moduleCQX/components/RQ/CargaLab/CargaLabList.vue"
import Form from "@moduleCQX/components/RQ/CargaLab/CargaLabForm.vue"
export default {
    components: {
        List,
        Form
    },
}
</script>

<style></style>
