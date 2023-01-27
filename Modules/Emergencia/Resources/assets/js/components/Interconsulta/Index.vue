<template>
    <div>
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :IdTipoServicio="IdTipoServicio"
        />

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            :IdTipoServicio="IdTipoServicio"
            :IdAtencion="IdAtencion"
            :IdServicioS="IdServicioS"
            :IdPaciente="IdPaciente"

            @click:open-respuesta="$refs.InterconsultaRespuestaForm.openForm($event)"
            @click:open-atencion="$refs.InterconsultaAtencionForm.openForm($event)"
        />

        <InterconsultaRespuestaForm ref="InterconsultaRespuestaForm"
            @submited="$refs.ResourceList.updateItem($event)"
        />
        <InterconsultaAtencionForm ref="InterconsultaAtencionForm"
            @submited="$refs.ResourceList.updateItem($event)"
        />

    </div>
</template>

<script>

import ResourceForm from './InterconsultaForm.vue'
import ResourceList from './InterconsultaList.vue'
import InterconsultaRespuestaForm from './InterconsultaRespuestaForm.vue'
import InterconsultaAtencionForm from './InterconsultaAtencionForm.vue'

export default {
    props: {
        IdTipoServicio: { type: Number },
        IdAtencion: { type: Number },
        IdServicioS: { type: Number },
        IdPaciente: { type: Number },
    },

    components: {
        ResourceForm,
        ResourceList,
        InterconsultaRespuestaForm,
        InterconsultaAtencionForm,
    },

    mounted() {
        // console.log('IdTipoServicio', this.IdTipoServicio)
    },

    computed: {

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
