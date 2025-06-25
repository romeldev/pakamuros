<template>
  <div>
    <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)" :IdAtencion="IdAtencion"  :IdProgramacion="programacionCqx.IdProgramacion" 
      :Atencion="Atencion" />
     <ResourceEdit ref="ResourceEdit" @click:crud="handleCrud" @submited="$refs.ResourceList.updateItem($event)"  :IdProgramacion="programacionCqx.IdProgramacion" /> 
    <ResourceList ref="ResourceList" @click:crud="handleCrud" :IdAtencion="IdAtencion" :Atencion="Atencion"  :IdProgramacion="programacionCqx.IdProgramacion" 
      :readMode="readMode" />
  </div>
</template>

<script>

import ResourceForm from './NotaEnfermeriaForm.vue'
import ResourceList from './NotaEnfermeriaList.vue'
import ResourceEdit from './Detalle.vue'
import { mapState, mapGetters } from 'vuex'


export default {
  props: {
    IdAtencion: { type: Number },
    Atencion: { type: Object },
    readMode: { type: Boolean, default: false },
  },

  components: {
    ResourceForm,
    ResourceList,
    ResourceEdit,
  },
   data() {
        return {
            programacionCqx: null,
            form: new Form({
                IdProgramacion: null,

            }),
        }
    },
    mounted() {
        //   console.log("🆔 atencion:", this.atencion);
        this.$nextTick(() => {
             console.log('notapadre', this.atencion);
            if (this.atencion.AtencionPrevia === null) {
                this.programacionCqx = this.atencion.ProgramacionCqx
            }
            this.programacionCqx = this.atencion.AtencionPrevia.ProgramacionCqx
            //console.log(' Evaluando programacionCqx:', this.programacionCqx); // <--- esto lo fuerza
        });
    },
      computed: {
        ...mapState({
             atencion: (state) => state.cqx.atencion.data,

        }),


    },
  
  methods: {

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

