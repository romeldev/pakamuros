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

import ResourceForm from './ProgramacionForm.vue'
import ResourceList from './ProgramacionList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },

    // mounted() {
    //     this.$nextTick( () => {
    //         this.$refs.ResourceForm.open({action: 'create', item: null})
    //     })
    // }
}
</script>
