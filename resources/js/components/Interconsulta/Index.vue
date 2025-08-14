<template>
    <div>
        <Respuesta
            ref="Respuesta"
        />
        <InterconsultaList
            ref="InterconsultaList"
            @click:responder="$refs.Respuesta.open($event)" />
    </div>
</template>

<script>

import InterconsultaList from './InterconsultaList.vue'
import Respuesta from './Respuesta.vue'

export default {
    components: {
        InterconsultaList,
        Respuesta
    },
}
</script>
