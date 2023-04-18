<template>
    <div>
        <!-- <pre>{{ _props }}</pre> -->

        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :Diagnosticos="Diagnosticos"
        />

        <ResourceList ref="ResourceList"
            :readMode="readMode"
            :IdEvolucion="IdEvolucion"

            :IdAtencion="IdAtencion"
            :IdPaciente="IdPaciente"
            :IdServicio="IdServicio"
            :IdMedicoSolicitante="IdMedicoSolicitante"
            :IdEspecialidadSolicitante="IdEspecialidadSolicitante"

            @click:crud="$refs.ResourceForm.openForm($event)"
            @click:open-respuesta="$refs.InterconsultaRespuestaForm.openForm($event)"

            :items="items"
            :loading="loading"
        />

        <InterconsultaRespuestaForm ref="InterconsultaRespuestaForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :IdTipoServicio="IdTipoServicio"
        />
    </div>
</template>

<script>

import ResourceForm from './InterconsultaForm.vue'
import ResourceList from './InterconsultaList.vue'
import InterconsultaRespuestaForm from './InterconsultaRespuestaForm.vue'

export default {
    props: {
        readMode: { type: Boolean, default: false },

        IdAtencion: { type: Number },
        IdPaciente: { type: Number },
        IdServicio: { type: Number },
        IdMedicoSolicitante: { type: Number },
        IdEspecialidadSolicitante: { type: Number },
        Diagnosticos: { type: Array, default: () => [] },

        IdTipoServicio: { type: Number },
        IdEvolucion: { type: Number },

        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
    },

    components: {
        ResourceForm,
        ResourceList,
        InterconsultaRespuestaForm,
    },

    methods: {
        getData() {
            this.$refs.ResourceList.getData()
        }
    }
}
</script>
