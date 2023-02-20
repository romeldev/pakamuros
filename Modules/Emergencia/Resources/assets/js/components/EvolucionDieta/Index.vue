<template>
    <div>
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"
            :IdEvolucion="IdEvolucion"
        />

        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.openForm($event)"
            :IdEvolucion="IdEvolucion"
            :readMode="readMode"
        />
    </div>
</template>

<script>

import ResourceForm from './EvolucionDietaForm.vue'
import ResourceList from './EvolucionDietaList.vue'

export default {
    props: {
        IdEvolucion: { type: Number },
        readMode: { type: Boolean, default: false },
    },

    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
