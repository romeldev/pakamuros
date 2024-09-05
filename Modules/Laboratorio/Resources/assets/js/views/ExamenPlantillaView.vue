<template>
    <div>
        <List @click:crud="(act, esPlantilla, data) => $refs.formRef?.openForm(act, esPlantilla, data)" ref="listRef" />
        <Form ref="formRef" @event:success="$refs.listRef?.getData(false)" />
    </div>
</template>

<script>
import List from "@moduleLab/components/ExamenPlantilla/ExamenPlantillaList.vue"
import Form from "@moduleLab/components/ExamenPlantilla/ExamenPlantillaForm.vue"
export default {
    components: {
        List,
        Form
    },
}
</script>

<style></style>
