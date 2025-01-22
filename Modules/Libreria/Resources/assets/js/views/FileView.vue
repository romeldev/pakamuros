<template>
    <div>
        <List @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef" />
        <Form ref="formRef" @event:success="$refs.listRef?.getData(false)" />
    </div>
</template>

<script>
import List from "@moduleLib/components/file/FileList.vue"
import Form from "@moduleLib/components/file/FileForm.vue"
export default {
    components: {
        List,
        Form
    },
}
</script>

<style></style>
