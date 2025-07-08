<template>
    <div>
        <ResourceList ref="resourceList" @click:crud="$refs.resourceForm.openForm($event)"/>
        <ResourceForm ref="resourceForm" @submited="$refs.resourceList.updateItem($event)"/>
    </div>
</template>

<script>
import ResourceForm from './HojaValoracionForm.vue'
import ResourceList from './HojaValoracionList.vue'

export default {

    components: {
        ResourceForm,
        ResourceList,
    },

    methods: {
        // getData() {
        //     this.$refs.resourceList.getData()
        // }
    }
}
</script>
