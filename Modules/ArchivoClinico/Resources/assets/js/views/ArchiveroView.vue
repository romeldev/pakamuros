<!-- <template>
    <div>
        <ArchiveroList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef"></ArchiveroList>
        <ArchiveroForm ref="formRef" @event:success="$refs.listRef?.getRecords()"></ArchiveroForm>
    </div>
</template>

<script>
import ArchiveroList from "@moduleArchivo/components/archivero/ArchiveroList.vue";
import ArchiveroForm from "@moduleArchivo/components/archivero/ArchiveroForm.vue";
export default {
    components: {
        ArchiveroList,
        ArchiveroForm
    }
};
</script> -->

<template>
    <archivero />
</template>

<script>
import archivero from '../components/archivero/Index.vue'

export default {
    components: {
        archivero,
    },
}
</script>

<style>

</style>
