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

import ResourceForm from './InterconsultaSolicitudForm.vue'
import ResourceList from './InterconsultaList.vue'

export default {

    components: {
        ResourceForm,
        ResourceList,
    },
    
    methods: {
        getData() {
            this.$nextTick(() => {
                this.$refs.ResourceList.getData()
            })
        }
    }
}
</script>
