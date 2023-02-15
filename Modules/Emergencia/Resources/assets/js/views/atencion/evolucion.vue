<template>
    <v-row>
        <v-col cols="12" sm="7" md="8">
            <Evolucion ref="Evolucion"/>
        </v-col>
        <v-col cols="12" sm="5" md="4">
            <EvolucionList @selected="handeSelected"/>
        </v-col>
    </v-row>
</template>

<script>

import Evolucion from '../../components/Evolucion/Index.vue'
import EvolucionList from '../../components/Evolucion/EvolucionList.vue'

export default {
    components: {
        Evolucion,
        EvolucionList,
    },

    methods: {
        handeSelected({item, index}) {
            this.$refs.Evolucion.openForm({action: 'show', item, index})
        }
    }
}
</script>

<style>

</style>
