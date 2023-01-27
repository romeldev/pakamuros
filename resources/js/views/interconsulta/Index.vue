<template>
    <div>
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
        />

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            @click:open-respuesta="$refs.InterconsultaRespuestaForm.openForm($event)"
            @click:open-atencion="$refs.InterconsultaAtencionForm.openForm($event)"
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
