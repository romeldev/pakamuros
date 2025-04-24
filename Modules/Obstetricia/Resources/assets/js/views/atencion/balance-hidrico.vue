<template>
    <BalanceHidrico :IdAtencion="atencion.IdAtencion" :Atencion="atencion" />
</template>

<script>
import BalanceHidrico from  '../../components/BalanceHidrico/Index.vue'
import {mapState} from 'vuex'

export default {
    components: {
        BalanceHidrico,
        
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
