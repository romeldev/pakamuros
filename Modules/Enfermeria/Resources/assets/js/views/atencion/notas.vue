<template>
    <div>
        <NotaaEnfermeria :IdAtencion="atencion.IdAtencion" :Atencion="atencion" />
    </div>
</template>

<script>
import NotaaEnfermeria from '../../components/NotaEnfermeria/Index.vue'
import {mapState} from 'vuex'

export default {
    components: {
        NotaaEnfermeria,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.enfermeria.atencion.atencion,
        }),
    },
}
</script>

<style>

</style>
<!-- <template>
    <Notas class="pa-3" />
</template>

<script>
import Notas from '../../components/NotaEnfermeria/Index.vue'

export default {
    components: {
        Notas,
    },
}
</script>

<style>

</style> -->
