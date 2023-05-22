<template>
    <div>
        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            :IdAtencion="IdAtencion"
            :IdCuenta="IdCuenta"
        />
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
        />
    </div>
</template>

<script>
import ResourceForm from './VisitaForm.vue'
import ResourceList from './VisitaList.vue'

export default {
    props: {
        IdAtencion: { type: Number },
        IdCuenta: { type: Number },
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    data() {
        return {
            // IdAtencion: null,
            // IdCuenta: null,
        }
    },

    methods: {

    }
}
</script>
