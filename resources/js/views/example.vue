<template>
    <div>
<<<<<<< HEAD
        <Referencias ref="Referencias" />
=======
        <AdmisionForm ref="AdmisionForm" />
>>>>>>> 7fbfd799c9539969fc1b7f564783f7b184547ba0
    </div>
</template>

<script>
<<<<<<< HEAD
import Referencias from '@moduleRefcon/components/Referencia/Index.vue';
export default {
    components: {
        Referencias
    },

    mounted() {
        // this.$nextTick(() => {
        //     this.$refs.ReferenciaForm.open({action: 'create'});
        // });
=======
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
>>>>>>> 7fbfd799c9539969fc1b7f564783f7b184547ba0
    }
}
</script>

<style>

</style>