<template>
    <v-btn
        @click="printPrescripcion()"
        title="Imprimir prescripcion"
        class="info ml-2"
        x-small
    >
        <v-icon left>mdi-file-eye-outline</v-icon>
        Prescripción
    </v-btn>
</template>

<script>

export default {
    props: {
        IdEvolucion: { type: Number },
    },

    components: {
    },

    methods: {
        printPrescripcion() {
            window.open(`/emergencia/evoluciones/${this.IdEvolucion}/reporte-prescripcion`, '_blank')
        },
    }
}
</script>
