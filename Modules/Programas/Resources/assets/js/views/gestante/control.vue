<template>
    <v-card tile :outlined="false">

        <v-card-text>
            <v-row>
                <v-col cols="12" sm="6" md="3" lg="2">
                    historico
                </v-col>
                <v-col cols="12" sm="6" md="9" lg="10">
                    <ControlPrenatal
                        :atencion="atencion"
                        :controlGestante="controlGestante"
                    />
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex';

import ControlPrenatal from '../../components/HcMaterna/ControlPrenatal.vue';

export default {
    components: {
        ControlPrenatal,
    },

    data() {
        return {
            
        }
    },

    computed: {
        ...mapState({
            atencion: state => state.programas.atencion.atencion,
            controlGestante: state => state.programas.atencion.controlGestante,
        }),
    },
}
</script>

<style>

</style>