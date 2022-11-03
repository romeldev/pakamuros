<template>
    <v-alert outlined
      color="primary"
      dark
      icon="mdi-vuetify"
      border="left"
      prominent
    >
        <v-row no-gutters>
            <v-col cols="12" sm="4">
                Cuenta: {{ atencion.IdCuenta }}
            </v-col>
            <v-col cols="12" sm="4">
                Servicio: {{ atencion.ServicioActual }}
            </v-col>
            <v-col cols="12" sm="4">
                Cama: {{ atencion.Cama }}
            </v-col>
            <v-col cols="12" sm="4">
                Paciente: {{ atencion.Paciente }}
            </v-col>
            <v-col cols="12" sm="4">
                Historia: {{ atencion.NroHistoria }}
            </v-col>
            <v-col cols="12" sm="4">
                Documento: {{ atencion.NroDocumento }}
            </v-col>
        </v-row>

    </v-alert>
</template>

<script>
export default {
    props: {
        atencion: { type: Object },
    },
}
</script>

<style>

</style>
