<template>
    <v-row>
        <v-col cols="12" sm="7" md="8">
            <EvolucionForm ref="EvolucionForm"
                :loading="loading"
                @submited="$refs.EvolucionList.updateItem($event)"
            />
        </v-col>
        <v-col cols="12" sm="5" md="4">
            <EvolucionList ref="EvolucionList"
                @selected="handeSelected"
                @unselected="handeUnselected"
                :loading="loading"
                @click:crud="$refs.EvolucionForm.openForm($event)"
                :evolucionActual="evolucionActual"
            />
        </v-col>
    </v-row>
</template>

<script>

import EvolucionForm from '../../components/Evolucion/EvolucionForm.vue'
import EvolucionList from '../../components/Evolucion/EvolucionList.vue'

import { mapState, mapGetters } from 'vuex'

export default {
    components: {
        EvolucionForm,
        EvolucionList,
    },

    data() {
        return {
            loading: false,
        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,
        }),

        ...mapGetters({
            estanciaActual: 'emergencia/atencion/GET_ESTANCIA_ACTUAL',
            evolucionActual: 'emergencia/evolucion/GET_EVOLUCION_ACTUAL',
        }),
    },

    mounted() {
        this.getData()
    },

    methods: {
        handeSelected({item, index}) {
            this.$refs.EvolucionForm.openForm({action: 'show', item, index})
        },

        handeUnselected(){
            this.$refs.EvolucionForm.closeForm()
        },

        async getData() {
            this.loading = true
            await this.$store.dispatch('emergencia/evolucion/loadData', this.atencion.IdAtencion)
            this.loading = false
        },
    }
}
</script>

<style>

</style>
