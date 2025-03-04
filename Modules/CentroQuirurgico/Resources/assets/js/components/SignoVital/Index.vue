<template>
    <div>
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"
        :IdAtencion="IdAtencion"
        :Atencion="Atencion"/>

        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.open($event)"
            :IdAtencion="IdAtencion"
            :Atencion="Atencion"
            :readMode="readMode"
            @submited="submited"
        />
    </div>
</template>

<script>

import ResourceForm from './SignoVitalForm.vue'
import ResourceList from './SignoVitalList.vue'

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
