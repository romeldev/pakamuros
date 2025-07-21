<template>
    <div class="d-flex align-center justify-center mt-5">
        <v-btn @click="onConsultaAsegurado">consulta asegurado</v-btn>


        <ConsultaAsegurado ref="ConsultaAsegurado" />
    </div>
</template>

<script>
import ConsultaAsegurado from '@moduleSusalud/components/Acreditacion/ConsultaAsegurado.vue'
export default {
    components: {
        ConsultaAsegurado,
    },
    data() {
        return {
            admision: new Form({
                IdAtencion: null,
                IdPaciente: null,
                Acreditacion: null,
                // Acreditacion: {
                //     NroAutorizacion: '12345678',
                //     FechaAutorizacion: '2025-07-14T12:05',
                // },
            })
        }
    },

    methods: {
        onConsultaAsegurado() {
            this.$refs.consultaAsegurado.open()
        },
    },
}

</script>