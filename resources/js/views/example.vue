<template>
    <div>
        <AdmisionForm ref="AdmisionForm" />
    </div>
</template>

<script>
import AdmisionForm from '@moduleCE/components/Admision/AdmisionForm.vue'
export default {
    components: {
        AdmisionForm
    },

    data() {
        return {

        }
    },

    methods: {
        
    },

    mounted() {
        this.$nextTick(() => {
            this.$refs.AdmisionForm.open({
                action: 'edit',
                item: {
                    IdAtencion: '664643', // romel dev
                    // IdAtencion: '667634' // prod
                }
            })
        })
    }
}
</script>

<style>

</style>