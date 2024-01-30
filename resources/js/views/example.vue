<template>
    <div>
        <Referencias ref="Referencias" />
    </div>
</template>

<script>
import Referencias from '@moduleRefcon/components/Referencia/Index.vue';
export default {
    components: {
        Referencias
    },

    mounted() {
        // this.$nextTick(() => {
        //     this.$refs.ReferenciaForm.open({action: 'create'});
        // });
    }
}
</script>

<style>

</style>