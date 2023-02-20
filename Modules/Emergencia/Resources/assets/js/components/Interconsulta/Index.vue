<template>
    <div>
        <!-- <pre>{{ _props }}</pre> -->
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :IdTipoServicio="IdTipoServicio"
        />

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            :IdTipoServicio="IdTipoServicio"
            :IdAtencion="IdAtencion"
            :IdEvolucion="IdEvolucion"
            :IdServicio="IdServicio"
            :IdPaciente="IdPaciente"
            :readMode="readMode"

            @click:open-respuesta="$refs.InterconsultaRespuestaForm.openForm($event)"
        />

        <InterconsultaRespuestaForm ref="InterconsultaRespuestaForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :IdTipoServicio="IdTipoServicio"
        />
    </div>
</template>

<script>

import ResourceForm from './InterconsultaSolicitudForm.vue'
import ResourceList from './InterconsultaList.vue'
import InterconsultaRespuestaForm from './InterconsultaRespuestaForm.vue'

export default {
    props: {
        IdTipoServicio: { type: Number },
        IdEvolucion: { type: Number },
        IdAtencion: { type: Number },
        IdServicio: { type: Number },
        IdPaciente: { type: Number },
        readMode: { type: Boolean, default: false },
    },

    components: {
        ResourceForm,
        ResourceList,
        InterconsultaRespuestaForm,
    },

    mounted() {
        // console.log('IdTipoServicio', this.IdTipoServicio)
    },

    methods: {
        getData() {
            this.$nextTick(() => {
                this.$refs.ResourceList.getData()
            })
        }
    }
}
</script>
