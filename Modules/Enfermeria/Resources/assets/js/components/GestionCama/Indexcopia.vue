<template>
    <div>
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"/>

        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.open($event)"
            :readMode="readMode"
            :IdAtencion="IdAtencion"
            :IdEmpleado="IdEmpleado"
            :SecuenciaEstancia="SecuenciaEstancia"
        />
    </div>
</template>

<script>

import ResourceForm from './GestionCamaForm.vue'
import ResourceList from './GestionCamaList.vue'

export default {
    props: {
        readMode: { type: Boolean, default: false },
        IdAtencion: { type: Number },
        IdEmpleado: { type: Number },
        SecuenciaEstancia: { type: Number },
    },

    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
