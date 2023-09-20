<template>
    <div>
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
        />

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            :readMode="readMode"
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
        readMode: { type: Boolean, default: false },

        IdAtencion: { type: Number },
        IdPaciente: { type: Number },
        IdServicio: { type: Number },
        IdMedicoSolicitante: { type: Number },
        IdEspecialidadSolicitante: { type: Number },
        IdTipoServicio: { type: Number },
        IdEvolucion: { type: Number },

        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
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
