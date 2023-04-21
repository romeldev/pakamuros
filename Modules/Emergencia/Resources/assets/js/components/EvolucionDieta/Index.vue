<template>
    <div>
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
        />

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            :readMode="readMode"
            :IdEvolucion="IdEvolucion"
            :items="items"
            :loading="loading"
        />
    </div>
</template>

<script>

import ResourceForm from './EvolucionDietaForm.vue'
import ResourceList from './EvolucionDietaList.vue'

export default {
    props: {
        readMode: { type: Boolean, default: false },
        IdEvolucion: { type: Number },
        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
    },

    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
