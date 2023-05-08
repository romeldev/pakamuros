<template>
    <div>
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"/>

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.open($event)"
            @click:registrar="$refs.KardexBoard.open($event)"
            :readMode="readMode"
            :IdAtencion="IdAtencion"
            :IdEmpleado="IdEmpleado"
            :SecuenciaEstancia="SecuenciaEstancia"
        />

        <KardexBoard ref="KardexBoard" />
    </div>
</template>

<script>

import ResourceForm from './KardexForm.vue'
import ResourceList from './KardexList.vue'
import KardexBoard from './KardexBoard.vue'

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
        KardexBoard,
    },
}
</script>
