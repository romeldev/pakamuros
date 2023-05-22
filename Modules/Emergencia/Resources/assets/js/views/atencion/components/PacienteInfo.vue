<template>
    <v-card outlined>
        <v-card-subtitle>
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
        </v-card-subtitle>
        <v-card-text>
            <v-row no-gutters>
                <v-col cols="12">Nombre: {{ paciente.ApellidosNombres }}</v-col>
                <v-col cols="6">Sexo: {{ paciente.TipoSexo }}</v-col>
                <v-col cols="6">Edad: {{ paciente.EdadText }}</v-col>
                <v-col cols="6">F.Nacimiento: {{ paciente.FechaNacimiento | moment('DD/MM/YYYY') }}</v-col>
                <v-col cols="6">N° Hijo: {{ paciente.NroOrdenHijo }}</v-col>
                <v-col cols="6">Etnia: {{ paciente.Etnia }}</v-col>
                <v-col cols="6">Idioma: {{ paciente.Idioma }}</v-col>

                <v-col cols="12">Estado Civil: {{ paciente.EstadoCivil }}</v-col>
                <v-col cols="12">Grado Instruccion: {{ paciente.GradoInstruccion }}</v-col>

                <v-col cols="6">Telefono: {{ paciente.Telefono }}</v-col>
                <v-col cols="6">Correo: {{ paciente.Email }}</v-col>
                <v-col cols="12">Procedencia: {{ paciente.Procedencia }}</v-col>
                <v-col cols="12">Ocupacion: {{ paciente.Ocupacion }}</v-col>
                <v-col cols="12">Observacion: {{ paciente.Observacion }}</v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        paciente: { type: Object, default: () => {} }
    },

    data() {
        return {
            icon: 'mdi-folder-account-outline',
            title: 'PACIENTE',
        }
    }
}
</script>

<style>

</style>
