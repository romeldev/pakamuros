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

            :IdOrden="IdOrden"

            :items="items"
            :loading="loading"
        />

        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :atencion="atencion"
            :diagnosticos="diagnosticos"
            @generaTicket="$refs.ResourceList.generaTicket($event)"
            @generaPrescripcion="$refs.ResourceList.generaPrescripcion($event)"

            :IdFarmacia="IdFarmacia"
            :enablePrescriptor="enablePrescriptor"
            :IdServicio="IdServicio"
            :IdOrden="IdOrden"
        />
    </div>
</template>

<script>
import ResourceForm from './RecetaForm.vue'
import ResourceList from './RecetaList.vue'

export default {
    props: {
        readonly: { type: Boolean, default: false },
        atencion: { type: Object, default: () => {} },
        diagnosticos: { type: Array, default: () => [] },
        IdServicio: { type: Number },
        IdMedico: { type: Number },

        SecuenciaEstancia: { type: Object, default: () => {} },
        IdEvolucion: { type: Number },


        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },

        IdFarmacia: { type: Number },
        enablePrescriptor: { type: Boolean, default: false },

        IdOrden: { type: Number },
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
