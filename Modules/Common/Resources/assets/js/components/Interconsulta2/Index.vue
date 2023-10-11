<template>
    <div>
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :diagnosticos="diagnosticos"
        />

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            :readonly="readonly"
            :IdEvolucion="IdEvolucion"
            :IdAtencion="IdAtencion"
            :IdPaciente="IdPaciente"
            :IdServicio="IdServicio"
            :IdMedicoSolicitante="IdMedicoSolicitante"
            :IdEspecialidadSolicitante="IdEspecialidadSolicitante"
            :items="items"
            :loading="loading"
        />
    </div>
</template>

<script>

import ResourceForm from './InterconsultaForm.vue'
import ResourceList from './InterconsultaList.vue'

export default {
    props: {
        readonly: { type: Boolean, default: false },

        IdAtencion: { type: Number },
        IdPaciente: { type: Number },
        IdServicio: { type: Number },
        IdMedicoSolicitante: { type: Number },
        IdEspecialidadSolicitante: { type: Number },
        IdTipoServicio: { type: Number },
        IdEvolucion: { type: Number },

        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },

        diagnosticos: { type: Array, default: () => [] },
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
