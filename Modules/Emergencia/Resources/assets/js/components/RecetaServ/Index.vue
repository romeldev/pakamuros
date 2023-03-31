<template>
    <div>
        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            :atencion="atencion"
            :estancia="estancia"
            :diagnosticos="diagnosticos"
            :IdEvolucion="IdEvolucion"
            :IdMedico="IdMedico"
            :readMode="readMode"
        />

        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :atencion="atencion"
            :estancia="estancia"
            :diagnosticos="diagnosticos"
        />
    </div>
</template>

<script>
import ResourceForm from './RecetaServForm.vue'
import ResourceList from './RecetaServList.vue'

export default {
    props: {
        atencion: { type: Object, default: () => {} },
        estancia: { type: Object, default: () => {} },
        diagnosticos: { type: Array, default: () => [] },
        IdEvolucion: { type: Number, default: null },
        IdMedico: { type: Number, default: null },
        readMode: { type: Boolean, default: false },
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    mounted() {
    },
}
</script>
