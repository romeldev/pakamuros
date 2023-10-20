<template>
    <div>
        <DialogPrinter ref="DialogPrinter" multiple/>
    </div>
</template>

<script>
import DialogPrinter from '@moduleCommon/components/Dialog/DialogPrinter.vue'
export default {
    components: {
        DialogPrinter,
    },

    data() {
        return {
            
        }
    },

    mounted() {

        

        const items = [
            {
                source: 'url',
                content: 'http://sgh.test/common/receta-servs/74246/ticket',
                printer: null,
            },
        ]
        this.$refs.DialogPrinter.open(items)
    },
}
</script>

<style>

</style>
