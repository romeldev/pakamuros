<template>
    <v-row>
        <v-col cols="12" sm="4">

            <PanelEvolucion />
            <!-- <EvolucionList ref="EvolucionList"
                :IdAtencion="atencion.IdAtencion"
                @click:crud="handleCrud"
                @unselect="handleUnselect"
            /> -->
        </v-col>

        <v-col cols="12" sm="8">
            <EvolucionForm ref="EvolucionForm" 
                @onClose="$refs.EvolucionList.selectEvolucion(null)"
                @select:evolucion="$refs.EvolucionList.selectEvolucion($event)"
            />
        </v-col>
    </v-row>
</template>

<script>

import EvolucionForm from '../../components/Evolucion/_EvolucionForm.vue'
import EvolucionList from '../../components/Evolucion/EvolucionList.vue'
import PanelEvolucion from '../../components/Panel/PanelEvolucion.vue'

import { mapState } from 'vuex'

export default {
    components: {
        EvolucionForm,
        EvolucionList,
        PanelEvolucion,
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
    },

    watch: {

    },

    mounted() {

    },

    methods: {
        handleCrud(event) {
            this.$nextTick(() => {
                this.$refs.EvolucionForm.open(event)
            })
        },

        handleUnselect(event) {
            console.log('handleUnselect')
            this.$nextTick(() => {
                this.$refs.EvolucionForm.close()
            })
        }
    }
}
</script>

<style>

</style>
