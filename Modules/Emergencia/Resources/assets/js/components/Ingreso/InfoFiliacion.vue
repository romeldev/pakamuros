<template>
    <v-card outlined :loading="loading" color="blue lighten-4">
        <v-card-subtitle class="py-2">
            <v-icon left>{{ icon }}</v-icon>
            {{ title }}
        </v-card-subtitle>
        <v-card-text v-if="filiacion.idSiasis">
            <span>Código: {{ codigoFiliacion }}</span> <br>

            <span>F. Afiliado: {{ filiacion.AfiliacionFecha | moment('DD/MM/YYYY') }}</span> <br>

            <span>Establecimiento: </span> <br>
            <span>{{ filiacion.Establecimiento }} - {{ filiacion.DescEESSUbigeo }}</span> <br>
            <!-- <span>{{ filiacion.CodigoEstablAdscripcion }} - {{ filiacion.DescEESSUbigeo }}</span> <br> -->
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        filiacion: { type: Object, default: () => {} },
        loading: { type: Boolean },
    },

    data() {
        return {
            icon: 'mdi-alpha-s-box-outline',
            title: 'FILIACIÓN',
        }
    },

    computed: {
        codigoFiliacion() {
            if( this.filiacion.idSiasis){
                return [this.filiacion.AfiliacionTipoFormato, this.filiacion.AfiliacionNroFormato].join(' - ')
            }
            return ''
        }
    }
}
</script>

<style>

</style>
