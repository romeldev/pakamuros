<template>
    <v-alert outlined
      color="primary"
      dark
      icon="mdi-vuetify"
      border="left"
      prominent
      class="mb-0"
    >
        <v-row no-gutters>
            <v-col cols="12" sm="4">
                Cuenta: {{ IdCuenta }}
            </v-col>
            <v-col cols="12" sm="4">
                Servicio: {{ Servicio }}
            </v-col>
            <v-col cols="12" sm="4">
                Cama: {{ Cama }}
            </v-col>
            <v-col cols="12" sm="4">
                Paciente: {{ Paciente.ApellidosNombres }}
            </v-col>
            <v-col cols="12" sm="4">
                Historia: {{ Paciente.NroHistoriaClinica }}
            </v-col>
            <v-col cols="12" sm="4">
                Documento: {{ Paciente.NroDocumento }}
            </v-col>
        </v-row>
    </v-alert>
</template>

<script>
export default {
    props: {
        Paciente: { type: Object, default: () => {} },
        IdCuenta: { type: Number },
        Cama: { type: String },
        Servicio: { type: String },
    },
}
</script>

<style>

</style>
