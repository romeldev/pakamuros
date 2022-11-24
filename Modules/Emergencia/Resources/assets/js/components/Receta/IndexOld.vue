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
            :IdVisitaMedica="IdVisitaMedica"
        />
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :IdAtencion="IdAtencion"
            :IdCuenta="IdCuenta"
            :diagnosticos="diagnosticos"
            :IdTipoFinanciamiento="IdTipoFinanciamiento"
            :puntosCarga="puntosCarga"
            :IdVisitaMedica="IdVisitaMedica"
        />
    </div>
</template>

<script>
import ResourceForm from './RecetaForm.vue'
import ResourceList from './RecetaList.vue'

export default {
    props: {
        diagnosticos: { type: Array, default: () => [] },

        IdTipoFinanciamiento: { type: Number },
        IdAtencion: { type: Number },
        IdCuenta: { type: Number },

        IdServicio: { type: Number },
        IdMedico: { type: Number },

        IdVisitaMedica: { type: Number },
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    data() {
        return {

            config: new Form({
                IdAtencion: null,
                IdCuenta: null,
                IdServicio: null,
                IdMedico: null,
                IdVisitaMedica: null,
            }),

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
            this.config.fill(config)
            console.log('Receta > Index > getData() > config:', this.config.data())
            return
            this.$refs.ResourceList.getData()
        },

        openForm(config){
            this.$nextTick(() => {
                this.$refs.ResourceForm.openForm(config)
            })
        }

    }
}
</script>
