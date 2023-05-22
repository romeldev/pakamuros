<template>
    <v-card outlined>
        <v-card-subtitle class="py-2">
            <v-icon left>{{ icon }}</v-icon>
            {{ title }}
        </v-card-subtitle>
        <v-card-text>
            {{ ApellidosNombres }} <br>
            <span v-if="Edad">Edad: {{ Edad }}</span> <br>
            <span v-if="Sexo">Sexo: {{ Edad }}</span> <br>
            <span v-if="DocIdentidad">{{ DocIdentidad }}: {{ NroDocumento }} </span> <br>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        ApellidosNombres: { type: String },
        Edad: { type: String },
        Sexo: { type: String },
        DocIdentidad: { type: String },
        NroDocumento: { type: String },
    },

    data() {
        return {
            icon: 'mdi-human-male',
            title: 'PACIENTE',
        }
    }
}
</script>

<style>

</style>