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
            atencion: (state) => state.cqx.atencion.data,
            paciente: (state) => state.cqx.atencion.data.Paciente || {},
            emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
        }),
    },
    methods: {
       

       
    }
}
</script>

<style>

</style>