<template>
    <Recetas ref="Recetas"
        :atencion="atencion"
        :diagnosticos="diagnosticos"
        :IdMedico="atencion.IdMedicoIngreso"
        :IdServicio="atencion.IdServicioIngreso"

        :items="recetasFarm"
        :loading="loading"
    />
</template>

<script>
import {mapState} from 'vuex'
import Recetas from '@moduleCommon/components/RecetaFarm/Index.vue'

export default {
    components: {
        Recetas,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
            recetasFarm: (state) => state.externa.atencion.recetasFarm,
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
        // this.$nextTick(() => {
        //     this.$refs.Recetas.getData()
        // })
    },

    methods: {
        async getData() {
            this.loading = true
            await this.$store.dispatch('externa/atencion/getRecetasFarm')
            this.loading = false
        }
    },
}
</script>

<style>

</style>
