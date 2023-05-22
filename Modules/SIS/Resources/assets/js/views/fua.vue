<template>
    <div>
        <v-btn>Imprime Fua</v-btn>

        <FuaAtencionForm ref="FuaAtencionForm" />
    </div>
</template>

<script>
import FuaAtencionForm from '../components/Fua/FuaAtencionForm.vue'
export default {
    components: {
        FuaAtencionForm,
    },

    mounted() {
        this.$nextTick(() => {
            this.$refs.FuaAtencionForm.open(449294)
        })
    },
}
</script>

<style>

</style>
