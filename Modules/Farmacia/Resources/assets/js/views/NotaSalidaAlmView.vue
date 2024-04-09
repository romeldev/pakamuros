<template>
    <div>
        <List @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef" />
        <Form ref="formRef" @event:success="$refs.listRef?.getData(false)" />
    </div>
</template>

<script>
import List from "@moduleFarm/components/notaSalidaAlm/NotaSalidaAlmList.vue"
import Form from "@moduleFarm/components/notaSalidaAlm/NotaSalidaAlmForm.vue"
export default {
    components: {
        List,
        Form
    },
}
</script>

<style></style>
