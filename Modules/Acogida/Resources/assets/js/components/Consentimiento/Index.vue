<template>
    <div>
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
        />
        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
           
        />
    </div>
</template>

<script>

import ResourceForm from './ConsentimientoForm.vue'
import ResourceList from './ConsentimientoList.vue'

export default {
    components: {
       ResourceForm,
        ResourceList,
    },
}
</script>
