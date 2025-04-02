<template>
    <v-row>
        <v-col cols="12" md="12" lg="6">
            <ResourceForm ref="ResourceForm"
                @submited="$refs.PrescripcionHistory.updateItem($event)"
                :IdEvolucion="IdEvolucion"
                :readonly="readonly"
                :evoluciones="evoluciones"
            />
        </v-col>
        <v-col cols="12" md="12" lg="6">
            <PrescripcionHistory ref="PrescripcionHistory"
                :evoluciones="evoluciones"
                :IdEvolucion="IdEvolucion"
            />
        </v-col>
    </v-row>
</template>

<script>

import ResourceForm from './PrescripcionForm.vue'
import PrescripcionHistory from './PrescripcionHistory.vue'

export default {
    props: {
        readonly: { type: Boolean, default: false },
        
        IdEvolucion: { type: Number },

        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },

        evoluciones: { type: Array, default: () => [] },
    },

    components: {
        ResourceForm,
        PrescripcionHistory,
    },

    methods: {
        setData(IdEvolucion, Prescripcion) {
            this.$refs.ResourceForm.setData(IdEvolucion, Prescripcion)
        },
    },
}
</script>
