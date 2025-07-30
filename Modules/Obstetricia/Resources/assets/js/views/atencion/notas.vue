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
            atencion: (state) => state.obstetricia.atencion.atencion,
        }),
    },
}
</script>

<style>

</style>
