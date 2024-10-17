<template>
    <div class="pa-3">
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
        />

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.open($event)"
        />
    </div>
</template>

<script>

import ResourceForm from './AtencionForm.vue'
import ResourceList from './AtencionList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
