<template>
    <div>
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"
            :IdEvolucion="IdEvolucion"
        />

        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.openForm($event)"
            :IdEvolucion="IdEvolucion"
            :IdAtencion="IdAtencion"
            :readMode="readMode"
        />
    </div>
</template>

<script>

import ResourceForm from './EvolucionDietaForm.vue'
import ResourceList from './EvolucionDietaList.vue'

export default {
    props: {
        IdAtencion: { type: Number },
        IdEvolucion: { type: Number },
        readMode: { type: Boolean, default: false },
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    data() {
        return {
            
        }
    },

    methods: {
        async getData() {
            await this.$refs.ResourceList.getData()
        }
    }
}
</script>
