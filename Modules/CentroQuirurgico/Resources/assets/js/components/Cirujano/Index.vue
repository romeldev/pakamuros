<template>
    <!-- <div>
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"
        :IdAtencion="IdAtencion"
        :programacion="programacion" 
       />
       <ResourceEdit ref="ResourceEdit" @click:crud="handleCrud" @submited="$refs.ResourceList.updateItem($event)" /> 


       <ResourceList ref="ResourceList" @click:crud="handleCrud" :IdAtencion="IdAtencion"  :programacion="programacion" 
       :IdCuenta="atencion.IdCuenta"   @submited="submited"
       :readMode="readMode" />
    </div> -->
    <div>
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)" :IdAtencion="IdAtencion" :IdProgramacion="programacionCqx.IdProgramacion" />
        <ResourceEdit ref="ResourceEdit" @click:crud="handleCrud" @submited="$refs.ResourceList.updateItem($event)" :IdProgramacion="programacionCqx.IdProgramacion" />
        <ResourceList ref="ResourceList" @click:crud="handleCrud" :IdProgramacion="programacionCqx.IdProgramacion" @submited="submited" :readMode="readMode" />
    </div>
</template>

<script>

import ResourceForm from  './CirujanoForm.vue'
import ResourceList from './ReporteCirujanoList.vue'
import ResourceEdit from './DetalleCirujano.vue'

import { mapState } from 'vuex';


export default {
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
        programacionCqx: {
            type: Object,
            default: () => null
        },
     
    },

    components: {
        ResourceForm,
        ResourceList,
        ResourceEdit
    },
    data() {
    return {
      submited: false // o el valor que desees por defecto
    };
  },
    mounted(){
   // console.log("hijo index cirujano",this.programacionCqx)
  },
    computed: {
        ...mapState({
             atencion: state => state.cqx.atencion.data,
            programacion: state => state.cqx.atencion.programacion,
        })
    },
 

    methods:{

        // submited(event){
        //     this.$emit('submited', { item: event.item, action : event.action })
        // }
        handleCrud(event) {
            if (event.action === 'edit' || event.action === 'show') {
                this.$refs.ResourceEdit.open2(event);
            } else if (event.action === 'delete' || event.action === 'create' || event.action === 'cerrarnota') {
                this.$refs.ResourceForm.open(event);
            } else {
                this.$refs.ResourceForm.open(event);
            }
        },


        closeEditForm() {
            this.isEditing = false;
            this.currentItem = null;
        }
        
    }
}
</script>
