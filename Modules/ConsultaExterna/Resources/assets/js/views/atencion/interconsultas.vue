<template>
    <Interconsultas ref="Interconsultas"
        :IdAtencion="atencion.IdAtencion"
        :IdPaciente="atencion.IdPaciente"
        :IdServicio="atencion.IdServicioIngreso"
        :IdMedicoSolicitante="atencion.IdMedicoIngreso"
        :IdEspecialidadSolicitante="atencion.IdEspecialidadIngreso"
        :Diagnosticos="diagnosticos"

        :items="interconsultas"
        :loading="loading"
    />
</template>

<script>
import {mapState} from 'vuex'
import Interconsultas from '@moduleCommon/components/Interconsulta/Index.vue'

export default {
    components: {
        Interconsultas,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.externa.atencion.atencion,
            diagnosticos: (state) => state.externa.atencion.diagnosticos,
            interconsultas: (state) => state.externa.atencion.interconsultas,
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
            await this.$store.dispatch('externa/atencion/getInterconsultas')
            this.loading = false
        }
    },
}
</script>

<style>

</style>
