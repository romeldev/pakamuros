<template>
    <div>
        <InterconsultaRespuestaForm ref="InterconsultaRespuestaForm"
            @submited="$refs.InterconsultaList.updateItem($event)"
        />

        <InterconsultaList ref="InterconsultaList"
            @click:open-respuesta="$refs.InterconsultaRespuestaForm.open($event)"
        />

    </div>
</template>

<script>

import InterconsultaRespuestaForm from './InterconsultaRespuestaForm.vue'
import InterconsultaList from './InterconsultaList.vue'

export default {
    components: {
        InterconsultaRespuestaForm,
        InterconsultaList,
    },
}
</script>
