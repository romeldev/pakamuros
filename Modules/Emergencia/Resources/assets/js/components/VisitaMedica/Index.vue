<template>
    <div>
        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.openForm($event)"
            :IdAtencion="IdAtencion"
            :IdServicio="IdServicio"
            :IdMedico="IdMedico"
        />
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"
            :IdAtencion="IdAtencion"
            :IdServicio="IdServicio"
            :IdMedico="IdMedico"
        />
    </div>
</template>

<script>
import ResourceForm from './VisitaMedicaForm.vue'
import ResourceList from './VisitaMedicaList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },

    props: {
        IdAtencion: { type: Number },
        IdServicio: { type: Number },
        IdMedico: { type: Number },
    },

    methods: {
        getData() {
            this.$refs.ResourceList.getData()
        }       
    }
}
</script>
