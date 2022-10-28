<template>
    <v-card outlined :loading="loading">
        <v-card-subtitle class="d-flex py-2">
            <v-icon v-if="icon" left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn icon small @click="expand=!expand">
                <v-icon>{{ expand? 'mdi-menu-up': 'mdi-menu-down' }}</v-icon>
            </v-btn>
        </v-card-subtitle>
        <v-divider class="my-0"></v-divider>

        <v-card-text v-show="expand" class="pa-0">
            <ul class="list-items">
                <li>Paciente: {{ paciente.ApellidosNombres }}</li>
                <li>Documento: {{ paciente.NroDocumento }}</li>
                <li>Historia: {{ paciente.NroHistoriaClinica }}</li>
                <li>Edad: {{ paciente.EdadText }}</li>
                <li>Sexo: {{ paciente.Sexo }}</li>
                <li>Ocupacion: {{ paciente.Ocupacion }}</li>
                <li>EstadoCivil: {{ paciente.EstadoCivil }}</li>
            </ul>
        </v-card-text>
    </v-card>
</template>

<script>
export default {

    props: {
        paciente: { type: Object, default: () => {} },
        loading: { type: Boolean, default: false },
    },

    data() {
        return {
            icon: 'mdi-account',
            title: 'PACIENTE',
            expand: true,
        }
    },
}
</script>

<style scoped>
    .list-items {
        list-style: none;
        padding-top: 12px;
        padding-left: 12px;
    }
</style>
