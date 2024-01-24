<template>
    <div>
        <ReferenciaForm ref="ReferenciaForm" />
    </div>
</template>

<script>
import ReferenciaForm from '@moduleRefcon/components/Referencia/ReferenciaForm.vue';
export default {
    components: {
        ReferenciaForm
    },

    mounted() {
        this.$nextTick(() => {
            this.$refs.ReferenciaForm.open({action: 'create'});
        });
    }
}
</script>

<style>

</style>