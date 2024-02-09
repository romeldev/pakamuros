<template>
    <div>
        <OdontoList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef" />
        <OdontoForm ref="formRef" @event:success="$refs.listRef?.getData(false)" />
    </div>
</template>

<script>
import OdontoList from "@moduleGeneral/components/Odonto/OdontoList.vue"
import OdontoForm from "@moduleGeneral/components/Odonto/OdontoForm.vue"
export default {
    components: {
        OdontoList,
        OdontoForm
    },
}
</script>

<style></style>
