<template>
    <v-card class="mx-auto mt-5" width="400" flat>
        <v-card-text class="text-center">
            <v-btn class="info" @click="$refs.ConsultaReferencia.open()">Consultar Referencia</v-btn>
        </v-card-text>

        <ConsultaReferencia ref="ConsultaReferencia" />

        <ConsultaColegioMedico ref="ConsultaColegioMedico" />

        <AdmisionForm ref="AdmisionForm" />
    </v-card>
</template>

<script>
import AdmisionForm from '@moduleCE/components/Admision/AdmisionForm.vue'

export default {

    components: {
        AdmisionForm,
    },


    mounted() {
        this.$nextTick(() => {
            // this.$refs.ConsultaReferencia.open()

            this.$refs.ConsultaColegioMedico.open()

            // this.$refs.AdmisionForm.open({
            //     action: 'create',
            //     item: {
            //         IdProgramacion: 39952,
            //         HoraInicio: '11:00',
            //         HoraFin: '11:15',
            //     }
            // })

            // this.$refs.AdmisionForm.open({
            //     action: 'show',
            //     item: {
            //         IdAtencion: '684410',
            //     }
            // })
        })

    }
}
</script>

<style>

</style>