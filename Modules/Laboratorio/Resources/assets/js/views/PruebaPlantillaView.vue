<template>
    <div>
        <List @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef" />
        <Form ref="formRef" @event:success="$refs.listRef?.getData(false)" />
    </div>
</template>

<script>
import List from "@moduleLab/components/PruebaPlantilla/PruebaPlantillaList.vue"
import Form from "@moduleLab/components/PruebaPlantilla/PruebaPlantillaForm.vue"
export default {
    components: {
        List,
        Form
    },
}
</script>

<style></style>
