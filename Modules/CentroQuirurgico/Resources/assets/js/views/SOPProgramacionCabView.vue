<template>
    <div>
        <SOPProgramacionCabList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef"
            @click:row="$emit('click:row', $event)">
        </SOPProgramacionCabList>
        <SOPProgramacionCabForm ref="formRef" @event:success="$refs.listRef?.getRecords()"></SOPProgramacionCabForm>
    </div>
</template>

<script>
import SOPProgramacionCabList from "@moduleCQX/components/SOPProgramacionCab/SOPProgramacionCabList.vue";
import SOPProgramacionCabForm from "@moduleCQX/components/SOPProgramacionCab/SOPProgramacionCabForm.vue";
export default {
    components: {
        SOPProgramacionCabList,
        SOPProgramacionCabForm
    }
};
</script>
