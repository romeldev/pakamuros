<template>
    <Recetas ref="Recetas"
        :atencion="atencion"
        :diagnosticos="diagnosticos"
        :IdMedico="atencion.IdMedicoIngreso"
        :IdServicio="atencion.IdServicioIngreso"

        :items="recetasFarm"
        :loading="loading"

        :readMode="!canEdit"

        :IdFarmacia="8"
    />
</template>

<script>
import {mapState} from 'vuex'
import Recetas from '@moduleCommon/components/RecetaFarm/Index.vue'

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
            recetasFarm: (state) => state.externa.atencion.recetasFarm,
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
