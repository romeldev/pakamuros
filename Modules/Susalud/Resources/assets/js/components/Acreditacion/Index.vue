<template>
    <div>
        <ConsultaAsegurado ref="ConsultaAsegurado"
            @submited="$refs.ResourceList.updateItem($event)"
        />

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ConsultaAsegurado.open($event)"
        />
    </div>
</template>

<script>

import ConsultaAsegurado from './ConsultaAsegurado.vue'
import ResourceList from './AcreditacionList.vue'

export default {
    components: {
        ConsultaAsegurado,
        ResourceList,
    },
}
</script>
