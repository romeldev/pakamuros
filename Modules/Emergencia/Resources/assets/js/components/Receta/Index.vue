<template>
    <div>
        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            :IdAtencion="IdAtencion"
            :IdCuenta="IdCuenta"
            :diagnosticos="diagnosticos"
            :IdServicio="IdServicio"
            :IdMedico="IdMedico"
            :puntosCarga="puntosCarga"
        />
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :IdAtencion="IdAtencion"
            :IdCuenta="IdCuenta"
            :diagnosticos="diagnosticos"
            :IdTipoFinanciamiento="IdTipoFinanciamiento"
            :puntosCarga="puntosCarga"
        />
    </div>
</template>

<script>
import ResourceForm from '../Receta/RecetaForm.vue'
import ResourceList from '../Receta/RecetaList.vue'

export default {
    props: {
        IdAtencion: { type: Number },
        IdCuenta: { type: Number },
        IdServicio: { type: Number },
        IdMedico: { type: Number },
        diagnosticos: { type: Array, default: () => [] },
        IdTipoFinanciamiento: { type: Number },
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    data() {
        return {
            puntosCarga: [
                { value: 5, text: 'Farmacia' },
                { value: 21, text: 'Rayos X' },
                { value: 20, text: 'Ecografía General' },
                { value: 23, text: 'Ecografía Obstetricia' },
                { value: 22, text: 'Tomografía' },
                { value: 2, text: 'Patologia Clinica' },
                { value: 3, text: 'Anatomia Patologia' },
                { value: 11, text: 'Banco Sangre' },
            ]
        }
    },

    methods: {
        getData(config) {
            this.$refs.ResourceList.getData(config)
        }
    }
}
</script>
