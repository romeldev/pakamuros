<template>
    <div>
        <pre>{{info}}</pre>
        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.openForm($event)"
            :IdAtencion="IdAtencion"
            :IdServicio="IdServicio"
            :IdMedico="IdMedico"

            :IdTipoFinanciamiento="IdTipoFinanciamiento"
            :IdCuenta="IdCuenta"
        />
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"
            :IdAtencion="IdAtencion"
            :IdServicio="IdServicio"
            :IdMedico="IdMedico"

            :IdTipoFinanciamiento="IdTipoFinanciamiento"
            :IdCuenta="IdCuenta"
        />
    </div>
</template>

<script>
import ResourceForm from './VisitaMedicaForm.vue'
import ResourceList from './VisitaMedicaList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },

    props: {
        IdAtencion: { type: Number },
        IdServicio: { type: Number },
        IdMedico: { type: Number },
        IdTipoFinanciamiento: { type: Number },
        IdCuenta: { type: Number },
    },

    computed: {
        info() {
            return {
                'IdAtencion': this.IdAtencion,
                'IdServicio': this.IdServicio,
                'IdMedico': this.IdMedico,
                'IdTipoFinanciamiento': this.IdTipoFinanciamiento,
                'IdCuenta': this.IdCuenta,
            }
        },
    },

    methods: {
        getData() {
            this.$refs.ResourceList.getData()
        }
    }
}
</script>
