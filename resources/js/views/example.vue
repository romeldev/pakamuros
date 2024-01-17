<template>
    <div>
        <!-- <ConsultaSis ref="ConsultaSis" /> -->

        <AdmisionForm ref="AdmisionForm" />
    </div>
</template>

<script>
import AdmisionForm from '../../../Modules/ConsultaExterna/Resources/assets/js/components/Admision/AdmisionForm.vue';
export default {
    components: {

        AdmisionForm
    },

    mounted() {
        this.$nextTick(() => {

            // const item = {
            //     IdProgramacion: 37788,
            //     HoraInicio: '10:45',
            //     HoraFin: '11:00',
            //     EsCitaAdicional:  false,
            // }

            const item = {
                IdProgramacion: 38508,
                HoraInicio: '08:00',
                HoraFin: '08:15',
                EsCitaAdicional:  false,
            }

            this.$refs.AdmisionForm.open({action: 'create', item});
        });
    },
}
</script>

<style>

</style>