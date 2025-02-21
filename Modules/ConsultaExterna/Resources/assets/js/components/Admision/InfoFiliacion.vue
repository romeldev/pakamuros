<template>
    <v-card  :color="esDeNuestroEstab?'blue lighten-5': 'red lighten-5'" outlined>
        <!-- {{ info.CodigoEstab +' '+ config.CodigoEstablecimiento}} -->

        <v-card-text v-if="info.IdSiaSis">
            <!--ID: {{ info.IdSiaSis }}<br> -->
            Código: {{ info.CodigoAsegurado }}<br>
            Estab: {{ `${info.CodigoEstab} - ${info.DescripcionEstab}` }}<br>
            Ubicación: {{ info.UbicacionEstab }}

            <span v-if="info.FechaCaducidad">
                <br>
                F.Caducidad: {{ info.FechaCaducidad? this.$moment(info.FechaCaducidad).format('DD/MM/YYYY'): '' }}
            </span>
        </v-card-text>
    </v-card>
</template>

<script>

import { mapState } from 'vuex';
export default {
    props: {
        info: {
            type: Object,
            default: () => ({})
        },
    },

    computed: {
        ...mapState({
            config: state => state.system.config,
        }),

        esDeNuestroEstab() {
            return this.info.CodigoEstab == this.config.CodigoEstablecimiento

        }
    },
}
</script>

<style>

</style>