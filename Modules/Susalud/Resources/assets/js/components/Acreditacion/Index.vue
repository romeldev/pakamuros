<template>
    <div>
        <VincularPaciente ref="VincularPaciente"
            @click:crud="$refs.ConsultaAsegurado.open($event)"
            @linked="$refs.ResourceList.updateItem({action: 'edit', item: $event})"
        />

        <ConsultaAsegurado ref="ConsultaAsegurado"
            @click:accept="$refs.ResourceList.updateItem($event)"
        />

        <ResourceList ref="ResourceList"
            @click:crud="$refs.ConsultaAsegurado.open($event)"
            @click:link="$refs.VincularPaciente.open($event)"
        />
    </div>
</template>

<script>

import ConsultaAsegurado from './ConsultaAsegurado.vue'
import ResourceList from './AcreditacionList.vue'
import VincularPaciente from './VincularPaciente.vue'

export default {
    components: {
        ConsultaAsegurado,
        ResourceList,
        VincularPaciente,
    },
}
</script>
