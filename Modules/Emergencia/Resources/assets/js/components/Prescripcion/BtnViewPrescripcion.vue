<template>
    <div v-if="!$vuetify.breakpoint.xsOnly && !$vuetify.breakpoint.lgOnly">
        <v-btn
            @click="printPrescripcion()"
            title="Imprimir prescripcion"
            class="info ml-2"
            x-small
        >
            <v-icon size="20">mdi-file-eye-outline</v-icon>&nbsp;Prescripción
        </v-btn>
    </div>
    <div v-else>
        <v-btn
            @click="printPrescripcion()"
            title="Imprimir prescripcion"
            class="ml-1" icon
            x-small
        >
            <v-icon color="info" size="20">mdi-file-eye</v-icon>
        </v-btn>
    </div>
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
