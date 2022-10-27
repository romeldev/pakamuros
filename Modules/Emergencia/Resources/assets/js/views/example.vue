<template>
    <div>
        <v-btn @click="click()">CLICK</v-btn>

        <ConsultaFiliacionSis
             ref="ConsultaFiliacionSis"
        />
    </div>
</template>

<script>

export default {
    methods: {
        click() {

            
            this.$toast('error', 'mensaje de prueba', { position: 'toast-top-full-width'})
        },
    }
}
</script>

<style>

</style>
