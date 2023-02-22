<template>
    <div>
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
        />

        <ResourceList ref="ResourceList"
            @click:open-respuesta="$refs.ResourceForm.openForm($event)"
        />

    </div>
</template>

<script>

import ResourceForm from './InterconsultaRespuestaForm.vue'
import ResourceList from './InterconsultaList.vue'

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
    },
}
</script>
