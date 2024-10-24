<template>
    <div>
        <ArchiveroList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef"></ArchiveroList>
        <ArchiveroForm ref="formRef" @event:success="$refs.listRef?.getRecords()"></ArchiveroForm>
    </div>
</template>

<script>
import ArchiveroList from './ArchiveroList.vue'
import ArchiveroForm from './ArchiveroForm.vue'

export default {
    components: {
        ArchiveroList,
        ArchiveroForm,
    }
}
</script>

<style>

</style>
