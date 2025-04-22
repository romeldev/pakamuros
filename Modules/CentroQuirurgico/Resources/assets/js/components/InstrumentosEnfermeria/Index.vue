  <!--<template>
   <div>
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"
        />
        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.open($event)"
            :readMode="readMode"
            @submited="submited"
        />
    </div> 
</template>-->

    <template>
        <div>
            <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)" :IdAtencion="IdAtencion" :IdProgramacion="programacionCqx.IdProgramacion" />
            <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.open($event)"  :IdProgramacion="programacionCqx.IdProgramacion" @submited="submited" :readMode="readMode" />
        </div>
    </template>
   <script>

import ResourceForm from './InstrumentosEnfermeriaForm.vue'
import ResourceList from './InstrumentosEnfermeriaList.vue'
import { mapState, mapGetters } from 'vuex'

export default {
    props: {

        IdAtencion: { type: Number },
        atencion: { type: Object },
        readMode: { type: Boolean, default: false },

        programacionCqx: {
            type: Object,
            default: () => null
        },
    },


    components: {
        ResourceForm,
        ResourceList,
    },
    mounted() {
        console.log("hijo index instrumentoenfermeria", this.programacionCqx)
    },

    methods:{
        submited(event){
            this.$emit('submited', { item: event.item, action : event.action })
        }
        
    }
}
</script>
