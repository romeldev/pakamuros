<template>
    <div class="pt-3">
        <ResourceForm
            ref="ResourceForm"
            :IdTipoServicio="IdTipoServicio"
            @submited="$refs.ResourceList.updateItem($event)"
        />

        <ResourceList
            ref="ResourceList"
            :IdTipoServicio="IdTipoServicio"
            @click:crud="$refs.ResourceForm.openForm($event)"
        />
    </div>
</template>

<script>
import ResourceList from './../components/Triaje/TriajeList.vue'
import ResourceForm from './../components/Triaje/TriajeForm.vue'

export default {
    components: {
        ResourceList,
        ResourceForm,
    },

    data() {
        return {
            IdTipoServicio: 2,
        }
    },

}
</script>
