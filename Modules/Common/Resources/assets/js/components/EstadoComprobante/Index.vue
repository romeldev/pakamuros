<template>
    <div>
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
        />
        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.open($event)"
        />
    </div>
</template>

<script>

import ResourceForm from './EstadoComprobanteForm.vue'
import ResourceList from './EstadoComprobanteList.vue'

export default {
    components: {
       ResourceForm,
        ResourceList,
    },

}
</script>
