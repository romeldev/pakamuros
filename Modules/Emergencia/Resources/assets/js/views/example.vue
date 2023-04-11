<template>
    <div> 
        <ConsultaFiliacionSis ref="ConsultaFiliacionSis" hide-button-accept />
    </div>
</template>

<script>
export default {
    mounted() {
        this.$nextTick(() => {
            this.$refs.ConsultaFiliacionSis.open()
        })
    }
}
</script>

<style>

</style>
