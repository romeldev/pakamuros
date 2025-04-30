<template>
    <v-card outlined>
        <v-card-title class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-0">
            <ImgPacientesList></ImgPacientesList>
        </v-card-text>
    </v-card>
</template>

<script>
import ImgPacientesList from "./ImgPacientesList.vue";
export default {
    components: {
        ImgPacientesList
    },
    data: () => ({
        title: "RESULTADOS DE ESTUDIOS",
        icon: "mdi-folder-multiple-image",

    }),
    mounted() {
        // this.getMeta();
    },
    methods: {

    },

}
</script>

<style></style>
