<template>
    <div>
        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            :IdAtencion="IdAtencion"
            :IdCuenta="IdCuenta"
            :diagnosticos="diagnosticos"
            :IdServicio="IdServicio"
            :IdMedico="IdMedico"
        />
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :IdAtencion="IdAtencion"
            :IdCuenta="IdCuenta"
            :diagnosticos="diagnosticos"
            :IdTipoFinanciamiento="IdTipoFinanciamiento"
        />
    </div>
</template>

<script>
import ResourceForm from '../Solicitud/SolicitudForm.vue'
import ResourceList from '../Solicitud/SolicitudList.vue'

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

    methods: {
        getData(config) {
            this.$refs.ResourceList.getData(config)
        }
    }
}
</script>
