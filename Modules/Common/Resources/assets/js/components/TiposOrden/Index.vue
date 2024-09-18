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

import ResourceForm from './TiposOrdenForm.vue'
import ResourceList from './TiposOrdenList.vue'

export default {
    components: {
       ResourceForm,
        ResourceList,
    },

}
</script>
