<template>
    <div>
        <ResourceList :IdAtencion="IdAtencion" ref="resourceList" @click:crud="$refs.resourceForm.openForm($event)" />
        <ResourceForm :IdAtencion="IdAtencion" ref="resourceForm" @submited="$refs.resourceList.updateItem($event)" />
    </div>
</template>

<script>
import ResourceForm from './VisitaForm.vue'
import ResourceList from './VisitaList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },

    props: {
        IdAtencion: { type: Number, default: 5 },
    },

    methods: {

        getData(IdAtencion) {
            this.$refs.resourceList.getData(IdAtencion)
        }
    }
}
</script>
