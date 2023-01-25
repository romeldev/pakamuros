<template>
    <div>
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"
            :IdClasificacion="IdClasificacion"
            :readMode="readMode"
        />

        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.openForm($event)"
            :IdEvolucion="IdEvolucion"
            :IdClasificacion="IdClasificacion"
            @update:diagnosticos="$emit('update:diagnosticos', $event)"
            :readMode="readMode"
        />
    </div>
</template>

<script>

import ResourceForm from './EvolucionDiagnosticoForm.vue'
import ResourceList from './EvolucionDiagnosticoList.vue'

export default {
    props: {
        IdClasificacion: { type: Number },
        diagnosticos: { type: Array, default: () => [] },
        readMode: { type: Boolean },
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    data() {
        return {
            IdEvolucion: null,
        }
    },

    methods: {
        getData(IdEvolucion=null) {
            this.IdEvolucion = IdEvolucion
            console.log('IdEvolucion', this.IdEvolucion)
            this.$nextTick(() => {
                this.$refs.ResourceList.getData()
            })
        }
    }
}
</script>
