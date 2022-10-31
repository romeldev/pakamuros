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
                <li>Cuenta : {{ atencion.IdCuenta }}</li>
                <li>Tipo Servicio : {{ atencion.TipoServicio }}</li>
                <li>Origen : {{ atencion.Origen }}</li>
                <li>Servicion Ingreso : {{ atencion.ServicioIngreso }}</li>
                <li>Medico Ingreso : {{ atencion.MedicoIngreso }}</li>
                <li>Fecha : {{ atencion.FechaHoraIngreso | moment('DD/MM/YYYY HH:mm') }}</li>
                <li>Gravedad : {{ atencion.Gravedad }}</li>
                <li>Financiamiento : {{ atencion.FuenteFinanciamiento }}</li>
            </ul>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        atencion: { type: Object, default: () => {} },
        loading: { type: Boolean, default: false },
    },

    data() {
        return {
            icon: 'mdi-file',
            title: 'ADMISION',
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
