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
                { value: 5, text: 'Farmacia', hasPack: true },
                { value: 21, text: 'Rayos X', hasPack: true },
                { value: 20, text: 'Ecografía General', hasPack: false },
                { value: 23, text: 'Ecografía Obstetricia', hasPack: false },
                { value: 22, text: 'Tomografía', hasPack: true },
                { value: 3, text: 'Patologia Clinica', hasPack: true },
                { value: 2, text: 'Anatomia Patologia', hasPack: true },
                { value: 11, text: 'Banco Sangre', hasPack: true },
                { value: 0, text: 'Otros CPT', hasPack: false },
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
