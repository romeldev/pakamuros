<template>
    <div>
        <!-- <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"/> -->
        <ResourceForm ref="ResourceForm" @submited="handleSubmited" />
        


        <ResourceEdit ref="ResourceEdit"   @click:crud="handleCrud"   />
<!-- 
        <ResourceEdit ref="ResourceEdit"   v-if="isEditing" :item="currentItem"
        :IdAtencion="IdAtencion"
        :Atencion="Atencion"
        :readMode="readMode"
    />

 -->

<!-- @click:crud="$refs.ResourceForm.open($event)" -->
        <ResourceList ref="ResourceList" 
        @click:crud="handleCrud"
            :IdAtencion="IdAtencion"
            :Atencion="Atencion"
            :readMode="readMode"
        />
  

    </div>
</template>

<script>

import ResourceForm from './NotaEnfermeriaForm.vue'
import ResourceList from './NotaEnfermeriaList.vue'
import ResourceEdit from './Detalle.vue'

export default {
    // data() {
    //     return {
    //         isEditing: false,
    //         currentItem: null
    //     };
    // },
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
    methods:{
        fetchData() {
            // Implementa la lógica para obtener datos frescos aquí
            // Esto podría ser una llamada a la API o simplemente reevaluar los props
            console.log("Recargando los datos de la lista...");
        },

        handleCrud(event) {
      if (event.action === 'edit' || event.action === 'show') {
        this.$refs.ResourceEdit.open2(event);
      } else if (event.action === 'delete' || event.action === 'create' || event.action === 'cerrarnota') {
        this.$refs.ResourceForm.open(event);
      } else {
        this.$refs.ResourceForm.open(event);
      }
    },
    handleSubmited({ action, item, index }) {
      console.log('Acción:', action);
      console.log('Ítem:', item);
      console.log('Índice:', index);

      this.$refs.ResourceList.updateItem({ action, item, index });

      if (action === 'create' || action === 'cerrarnota' || action === 'delete') {
        // Lógica para actualizar la interfaz o manejar el estado de readMode
        if (item.estado === 'abierto' ) {
          // Actualiza el estado de readMode u otros estados según sea necesario
          this.readMode = false;
        } else if (item.estado === 'cerrado') {
                this.readMode = true;
        }
      }
    },
    closeEditForm() {
      this.isEditing = false;
      this.currentItem = null;
    }
  }
}
    //     handleCrud(event) {
    //         console.log(event)
    //         if (event.action === 'edit') {
    //             // this.currentItem = event.item;
    //             // this.isEditing = true
    //             this.$refs.ResourceEdit.open2(event);

    //         }  else if (event.action === 'delete' || event.action === 'create' || event.action ===  'cerrarnota') {
    //             // this.$refs.ResourceForm.open(event.action,event.item, `Desea ${event.action === 'create' ? 'abrir una nueva' : 'eliminar esta'} nota de enfermería para el paciente`);
    //             this.$refs.ResourceForm.open(event);

    //         }  
    //         else {
    //             // this.$refs.ResourceForm.open(event.action,event.item,'');
    //             this.$refs.ResourceForm.open(event);

    //         }
    //     },
    //     closeEditForm() {
    //         this.isEditing = false;
    //         this.currentItem = null;
    //     }
    // }
    

</script>
