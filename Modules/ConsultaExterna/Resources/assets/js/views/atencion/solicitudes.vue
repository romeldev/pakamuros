<template>
    <Recetas ref="Recetas"
        :atencion="atencion"
        :diagnosticos="diagnosticos"
        :IdMedico="atencion.IdMedicoIngreso"
        :IdServicio="atencion.IdServicioIngreso"

        :items="recetasServ"
        :loading="loading"

        :readMode="!canEdit"
    />
</template>

<script>
import {mapState} from 'vuex'
import Recetas from '@moduleCommon/components/RecetaServ/Index.vue'

export default {
    components: {
        Recetas,
    },

    data() {
        return {
            loading: false,
        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
            recetasServ: (state) => state.externa.atencion.recetasServ,
        }),

        canEdit(){
            const esMedicoIngreso = this.$user().IdMedico && this.$user().IdMedico==this.atencion.IdMedicoIngreso
            return esMedicoIngreso
        },
    },

}
</script>

<style>

</style>
