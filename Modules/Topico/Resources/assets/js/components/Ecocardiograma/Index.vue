<template>
    <div>
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :IdAtencion="IdAtencion"
            :Atencion="Atencion"
            :Paciente="Paciente"
        />

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.open($event)"
            :IdAtencion="IdAtencion"
            :Atencion="Atencion"
            :readMode="readMode"
        />
    </div>
</template>

<script>

import ResourceForm from './EcocardiogramaForm.vue'
import ResourceList from './EcocardiogramaList.vue'

export default {
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        Paciente: { type: Object },
        readMode: { type: Boolean, default: false },
    },
    components: {
        ResourceForm,
        ResourceList,
    },

}
</script>
