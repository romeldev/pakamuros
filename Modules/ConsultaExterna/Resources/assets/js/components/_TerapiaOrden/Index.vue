<template>
    <div>
        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.open($event)"
        />

        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
        />
    </div>
</template>

<script>

import ResourceForm from './TerapiaOrdenForm.vue'
import ResourceList from './TerapiaOrdenList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
