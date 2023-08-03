<template>
    <div>
        hola
    </div>
</template>

<script>
export default {
    data() {
        return {

    mounted() {
        this.startSocket()
    },

    beforeDestroy() {
        this.finishSocket()
    },

    methods: {
        startSocket() {
            Echo.private('auth').listen('.tcp-message', (e) => {
                console.log(e.payload.message)
               
            })
        },

        finishSocket() {
            Echo.leave("auth");
        },
    }
}
</script>

<style>

</style>
