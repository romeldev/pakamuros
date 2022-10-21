<template>
    <div>
        <v-btn @click="click()">CLICK</v-btn>

        <BuscarEstablecimiento ref="BuscarEstablecimiento" />
    </div>
</template>

<script>

export default {


    methods: {
        click() {
            this.$refs.BuscarEstablecimiento.openForm()
        },
    }
}
</script>

<style>

</style>
