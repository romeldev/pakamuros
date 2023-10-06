<template>
    <div>
        <ResourceList ref="ResourceList"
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

import ResourceList from './InterconsultaList.vue'

export default {
    props: {
        readonly: { type: Boolean, default: true },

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
        ResourceList,
    },

    methods: {
        getData() {
            this.$refs.ResourceList.getData()
        }
    }
}
</script>
