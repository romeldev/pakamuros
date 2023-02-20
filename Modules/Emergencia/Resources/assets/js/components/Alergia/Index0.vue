<template>
    <div>
        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            :paciente="paciente"
        />

        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
        />
    </div>
</template>

<script>
import ResourceForm from './AlergiaForm.vue'
import ResourceList from './AlergiaList.vue'

import { mapState } from 'vuex'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },

    data() {
        return {
            dialog: false,
        }
    },

    computed: {
        ...mapState({
            paciente: (state) => state.emergencia.atencion.paciente,
        }),
    },

    mounted() {
        // this.$store.dispatch('emergencia/atencion/getAlergias')
    },

    methods: {
        open() {
            this.dialog = true
        }
    }
}
</script>
