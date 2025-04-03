<template>
    <div>
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"
        />
        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.open($event)"
            :readMode="readMode"
            @submited="submited"
        />
    </div>
</template>

<script>

import ResourceForm from './InstrumentosEnfermeriaForm.vue'
import ResourceList from './InstrumentosEnfermeriaList.vue'

export default {
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    methods:{

        submited(event){
            this.$emit('submited', { item: event.item, action : event.action })
        }
        
    }
}
</script>
