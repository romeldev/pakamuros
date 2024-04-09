<template>
    <div>
        <InventarioList @click:crud="(act, data) => $refs.formRef?.openForm(act, data)" ref="listRef" />
        <InventarioForm ref="formRef" @event:success="$refs.listRef?.getData(false)" />
    </div>

</template>

<script>
import InventarioList from "@moduleFarm/components/inventario/InventarioList.vue"
import InventarioForm from "@moduleFarm/components/inventario/InventarioForm.vue"
export default {
    components: {
        InventarioList,
        InventarioForm
    },
}
</script>

<style></style>

 <!-- <template>
    <div>
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
        />
        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.open($event)"
           
        />
    </div>
</template>

<script>

import ResourceForm from  "c:/laragon/www/pakamuros/Modules/Farmacia/Resources/assets/js/components/inventario/InventarioForm.vue"
import ResourceList from  "c:/laragon/www/pakamuros/Modules/Farmacia/Resources/assets/js/components/inventario/InventarioList.vue"

export default {
    components: {
       ResourceForm,
        ResourceList,
    },
}
</script> -->

 
