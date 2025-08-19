<template>
    <div>
        <ResourceList ref="ResourceList"
            @click:crud="$refs.SesionEjecutar.open($event)"
            @click:triaje-crud="$refs.SesionTriaje.open($event)"
            :IdOrdenTerapia="IdOrdenTerapia"
            :items="items"
            :IdAtencion="IdAtencion"
            :loading="loading"
            @update:items="$emit('update:items', $event)"
            :loadedOrder="loadedOrder"
        />

        <SesionEjecutar ref="SesionEjecutar"
            @submited="$refs.ResourceList.updateItem($event)"
            :estados="estados"
            :IdAtencion="IdAtencion"
            :items="items"
        />

        <SesionTriaje ref="SesionTriaje"
            @submited="$refs.ResourceList.updateItem($event)"
            :Paciente="Paciente"
            :IdAtencion="IdAtencion"
        />
    </div>
</template>

<script>

import SesionEjecutar from './SesionEjecutar.vue'
import ResourceList from './SesionList.vue'
import SesionTriaje from './SesionTriaje.vue'

export default {
    components: {
        SesionEjecutar,
        ResourceList,
        SesionTriaje,
    },

    props: {
        IdOrdenTerapia: { type: Number },
        Paciente: { type: Object, default: {} },
        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
        loadedOrder: { type: Boolean, default: false },
        estados: { type: Array, default: () => [] },
        IdAtencion: { type: Number },
    }
}
</script>
