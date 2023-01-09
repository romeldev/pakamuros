<template>
    <v-card outlined :loading="loading">
        <v-card-subtitle class="py-2">
            <v-icon left>{{ icon }}</v-icon>
            {{ title }}
        </v-card-subtitle>
        <v-card-text>
            {{ preAdmision.ApellidosNombres }} <br>
            Edad: {{ preAdmision.EdadDescripcion }} <br>
            Sexo: {{ preAdmision.TipoSexo }} <br>
            {{ preAdmision.DocIdentidad }}: {{ preAdmision.NroDocumento }} <br>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        preAdmision: { type: Object, default: () => {} },
        loading: { type: Boolean },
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
