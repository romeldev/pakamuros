<template>
    <div>
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"/>

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.open($event)"
            @click:registrar="$refs.ResourceForm.open($event)"
            :readMode="readMode"
        />
    </div>
</template>

<script>

import ResourceForm from './SeguimientoForm.vue'
import ResourceList from './SeguimientoList.vue'

export default {
    props: {
        readMode: { type: Boolean, default: false },
    },

    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
