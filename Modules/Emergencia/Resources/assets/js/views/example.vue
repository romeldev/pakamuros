<template>
    <div>
        <AltaForm ref="AltaForm" />
    </div>
</template>

<script>
import AltaForm from '@moduleEmer/components/Alta/AltaFormDialog.vue'

export default {

    components: {
        AltaForm,
    },

    data() {
        return {
            IdAtencion: '502754',
        }
    },

    mounted() {
        this.$nextTick(() => {
            this.$refs.AltaForm.open(this.IdAtencion)
        })
    },
}
</script>

<style>

</style>
