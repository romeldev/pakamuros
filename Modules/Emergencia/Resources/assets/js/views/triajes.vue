<template>
    <div class="pt-3">
        <ResourceList
            ref="resourceList"
            @click:crud="$refs.resourceForm.openForm($event)"
            :IdTipoServicio="IdTipoServicio"
            :IdServicioIngreso="IdServicioIngreso"
        />
        <ResourceForm
            ref="resourceForm"
            @submited="$refs.resourceList.updateItem($event)"
            :IdTipoServicio="IdTipoServicio"
            :IdServicioIngreso="IdServicioIngreso"
        />
    </div>
</template>

<script>
import ResourceForm from './../components/Triaje/TriajeForm.vue'
import ResourceList from './../components/Triaje/TriajeList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },

    data() {
        return {
            IdTipoServicio: 2,
            IdServicioIngreso: 299,
        }
    },

    async mounted() {
    },

    methods: {
        getData(IdAtencion) {
            this.$refs.resourceList.getData(IdAtencion)
        }
    }
}
</script>
