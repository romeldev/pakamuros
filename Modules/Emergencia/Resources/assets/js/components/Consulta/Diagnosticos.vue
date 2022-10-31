<template>
    <div>
        <ResourceList :IdAtencion="IdAtencion" ref="resourceList" @click:crud="$refs.resourceForm.openForm($event)"
            @refresh:items="handleRefreshItems"
        />
        <ResourceForm :IdAtencion="IdAtencion" ref="resourceForm" @submited="$refs.resourceList.updateItem($event)" />
    </div>
</template>

<script>
import ResourceForm from './../Diagnostico/DiagnosticoForm.vue'
import ResourceList from './../Diagnostico/DiagnosticoList.vue'

export default {
    props: {
        IdAtencion: { type: Number },
        items: { type: Array, default: () => [] },
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    methods: {
        handleRefreshItems(data){
            this.$emit('refresh:items', data)
        },

        getData() {
            this.$refs.resourceList.getData()
        },
    }
}
</script>
