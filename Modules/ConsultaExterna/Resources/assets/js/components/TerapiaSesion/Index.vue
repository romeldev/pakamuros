<template>
    <div>
        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.open($event)"
            :IdOrden="IdOrden"
            :items="items"
            :loading="loading"
            @update:items="$emit('update:items', $event)"
        />

        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
        />
    </div>
</template>

<script>

import ResourceForm from './SesionForm.vue'
import ResourceList from './SesionList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },

    props: {
        IdOrden: { type: Number },
        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
    }
}
</script>
