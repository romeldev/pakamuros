<template>
    <div>
        <CitaAsignadaList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef"></CitaAsignadaList>
        <CitaAsignadaForm ref="formRef" @event:success="$refs.listRef?.getRecords()"></CitaAsignadaForm>
    </div>
</template>

<script>
import CitaAsignadaList from "@moduleArchivo/components/citaAsignada/CitaAsignadaList.vue";
// import CitaAsignadaForm from "@moduleArchivo/components/citaAsignada/CitaAsignadaForm.vue";
import CitaAsignadaForm from "@moduleArchivo/components/citaAsignada/CitaAsignadaRegenerar.vue";
export default {
    components: {
        CitaAsignadaList,
        CitaAsignadaForm
    }
};
</script>
