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

import ResourceForm from './TransaccionForm.vue'
import ResourceList from './TransaccionList.vue'

export default {
    components: {
       ResourceForm,
        ResourceList,
    },

}
</script>
