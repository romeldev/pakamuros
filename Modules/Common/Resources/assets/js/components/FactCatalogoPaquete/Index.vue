<template>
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

    import ResourceForm from './FactCatalogoPaqueteForm.vue'
    // import ResourceForm from './CrearPaquete.vue'
    import ResourceList from './FactCatalogoPaqueteList.vue'

    export default {
        components: {
            ResourceForm,
            ResourceList,
        },
    }
</script>
