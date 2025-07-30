<template>
    <div>
        <ResourceList ref="ResourceList"
            :items="items"
            :loading="loading"
            :readonly="readonly"
            :atencion="atencion"
            :diagnosticos="diagnosticos"
            :IdServicio="IdServicio"
            :IdMedico="IdMedico"
            :SecuenciaEstancia="SecuenciaEstancia"
            :IdEvolucion="IdEvolucion"
            @click:crud="$refs.ResourceForm.openForm($event)"
            :isMinimizado="isMinimizado"

        />

        <ResourceForm ref="ResourceForm"
            
            :isMinimizado="isMinimizado"
            :atencion="atencion"
            :diagnosticos="diagnosticos"
            :IdFarmacia="IdFarmacia"
            :enablePrescriptor="enablePrescriptor"
            :IdServicio="IdServicio"
            @update:isMinimizado="val => isMinimizado = val"
            @submited="$refs.ResourceList.updateItem($event)"
            @generaTicket="$refs.ResourceList.generaTicket($event)"
            @generaPrescripcion="$refs.ResourceList.generaPrescripcion($event)"
        />
    </div>
</template>

<script>
import ResourceForm from './RecetaForm.vue'
import ResourceList from './RecetaList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },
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
    },

    
    data() {
        return {
            isMinimizado: false,
            // mostrarFormulario: false,
            recetaActual: null,
            action: 'create',
            index: 0,
            apiResource: 'recetas',
        }
    },

    methods: {
        getData() {
            this.$refs.ResourceList.getData()
        }
    }
}
</script>
