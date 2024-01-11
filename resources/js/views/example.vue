<template>
    <div>
        <BuscarDistrito ref="BuscarDistrito" />
    </div>
</template>

<script>

export default {
    components: {
    },

    mounted() {
        this.$nextTick(() => {
            this.$refs.BuscarDistrito.open()
        })
    },
}
</script>

<style>

</style>