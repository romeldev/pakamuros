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

import ResourceForm from './ConsultorioForm.vue'
import ResourceList from './ConsultorioList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
