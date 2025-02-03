<template>
    <div>
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"/>

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.open($event)"
            @click:registrar="$refs.ResourceForm.open($event)"
            :readMode="readMode"
            :IdAtencion="IdAtencion"
            :IdEmpleado="IdEmpleado"
            :IdServicio="IdServicio"
            :Secuencia="Secuencia"
        />
    </div>
</template>

<script>

import ResourceForm from './KardexForm.vue'
import ResourceList from './KardexList.vue'

export default {
    props: {
        readMode: { type: Boolean, default: false },
        IdAtencion: { type: Number },
        IdEmpleado: { type: Number },
        IdServicio: { type: Number },
        Secuencia: { type: Number },
    },

    components: {
        ResourceForm,
        ResourceList,
    },
}
</script>
