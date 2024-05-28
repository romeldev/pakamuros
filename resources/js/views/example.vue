<template>
    <div>
        <v-btn @click="$refs.Firma.open()">FIRMAR</v-btn>
        <Firma ref="Firma" />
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
                    IdAtencion: '631557'
                }
            })
        })
    }
}
</script>

<style>

</style>