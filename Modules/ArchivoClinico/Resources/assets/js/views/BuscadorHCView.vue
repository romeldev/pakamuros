<template>
    <div>
        <BuscadorHCList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef"></BuscadorHCList>
    </div>
</template>

<script>
import BuscadorHCList from "@moduleArchivo/components/buscador/BuscadorHCList.vue";
export default {
    components: {
        BuscadorHCList,
    }
};
</script>
