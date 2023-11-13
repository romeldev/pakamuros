<template>
    <!-- <v-card outlined>
        <v-card-subtitle>
            {{  title  }}
        </v-card-subtitle>
    </v-card> -->

    <v-row>
        <v-col cols="12" sm="6" md="4">
            <ApGestante :form="form"/>
        </v-col>
        <v-col cols="12" sm="6" md="4">
            DEL RECIEN NACIDO
        </v-col>
        <v-col cols="12" sm="6" md="4">
            TODOS
        </v-col>
    </v-row>

</template>

<script>
import { mapState } from 'vuex';

import ApGestante from '../../components/Preventivas/ApGestante.vue';

export default {

    components: {
        ApGestante,
    },

    data() {
        return {
            title: 'ACTIVIDADES PREVENTIVAS',

            semanas: Array.from({length: 27}, (v, i) => i + 13),

            form: new Form({

                // General
                Peso: null,
                Talla: null,
                Presion: null,

                // Gestante
                Cpn: null,
                EdadGest: null,
                AlturaUterina: null,
                PartoVertical: null,
                ControlPuerp: null,


                // Recien Nacido
                EdadGestRn: null,
                Apgar1: null,
                Apgar5: null,
                CorteTardioCordon: null,

                // Todos
                Cred: null,
                RnPrematuro: null,
                BajoPesoNacer: null,
                EnferCongenita: null,
                NroFamiliaresGest: null,

                Pab: null,
                Tap: null,
                ConsejeriaNutricional: null,
                ConsejeriaIntegral: null,
                Imc: null,

                // Joven y Adulto
                EvaluacionIntegral: null,

                // EdultoMayor
                Vacam: null,
                TamizajeSaludMental: null,
            }),
        }
    },

    async mounted() {
        await this.$store.dispatch('externa/atencion/getActividadesPreventivas')
    },

    computed: {
        ...mapState({
            periodo: state => state.externa.atencion.periodoGestante,
        }),

        controles() {
            return this.periodo.Controles || [];
        },
    },
}
</script>

<style>

</style>