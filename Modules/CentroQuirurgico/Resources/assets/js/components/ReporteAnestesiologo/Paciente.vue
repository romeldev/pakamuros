<template>
    <!-- <v-card outlined color="red lighten-5" :loading="loading"> -->
    <v-card outlined  :loading="loading">
        <v-card-subtitle class="py-2">
            <span class="font-weight-bold">
                {{ paciente.ApellidosNombres || null }}
            </span>
        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="4">
                    Edad: {{ paciente.Edad || null }}
                </v-col>
                <v-col cols="12" sm="4">
                    N° Historia: {{ paciente.NumeroHistoria || null }}
                </v-col>
                <v-col cols="12" sm="4">
                    N° Archivo: {{ paciente.NumeroArchivo || null }}
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        paciente: {
            type: Object,
            defaul: () => {}
        },

        loading: {
            type: Boolean,
            default: false
        }
    }

}
</script>

<style>

</style>