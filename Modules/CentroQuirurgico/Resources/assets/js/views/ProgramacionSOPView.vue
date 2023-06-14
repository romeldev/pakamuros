<template>
    <div>
        <ProgramacionSOPList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef"></ProgramacionSOPList>
        <ProgramacionSOPForm ref="formRef" @event:success="$refs.listRef?.getRecords()"></ProgramacionSOPForm>
    </div>
</template>

<script>
import ProgramacionSOPList from "@moduleCQX/components/programacionSOP/ProgramacionSOPList.vue";
import ProgramacionSOPForm from "@moduleCQX/components/programacionSOP/ProgramacionSOPForm.vue";
export default {
    components: {
        ProgramacionSOPList,
        ProgramacionSOPForm
    }
};
</script>
