<template>
    <div>
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            @confirmAction="$refs.DialogConfirmacion.open($event)"
        />

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.open($event)"
        />
        
        <DialogConfirmacion ref="DialogConfirmacion"
            @confirm = "$refs.ResourceForm.aceptarConfirmacion($event)"    
        />
    </div>
</template>

<script>

import ResourceForm from './CatalogoServicioForm.vue'
import ResourceList from './CatalogoServicioList.vue'
import DialogConfirmacion from './ConfirmaAccion.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
        DialogConfirmacion
    },
}
</script>
