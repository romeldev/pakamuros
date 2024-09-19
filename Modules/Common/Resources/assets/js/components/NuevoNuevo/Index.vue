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

import ResourceForm from './NuevoNuevoForm.vue'
// import ResourceForm from './CrearPaquete.vue'
import ResourceList from './NuevoNuevoList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
