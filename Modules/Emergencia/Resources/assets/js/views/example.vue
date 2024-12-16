<template>
    <div>
        asdfsd

        <FuaForm ref="FuaForm" />
    </div>
</template>

<script>

import FuaForm from '@moduleSIS/components/Fua/FuaForm.vue'
export default {
    components: {
        FuaForm,
    },

    mounted() {
        // this.$refs.FuaForm.open({action: 'create', item: { IdAtencion: '362954' }})
    }
}
</script>

<style>

</style>
