<template>
    <div>
        example.vue
        <v-btn @click="printInvoice()">printInvoice</v-btn>
    </div>
</template>

<script>
export default {


    methods: {
        printInvoice() {
            const url = `/emergencia/atenciones/123/print-ticket`
            window.open(url,'_blank');
        },
    }
}
</script>

<style>

</style>
