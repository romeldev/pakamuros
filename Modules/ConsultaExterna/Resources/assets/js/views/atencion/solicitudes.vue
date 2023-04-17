<template>
    <Recetas ref="Recetas"
        :atencion="atencion"
        :diagnosticos="diagnosticos"
        :IdMedico="atencion.IdMedicoIngreso"
        :IdServicio="atencion.IdServicioIngreso"

        :items="recetasServ"
        :loading="loading"
    />
</template>

<script>
import {mapState} from 'vuex'
import Recetas from '@moduleCommon/components/RecetaServ/Index.vue'

export default {
    components: {
        Recetas,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
            recetasServ: (state) => state.externa.atencion.recetasServ,
        }),
    },

    data() {
        return {
            items: [],
            loading: false,
        }
    },

    mounted() {
        this.getData()
    },

    methods: {
        async getData() {
            this.loading = true
            await this.$store.dispatch('externa/atencion/getRecetasServ')
            this.loading = false
        }
    },
}
</script>

<style>

</style>
