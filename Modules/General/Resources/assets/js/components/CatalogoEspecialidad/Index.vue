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

import ResourceForm from './CatalogoEspecialidadForm.vue'
import ResourceList from './CatalogoEspecialidadList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
