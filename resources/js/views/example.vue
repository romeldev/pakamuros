<template>
    <div>
        <pre>{{printers}}</pre>
    </div>
</template>

<script>
import { mapState } from 'vuex'
export default {
    data() {
        return {
            isTaskRunning : false,
        }
    },

    computed: {
        ...mapState({
            printers: state => state.printer.printers,
            connections: state => state.printer.connections,
        }),
    },

    mounted() {
        // this.$store.dispatch('printer/fetchPrinters').finally(() => {

        //     this.$store.dispatch('printer/fetchConnections')
        //     setInterval(() => {
        //         this.$store.dispatch('printer/fetchConnections')
        //     }, 10*1000)
        // })
        
    },
}
</script>

<style>

</style>
