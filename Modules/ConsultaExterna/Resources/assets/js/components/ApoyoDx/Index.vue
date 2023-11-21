<template>
    <div>
        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            :readonly="readonly"

            :atencion="atencion"
            :diagnosticos="diagnosticos"
            :IdServicio="IdServicio"
            :IdMedico="IdMedico"

            :SecuenciaEstancia="SecuenciaEstancia"
            :IdEvolucion="IdEvolucion"

            :items="items"
            :loading="loading"
        />

        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :atencion="atencion"
            :diagnosticos="diagnosticos"
            :IdPrograma="IdPrograma"
        />
    </div>
</template>

<script>
import ResourceForm from './ApoyoDxForm.vue'
import ResourceList from './ApoyoDxList.vue'

export default {
    props: {
        readonly: { type: Boolean, default: false },

        atencion: { type: Object, default: () => {} },
        diagnosticos: { type: Array, default: () => [] },
        IdServicio: { type: Number, default: null },
        IdMedico: { type: Number, default: null },

        SecuenciaEstancia: { type: Number, default: null },
        IdEvolucion: { type: Number, default: null },

        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
        IdPrograma: { type: Number },
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    mounted() {

    },

    methods: {
        getData() {
            this.$refs.ResourceList.getData()
        }
    }
}
</script>
