<template>
    <v-card outlined :loading="loading">
        <v-card-subtitle class="py-2">
            <v-icon size="20">{{ icon }}</v-icon>&nbsp;{{ title }}
        </v-card-subtitle>
        <v-card-text>
            {{ preAdmision.ApellidosNombres }} <br>
            Edad: {{ preAdmision.EdadDescripcion }} <br>
            Sexo: {{ preAdmision.TipoSexo }} <br>
            {{ preAdmision.DocIdentidad }}: {{ preAdmision.NroDocumento }} <br>
             <!-- Solo mostrar si es mujer -->
            <div v-if="preAdmision.TipoSexo === 'Femenino'">
                Condición Materna: {{ preAdmision.CondicionMaterna }}
            </div>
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
    },
      mounted() {
       // console.log('PreAdmisión al montar:', this.preAdmision);
    }
}
</script>

<style>

</style>
