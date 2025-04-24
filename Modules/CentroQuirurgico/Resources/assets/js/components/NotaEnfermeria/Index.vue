<template>
  <div>
    <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)" :IdAtencion="IdAtencion"
      :Atencion="Atencion" />
     <ResourceEdit ref="ResourceEdit" @click:crud="handleCrud" @submited="$refs.ResourceList.updateItem($event)" /> 
    <ResourceList ref="ResourceList" @click:crud="handleCrud" :IdAtencion="IdAtencion" :Atencion="Atencion"
      :readMode="readMode" />
  </div>
</template>

<script>

import ResourceForm from './NotaEnfermeriaForm.vue'
import ResourceList from './NotaEnfermeriaList.vue'
import ResourceEdit from './Detalle.vue'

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

