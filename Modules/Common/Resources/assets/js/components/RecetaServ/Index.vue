<template>
    <div>
        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            :readMode="readMode"

            :atencion="atencion"
            :diagnosticos="diagnosticos"
            :IdServicio="IdServicio"
            :IdMedico="IdMedico"

            :SecuenciaEstancia="SecuenciaEstancia"
            :IdEvolucion="IdEvolucion"

            :items="items"
            :loading="loading"

            :evoluciones="evoluciones"
        />

        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :atencion="atencion"
            :IdServicio="IdServicio"
            :diagnosticos="diagnosticos"
        />
    </div>
</template>

<script>
import ResourceForm from './RecetaServForm.vue'
import ResourceList from './RecetaServList.vue'

export default {
    props: {
        readMode: { type: Boolean, default: false },

        atencion: { type: Object, default: () => {} },
        diagnosticos: { type: Array, default: () => [] },
        IdServicio: { type: Number, default: null },
        IdMedico: { type: Number, default: null },

        SecuenciaEstancia: { type: Number, default: null },
        IdEvolucion: { type: Number, default: null },

        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },

        evoluciones: { type: Array, default: () => [] },
        
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    methods: {
        getData() {
            this.$refs.ResourceList.getData()
        }
    }
}
</script>
