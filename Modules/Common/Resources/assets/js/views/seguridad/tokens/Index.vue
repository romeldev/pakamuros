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

    import ResourceForm from './Form.vue'
    // import ResourceForm from './CrearPaquete.vue'
    import ResourceList from './List.vue'

    export default {
        components: {
            ResourceForm,
            ResourceList,
        },
    }
</script>
