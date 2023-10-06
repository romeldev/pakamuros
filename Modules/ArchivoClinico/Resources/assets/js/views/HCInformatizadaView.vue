<template>
    <div>
        <HCInformatizadoList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef"></HCInformatizadoList>
    </div>
</template>

<script>
import HCInformatizadoList from "@moduleArchivo/components/hcInformatizada/HCInformatizadoList.vue";
export default {
    components: {
        HCInformatizadoList,
    }
};
</script>
