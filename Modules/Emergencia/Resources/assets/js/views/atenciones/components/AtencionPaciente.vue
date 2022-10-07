<template>
    <v-card outlined>
        paciente info
    </v-card>
</template>

<script>
export default {
    props: {
        paciente2: {
            type: Object,
            default: () => {},
        }
    },

    data() {
        return {
            paciente: {},
        }
    },

    methods: {
        async loadData(IdPaciente) {
            try {
                const { data } = await axios.get(`/emergencia/pacientes/${IdPaciente}`)
            } catch (error) {
                this.$toast('error', error.message)
            }
        }
    }
}
</script>

<style>

</style>