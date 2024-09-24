<template>
    <div>
        <List @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef" />
        <Form ref="formRef" @event:success="$refs.listRef?.getData(false)" />
    </div>
</template>

<script>
import List from "@moduleEpi/components/diabetes/DiabetesList.vue"
import Form from "@moduleEpi/components/diabetes/DiabetesForm.vue"
export default {
    components: {
        List,
        Form
    },
}
</script>

<style></style>
